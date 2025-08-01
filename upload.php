<?php
$cloud_name = "du7wdrc3m";
$api_key = "683928622821721";
$api_secret = "RAb6EobOIVG4rjQYTqNDqQY3qR8";

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $tempPath = $_FILES['image']['tmp_name'];
    $originalName = $_FILES['image']['name'];
    $mimeType = mime_content_type($tempPath);
    $curl_file = new CURLFile($tempPath, $mimeType, $originalName);

    $timestamp = time();
    $folder = "material";
    $signature = sha1("folder=$folder&timestamp=$timestamp$api_secret");

    $url = "https://api.cloudinary.com/v1_1/$cloud_name/image/upload";

    $post_fields = [
        'file' => $curl_file,
        'api_key' => $api_key,
        'timestamp' => $timestamp,
        'folder' => $folder,
        'signature' => $signature
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: multipart/form-data']);

    $response = curl_exec($ch);

    // DEBUG: If cURL failed
    if ($response === false) {
        echo "<h3>❌ cURL Error:</h3><pre>" . curl_error($ch) . "</pre>";
        exit;
    }

    curl_close($ch);

    $responseData = json_decode($response, true);

    if (isset($responseData['secure_url'])) {
        echo "<h3>✅ Image Uploaded Successfully!</h3>";
        echo "<p><strong>URL:</strong> <a href='{$responseData['secure_url']}' target='_blank'>{$responseData['secure_url']}</a></p>";
        echo "<img src='{$responseData['secure_url']}' width='300'>";
    } else {
        echo "<h3>❌ Upload Failed</h3>";
        echo "<pre>";
        echo "Raw response:\n$response\n\n";
        print_r($responseData);
        echo "</pre>";
    }
} else {
    echo "<h3>❌ No image file uploaded</h3>";
}
?>
