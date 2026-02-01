<?php
// Script to add sample cases for testing the crime map
require_once "CONFIG_db/db_connect.php";

echo "Adding sample cases for crime map testing...\n\n";

// Sample cases data matching your schema
$sampleCases = [
    [
        'case_number' => 'KMP-2024-001',
        'title' => 'Theft at Central Market',
        'case_type' => 'Theft',
        'status' => 'in-progress',
        'public_visibility' => 1,
        'district_id' => 1,
        'station_id' => 1
    ],
    [
        'case_number' => 'KMP-2024-002', 
        'title' => 'Fraud Case - Mobile Money',
        'case_type' => 'Fraud',
        'status' => 'open',
        'public_visibility' => 0,
        'district_id' => 1,
        'station_id' => 1
    ],
    [
        'case_number' => 'WAK-2024-001',
        'title' => 'Domestic Violence Report',
        'case_type' => 'Domestic Violence',
        'status' => 'in-progress',
        'public_visibility' => 0,
        'district_id' => 1,
        'station_id' => 1
    ],
    [
        'case_number' => 'JIN-2024-001',
        'title' => 'Road Traffic Accident',
        'case_type' => 'Traffic Accident',
        'status' => 'closed',
        'public_visibility' => 1,
        'district_id' => 1,
        'station_id' => 1
    ],
    [
        'case_number' => 'MUK-2024-001',
        'title' => 'Burglary at Residential Area',
        'case_type' => 'Burglary',
        'status' => 'in-progress',
        'public_visibility' => 1,
        'district_id' => 1,
        'station_id' => 1
    ]
];

try {
    foreach ($sampleCases as $case) {
        $stmt = $conn->prepare("
            INSERT INTO cases (case_number, title, case_type, status, public_visibility, district_id, station_id, created_at, assigned_officer_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 1)
        ");
        
        $stmt->bind_param("ssssiiii", 
            $case['case_number'],
            $case['title'],
            $case['case_type'],
            $case['status'],
            $case['public_visibility'],
            $case['district_id'],
            $case['station_id']
        );
        
        if ($stmt->execute()) {
            echo "✓ Added: " . $case['case_number'] . " - " . $case['title'] . "\n";
        } else {
            echo "✗ Failed: " . $case['case_number'] . " - " . $stmt->error . "\n";
        }
    }
    
    echo "\n✅ Sample cases added successfully!\n";
    echo "The crime map should now display these cases.\n";
    echo "Go to Admin Dashboard to view the crime distribution map.\n";
    
} catch (Exception $e) {
    echo "❌ Error adding sample cases: " . $e->getMessage() . "\n";
}
?>