<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid article ID.");
}

// Fetch current article data
$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    die("Article not found.");
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];

    $file_path = $article['file_path']; // Keep existing file by default

    if (!empty($_FILES['file']['name'])) {
        $targetDir = "upload/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $file_path = $targetDir . basename($_FILES["file"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"], $file_path);
    }

    // Update article
    $stmt = $conn->prepare("UPDATE articles SET title = ?, content = ?, category = ?, file_path = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $title, $content, $category, $file_path, $id);
    $stmt->execute();

    $message = "✅ Article updated successfully!";
    // Refresh data
    $article['title'] = $title;
    $article['content'] = $content;
    $article['category'] = $category;
    $article['file_path'] = $file_path;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Article</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
        }
        .sidebar {
            width: 220px;
            background: #333;
            color: #fff;
            height: 100vh;
            padding: 20px;
        }
        .sidebar h2 {
            margin-top: 0;
            color: #f1c40f;
        }
        .sidebar a {
            display: block;
            color: #fff;
            text-decoration: none;
            margin: 10px 0;
            padding: 8px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #444;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
        input, textarea, button {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .file-info {
            font-size: 14px;
            margin-top: 5px;
        }
        .file-info a {
            color: #2980b9;
            text-decoration: none;
        }
        .file-info a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Knowledge Base</h2>
    <a href="dashboard.php">➕ Add Article</a>
    <a href="index.php">🔍 Search Articles</a>
    <a href="files.php">📂 Uploaded Files</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <h2>Edit Article</h2>
    <?php if (!empty($message)) echo "<p class='success'>$message</p>"; ?>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Title" value="<?php echo htmlspecialchars($article['title']); ?>" required><br>
        <textarea name="content" placeholder="Article content" rows="5" required><?php echo htmlspecialchars($article['content']); ?></textarea><br>
        <input type="text" name="category" placeholder="Category" value="<?php echo htmlspecialchars($article['category']); ?>"><br>

        <label>Replace File (optional):</label>
        <input type="file" name="file"><br>

        <?php if (!empty($article['file_path'])): ?>
            <div class="file-info">
                Current file: 
                <a href="<?php echo htmlspecialchars($article['file_path']); ?>" target="_blank">
                    <?php echo basename($article['file_path']); ?>
                </a>
            </div>
        <?php endif; ?>

        <button type="submit">💾 Save Changes</button>
    </form>
</div>

</body>
</html>
