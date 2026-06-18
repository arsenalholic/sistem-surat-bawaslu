<?php
// Test upload PDF sederhana
ini_set("display_errors", 1);
error_reporting(E_ALL);

echo "<h1>Test PDF Upload</h1>";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "<pre>";
    echo "POST Data:\n";
    print_r($_POST);
    echo "\nFILES Data:\n";
    print_r($_FILES);
    echo "\nServer Upload Settings:\n";
    echo "upload_max_filesize: " . ini_get("upload_max_filesize") . "\n";
    echo "post_max_size: " . ini_get("post_max_size") . "\n";
    echo "max_file_uploads: " . ini_get("max_file_uploads") . "\n";
    echo "</pre>";

    if (isset($_FILES["image"])) {
        $file = $_FILES["image"];
        echo "<h3>File Info:</h3>";
        echo "Name: " . $file["name"] . "<br>";
        echo "Type: " . $file["type"] . "<br>";
        echo "Size: " . $file["size"] . " bytes<br>";
        echo "Error: " . $file["error"] . "<br>";

        if ($file["error"] === UPLOAD_ERR_OK) {
            echo "<h3>Upload Success!</h3>";
            echo "File berhasil diupload.";
        } else {
            echo "<h3>Upload Error:</h3>";
            switch ($file["error"]) {
                case UPLOAD_ERR_INI_SIZE:
                    echo "File terlalu besar (melebihi upload_max_filesize)";
                    break;
                case UPLOAD_ERR_FORM_SIZE:
                    echo "File terlalu besar (melebihi MAX_FILE_SIZE)";
                    break;
                case UPLOAD_ERR_PARTIAL:
                    echo "File hanya terupload sebagian";
                    break;
                case UPLOAD_ERR_NO_FILE:
                    echo "Tidak ada file yang diupload";
                    break;
                case UPLOAD_ERR_NO_TMP_DIR:
                    echo "Missing temporary folder";
                    break;
                case UPLOAD_ERR_CANT_WRITE:
                    echo "Failed to write file to disk";
                    break;
                case UPLOAD_ERR_EXTENSION:
                    echo "File upload stopped by extension";
                    break;
                default:
                    echo "Unknown error code: " . $file["error"];
            }
        }
    }
}
?>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" accept=".pdf,.doc,.docx,image/*">
    <input type="submit" value="Upload">
</form>
