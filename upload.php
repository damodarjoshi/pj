<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Image Upload</title>
</head>
<body>

<form action="" method="post" enctype="multipart/form-data">
    <label>Select file:</label>
    <input type="file" name="filename" required>
    <input type="submit" value="Upload">
</form>

<?php



 // if(isset($_FILES['filename'])){
    //     $filename = $_FILES['filename']['name'];
    //     $tempname = $_FILES['filename']['tmp_name'];

    //     if(move_uploaded_file($tempname, $filename)){
    //         echo "<p>Uploaded image '$filename'</p>";
    //         echo "<img src='$filename' width='300' />";
    //     } else {
    //         echo "<p>Error uploading file.</p>";
    //     }
    // }


    

// Create uploads folder if not exists
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

echo "<h2>File Upload Results</h2>";

// Make sure file was sent
if (!isset($_FILES['filename'])) {
    die("No file was sent.");
}

// Read file info
$name = $_FILES['filename']['name'];
$type = $_FILES['filename']['type'];
$size = $_FILES['filename']['size'];
$tmp_name = $_FILES['filename']['tmp_name'];
$error = $_FILES['filename']['error'];

echo "
<table border='1' cellpadding='6'>
<tr><th>Element</th><th>Value</th></tr>
<tr><td>Name</td><td>$name</td></tr>
<tr><td>Type</td><td>$type</td></tr>
<tr><td>Size</td><td>$size bytes</td></tr>
<tr><td>tmp name</td><td>$tmp_name</td></tr>
<tr><td>Error</td><td>$error</td></tr>
</table>
";

// Error Handling
if ($error !== UPLOAD_ERR_OK) {
    echo "<p style='color:red;'>Error: File failed to upload (code $error).</p>";
    exit;
}

// Validate file size (limit 2MB)
if ($size > 2 * 1024 * 1024) {
    echo "<p style='color:red;'>File too large.</p>";
    exit;
}

// Validate type
$allowed = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($type, $allowed)) {
    echo "<p style='color:red;'>Invalid type. Only JPG, PNG, and GIF allowed.</p>";
    exit;
}

// Build destination path
$destination = "uploads/" . $name;

// Move uploaded file
if (move_uploaded_file($tmp_name, $destination)) {

    echo "<p style='color:green;'>File uploaded successfully.</p>";
    echo "<p>Saved as: <b>$destination</b></p>";

    // Display image
    echo "<p><img src='$destination' width='200'></p>";

} else {
    echo "<p style='color:red;'>Failed to upload file.</p>";
}

?>
</body>
</html>
