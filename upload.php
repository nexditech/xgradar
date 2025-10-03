<?php
// Where uploads will be stored
$uploadDir = "uploads/";
$jsonFile = "data/songs.json";

// Make sure uploads folder exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = htmlspecialchars($_POST["title"]);
    $artist = htmlspecialchars($_POST["artist"]);
    $songFile = $_FILES["song"];

    if ($songFile["error"] === UPLOAD_ERR_OK) {
        $fileName = time() . "_" . basename($songFile["name"]);
        $targetPath = $uploadDir . $fileName;

        // Move uploaded file
        if (move_uploaded_file($songFile["tmp_name"], $targetPath)) {
            // Load existing songs.json
            if (file_exists($jsonFile)) {
                $songs = json_decode(file_get_contents($jsonFile), true);
            } else {
                $songs = [];
            }

            // Add new song entry
            $newSong = [
                "title" => $title,
                "artist" => $artist,
                "file" => $targetPath,
                "cover" => "images/logo.png"
            ];
            $songs[] = $newSong;

            // Save back to JSON
            file_put_contents($jsonFile, json_encode($songs, JSON_PRETTY_PRINT));

            echo "✅ Song uploaded successfully!";
            echo "<br><a href='explore.html'>Go to Explore Music</a>";
        } else {
            echo "❌ Failed to move uploaded file.";
        }
    } else {
        echo "❌ Upload error.";
    }
}
?>