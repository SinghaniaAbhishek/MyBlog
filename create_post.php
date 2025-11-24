<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db_config.php';
    $title = $_POST['title'];
    $body = $_POST['body'];
    $author = $_SESSION['username'];

    $stmt = $conn->prepare("INSERT INTO posts (title, body, author) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $body, $author);
    if ($stmt->execute()) {
        echo "Post created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Post</title>
    <link rel="icon" href="logo-no-background.png" type="image">
    <link rel="stylesheet" href="create_postcss.css"> 
</head>
<body>
<header>
        <div class="logo">MyBlog</div>
        <nav>
            <ul>
                <li><a href="#">Logout</a></li>
            </ul>
        </nav>
    </header>
    <div class="container">
        <aside>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="create_post.php">Create New Post</a></li>
                <li><a href="view_post.php">View All Posts</a></li>
            </ul>
        </aside>
    <div class="input">
    <h2>Create New Post</h2>
    <form action="create_post.php" method="post">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required><br><br>
        <label for="body">Body:</label>
        <textarea id="body" name="body" required></textarea><br><br>
        <input type="submit" value="Create Post">
        <div class="back-link">
        <a href="dashboard.php">Back to Welcome Page</a>
    </div>
    </form>
    </div>
</body>
</html>

