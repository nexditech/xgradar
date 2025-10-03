[1:47 pm, 07/09/2025] NY Dawara: <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Book/Article - Voice of Zion</title>
</head>
<body>
  <h2>Upload a Book or Article</h2>
  <form action="upload_book.php" method="POST" enctype="multipart/form-data">
    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Author:</label><br>
    <input type="text" name="author" required><br><br>

    <label>Select File (PDF, DOCX):</label><br>
    <input type="file" name="book" accept=".pdf,.doc,.docx" required><br><br>

    <button type="submit">Upload Book</button>
  </form>
</body>
</html>
[1:48 pm, 07/09/2025] NY Dawara: <?php
// Where books will be stored
$uploadDir = "books/";
$jsonFile = "data/books.json";

// Make sure folder exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = htmlspecialchars($_POST["title"]);
    $author = htmlspecialchars($_POST["author"]);
    $bookFile = $_FILES["book"];

    if ($bookFile["error"] === UPLOAD_ERR_OK) {
        $fileName = time() . "_" . basename($bookFile["name"]);
        $targetPath = $uploadDir . $fileName;

        // Move uploaded file
        if (move_uploaded_file($bookFile["tmp_name"], $targetPath)) {
            // Load existing books.json
            if (file_exists($jsonFile)) {
                $books = json_decode(file_get_contents($jsonFile), true);
            } else {
                $books = [];
            }

            // Add new book entry
            $newBook = [
                "title" => $title,
                "author" => $author,
                "file" => $targetPath
            ];
            $books[] = $newBook;

            // Save back to JSON
            file_put_contents($jsonFile, json_encode($books, JSON_PRETTY_PRINT));

            echo "✅ Book uploaded successfully!";
            echo "<br><a href='books.html'>Go to Books Library</a>";
        } else {
            echo "❌ Failed to move uploaded file.";
        }
    } else {
        echo "❌ Upload error.";
    }
}
?>