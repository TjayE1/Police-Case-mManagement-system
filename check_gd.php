<?php
echo "<h2>PHP GD Extension Check</h2>";

if (extension_loaded('gd')) {
    echo "✅ <strong>GD Extension is ENABLED</strong><br>";
    
    $info = gd_info();
    echo "<h3>GD Information:</h3>";
    foreach ($info as $key => $value) {
        echo "$key: " . ($value ? 'Yes' : 'No') . "<br>";
    }
    
    echo "<h3>Supported Image Types:</h3>";
    if (imagetypes() & IMG_JPG) echo "✅ JPEG Support<br>";
    if (imagetypes() & IMG_PNG) echo "✅ PNG Support<br>";
    if (imagetypes() & IMG_GIF) echo "✅ GIF Support<br>";
    
} else {
    echo "❌ <strong>GD Extension is NOT enabled</strong><br>";
    echo "<p>Please enable GD extension in php.ini and restart your web server.</p>";
}

echo "<hr>";
echo "<h3>All PHP Extensions:</h3>";
$extensions = get_loaded_extensions();
sort($extensions);
foreach ($extensions as $ext) {
    echo $ext . "<br>";
}
?>