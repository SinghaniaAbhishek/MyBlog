<?php
session_start();
include 'db_config.php'; 
$username = $_SESSION['username']; 
$query = "SELECT id, title, body, created_at FROM posts WHERE author = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    error_log("Prepare failed: " . $conn->error);
    die("An error occurred while fetching your posts. Please try again later.");
}
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Posts - MyBlog</title>
    <link rel="stylesheet" href="welcome_style.css">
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
            </ul>
        </aside>
        <main>
            <h2>Your Posts</h2>
            <?php
            if (isset($_SESSION['message'])) {
                echo "<p class='success-message'>" . htmlspecialchars($_SESSION['message']) . "</p>";
                unset($_SESSION['message']);
            }
            if (isset($_SESSION['error'])) {
                echo "<p class='error-message'>" . htmlspecialchars($_SESSION['error']) . "</p>";
                unset($_SESSION['error']);
            }
            ?>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="post">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($row['body'])); ?></p>
                        <p class="meta">Posted on <?php echo htmlspecialchars($row['created_at']); ?></p>
                        <a class="update-link" href="update_post.php?id=<?php echo urlencode($row['id']); ?>">Update Post</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-posts">You have not created any posts yet.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
