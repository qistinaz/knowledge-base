<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM articles WHERE title LIKE ? OR content LIKE ?";
$stmt = $conn->prepare($sql);
$search = "%$q%";
$stmt->bind_param("ss", $search, $search);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Knowledge Base - Search</title>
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
        input, button {
            padding: 8px;
            margin: 5px 0;
        }
        .article {
            margin-bottom: 20px;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .article-title {
            font-size: 18px;
            color: #2c3e50;
            text-decoration: none;
            font-weight: bold;
        }
        .article-title:hover {
            text-decoration: underline;
        }
        .category {
            font-size: 12px;
            color: #888;
        }
        .download-link {
            display: inline-block;
            margin-top: 5px;
            color: #2980b9;
            text-decoration: none;
        }
        .download-link:hover {
            text-decoration: underline;
        }
        .action-buttons {
            margin-top: 10px;
        }
        .action-buttons a {
            margin-right: 10px;
            color: #fff;
            background-color: #2980b9;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }
        .action-buttons a.delete {
            background-color: #e74c3c;
        }
        .action-buttons a:hover {
            opacity: 0.85;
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
    <h2>Search Articles</h2>
    <form method="get">
        <input type="text" name="q" placeholder="Search..." value="<?php echo htmlspecialchars($q); ?>">
        <button type="submit">Search</button>
    </form>

    <div>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="article">
                    <a class="article-title" href="view_article.php?id=<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['title']); ?>
                    </a>
                    <?php if (!empty($row['category'])): ?>
                        <div class="category">(<?php echo htmlspecialchars($row['category']); ?>)</div>
                    <?php endif; ?>
                    <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 200))); ?>...</p>

                    <?php if (!empty($row['file_path'])): ?>
                        <a class="download-link" href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">📥 Download Attachment</a>
                    <?php endif; ?>

                    <div class="action-buttons">
                        <a href="edit_article.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
                        <a class="delete" href="delete_article.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this article?');">🗑️ Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No articles found matching your search.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
