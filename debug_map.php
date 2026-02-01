<?php
// Debug script to check database connection and data
require_once "CONFIG_db/db_connect.php";

echo "<h2>Database Debug for Crime Map</h2>";

// 1. Test database connection
echo "<h3>1. Database Connection Test</h3>";
if ($conn) {
    echo "✅ Database connected successfully<br>";
    echo "Database: " . $conn->get_server_info() . "<br><br>";
} else {
    echo "❌ Database connection failed<br>";
    die();
}

// 2. Check if tables exist
echo "<h3>2. Table Structure Check</h3>";
$tables = ['cases', 'districts', 'stations', 'users'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "✅ Table '$table' exists<br>";
    } else {
        echo "❌ Table '$table' missing<br>";
    }
}

// 3. Check cases table data
echo "<h3>3. Cases Table Data</h3>";
$result = $conn->query("SELECT COUNT(*) as count FROM cases");
if ($result) {
    $count = $result->fetch_assoc()['count'];
    echo "📊 Total cases in database: <strong>$count</strong><br><br>";
    
    if ($count > 0) {
        echo "<h4>Sample Cases:</h4>";
        $cases = $conn->query("SELECT case_id, case_number, title, case_type, status, public_visibility, created_at FROM cases LIMIT 5");
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Number</th><th>Title</th><th>Type</th><th>Status</th><th>Public</th><th>Created</th></tr>";
        while ($row = $cases->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['case_id'] . "</td>";
            echo "<td>" . $row['case_number'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['case_type'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td>" . $row['public_visibility'] . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
    }
} else {
    echo "❌ Error querying cases table: " . $conn->error . "<br>";
}

// 4. Test the exact query used by the map
echo "<h3>4. Map Query Test</h3>";
$query = "
    SELECT 
        c.case_id,
        c.case_number,
        c.title,
        COALESCE(c.case_type, 'General') as case_type,
        c.status,
        COALESCE(c.public_visibility, 0) as public_visibility,
        c.created_at,
        COALESCE(d.district_name, 'Unknown District') as district_name,
        COALESCE(s.station_name, 'Unknown Station') as station_name,
        COALESCE(CONCAT(u.first_name, ' ', u.last_name), 'Unassigned') as officer_name
    FROM cases c
    LEFT JOIN districts d ON c.district_id = d.district_id
    LEFT JOIN stations s ON c.station_id = s.station_id
    LEFT JOIN users u ON c.assigned_officer_id = u.user_id
    ORDER BY c.created_at DESC
    LIMIT 10
";

$result = $conn->query($query);
if ($result) {
    echo "✅ Map query executed successfully<br>";
    echo "📊 Results found: <strong>" . $result->num_rows . "</strong><br><br>";
    
    if ($result->num_rows > 0) {
        echo "<h4>Map Data Preview:</h4>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Case Number</th><th>Title</th><th>Type</th><th>Status</th><th>District</th><th>Station</th><th>Officer</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['case_number'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['case_type'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td>" . $row['district_name'] . "</td>";
            echo "<td>" . $row['station_name'] . "</td>";
            echo "<td>" . $row['officer_name'] . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
    } else {
        echo "⚠️ Query returned no results<br>";
    }
} else {
    echo "❌ Map query failed: " . $conn->error . "<br>";
}

// 5. Check districts and stations
echo "<h3>5. Supporting Tables</h3>";
$dist_count = $conn->query("SELECT COUNT(*) as count FROM districts")->fetch_assoc()['count'];
$stat_count = $conn->query("SELECT COUNT(*) as count FROM stations")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

echo "📊 Districts: $dist_count<br>";
echo "📊 Stations: $stat_count<br>";
echo "📊 Users: $user_count<br><br>";

// 6. Test the API endpoint directly
echo "<h3>6. API Endpoint Test</h3>";
echo "<a href='Admin/get_admin_map_data.php' target='_blank'>🔗 Test API Endpoint</a><br>";
echo "<small>Click the link above to see the raw JSON response</small><br>";

echo "<hr>";
echo "<h3>Quick Fix Options:</h3>";
echo "1. If no cases exist: <a href='add_sample_cases.php'>Add Sample Cases</a><br>";
echo "2. Check database name in CONFIG_db/db_connect.php<br>";
echo "3. Verify you're logged in as Admin (role_id = 1)<br>";
?>