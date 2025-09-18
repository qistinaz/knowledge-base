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

$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    die("Article not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($article['title']); ?> - View Article</title>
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
            padding: 20px 40px;
        }
        .title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .category {
            font-size: 14px;
            color: #999;
            margin-bottom: 20px;
        }
        .content-text {
            white-space: pre-wrap;
            line-height: 1.5;
        }
        .download {
            margin-top: 15px;
        }
        a.download-link {
            color: #2980b9;
            text-decoration: none;
        }
        a.download-link:hover {
            text-decoration: underline;
        }
        .back-link {
            margin-top: 30px;
            display: inline-block;
            color: #555;
            text-decoration: none;
        }
        .back-link:hover {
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
    <div class="title"><?php echo htmlspecialchars($article['title']); ?></div>
    <?php if (!empty($article['category'])): ?>
        <div class="category">(<?php echo htmlspecialchars($article['category']); ?>)</div>
    <?php endif; ?>
    
    <div class="content-text">
        <?php echo nl2br(htmlspecialchars($article['content'])); ?>
    </div>

    <?php if (!empty($article['file_path'])): ?>
        <div class="download">
            <a class="download-link" href="<?php echo htmlspecialchars($article['file_path']); ?>" target="_blank">📥 Download Attachment</a>
        </div>
    <?php endif; ?>

    <a class="back-link" href="index.php">← Back to Search</a>
</div>

</body>
</html>
