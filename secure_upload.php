<?php
// SECURE FILE UPLOAD - Multiple Defense Layers
$upload_dir = "/var/www/lifetaleclub.com/html/uploads/";
$message = "";
$max_file_size = 2 * 1024 * 1024; // 2MB

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["file"])) {
    $file_name = $_FILES["file"]["name"];
    $file_tmp = $_FILES["file"]["tmp_name"];
    $file_size = $_FILES["file"]["size"];
    $file_type = $_FILES["file"]["type"];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    $errors = array();
    
    // DEFENSE LAYER 1: Whitelist File Extensions
    $allowed_extensions = array("jpg", "jpeg", "png", "gif");
    if (!in_array($file_ext, $allowed_extensions)) {
        $errors[] = "Extension not allowed. Only jpg, jpeg, png, gif allowed.";
    }
    
    // DEFENSE LAYER 2: Validate MIME Type
    $allowed_mime_types = array("image/jpeg", "image/png", "image/gif");
    if (!in_array($file_type, $allowed_mime_types)) {
        $errors[] = "Invalid file type. Only image files allowed.";
    }
    
    // DEFENSE LAYER 3: Validate File Content (Magic Bytes)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $actual_mime = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);
    
    if (!in_array($actual_mime, $allowed_mime_types)) {
        $errors[] = "File content doesn't match image format.";
    }
    
    // DEFENSE LAYER 4: Check File Size
    if ($file_size > $max_file_size) {
        $errors[] = "File too large. Maximum size: 2MB.";
    }
    
    if (empty($errors)) {
        // DEFENSE LAYER 5: Rename File (Remove original filename)
        $new_filename = uniqid('img_', true) . '.' . $file_ext;
        $destination = $upload_dir . $new_filename;
        
        if (move_uploaded_file($file_tmp, $destination)) {
            // DEFENSE LAYER 6: Set Proper Permissions
            chmod($destination, 0644); // Read-only for others
            
            $message = "<p style='color:green;'>✅ File uploaded securely!</p>";
            $message .= "<p>Saved as: <a href='/uploads/$new_filename' target='_blank'>$new_filename</a></p>";
        } else {
            $message = "<p style='color:red;'>❌ Upload failed!</p>";
        }
    } else {
        $message = "<p style='color:red;'>❌ Upload blocked:</p><ul>";
        foreach ($errors as $error) {
            $message .= "<li>" . htmlspecialchars($error) . "</li>";
        }
        $message .= "</ul>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>File Upload - Secure</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; }
        .secure { background: #d4edda; padding: 15px; border: 1px solid #28a745; margin-bottom: 20px; }
        input[type="file"] { padding: 10px; margin: 10px 0; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
        .upload-box { background: #f8f9fa; padding: 20px; border: 1px solid #ddd; margin: 20px 0; }
        .info { background: #d1ecf1; padding: 15px; border: 1px solid #bee5eb; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="secure">
        ✅ <strong>SECURE:</strong> This upload form is protected with multiple security layers!
    </div>
    
    <h2>File Upload (Secure)</h2>
    
    <?php echo $message; ?>
    
    <div class="upload-box">
        <form method="POST" enctype="multipart/form-data">
            <label><strong>Upload Image Only (Max 2MB):</strong></label><br>
            <input type="file" name="file" accept="image/*" required><br>
            <button type="submit">Upload File</button>
        </form>
    </div>
    
    <div class="info">
        <h3>🛡️ Security Measures Implemented:</h3>
        <ol>
            <li><strong>Extension Whitelist:</strong> Only jpg, jpeg, png, gif allowed</li>
            <li><strong>MIME Type Check:</strong> Validates uploaded file type header</li>
            <li><strong>Magic Bytes Validation:</strong> Verifies actual file content</li>
            <li><strong>File Size Limit:</strong> Maximum 2MB</li>
            <li><strong>Filename Randomization:</strong> Prevents directory traversal</li>
            <li><strong>Proper Permissions:</strong> Files set to read-only (0644)</li>
        </ol>
    </div>
    
    <h3>Try These Attacks (They Will Fail):</h3>
    <ul>
        <li>Upload shell.php → Blocked (extension not allowed)</li>
        <li>Upload shell.php.jpg → Blocked (not real image)</li>
        <li>Upload shell.php5 → Blocked (extension not allowed)</li>
        <li>Rename text file to .jpg → Blocked (magic bytes check)</li>
    </ul>
</body>
</html>

