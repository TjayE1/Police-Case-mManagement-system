<?php
// Script to import your evidence images into the database
require_once "CONFIG_db/db_connect.php";

$evidenceDir = "uploads/evidence/";

// Get all image files from your evidence folder
$imageFiles = glob($evidenceDir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);

echo "Found " . count($imageFiles) . " image files\n\n";

foreach ($imageFiles as $filePath) {
    $fileName = basename($filePath);
    $fileType = mime_content_type($filePath);
    
    // You can modify these values based on your needs
    $caseId = 1; // Change this to appropriate case ID
    $evidenceType = "Photo Evidence";
    $description = "Evidence photo: " . $fileName;
    
    // Insert into database
    $stmt = $conn->prepare("
        INSERT INTO evidence (case_id, evidence_type, description, file_name, file_path, file_type, uploaded_by, uploaded_at)
        VALUES (?, ?, ?, ?, ?, ?, 1, NOW())
        ON DUPLICATE KEY UPDATE file_path = VALUES(file_path)
    ");
    
    $stmt->bind_param("isssss", 
        $caseId,
        $evidenceType,
        $description,
        $fileName,
        $filePath,
        $fileType
    );
    
    if ($stmt->execute()) {
        echo "✓ Imported: $fileName\n";
    } else {
        echo "✗ Failed: $fileName\n";
    }
}

echo "\nEvidence import complete!\n";
echo "Citizens can now search using uploaded images.\n";
?>