<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];

    // Handle file upload
    $file_path = null;
    if (!empty($_FILES['file']['name'])) {
        $targetDir = "upload/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $file_path = $targetDir . basename($_FILES["file"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"], $file_path);
    }

    $stmt = $conn->prepare("INSERT INTO articles (title, content, category, file_path) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $title, $content, $category, $file_path);
    $stmt->execute();

    $message = "✅ Article added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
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
    <h2>Add New Article</h2>
    <?php if (!empty($message)) echo "<p class='success'>$message</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Title" required><br>
        <textarea name="content" placeholder="Article content" rows="5" required></textarea><br>
        <input type="text" name="category" placeholder="Category"><br>
        <input type="file" name="file"><br>
        <button type="submit">Save</button>
    </form>
</div>

</body>
</html>
