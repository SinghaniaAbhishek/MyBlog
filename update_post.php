
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
include 'db_config.php';
$post_id = '';
$title = '';
$body = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $post_id = $_POST['id'];
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    if (empty($title) || empty($body)) {
        $_SESSION['error'] = "Title and Body are required!";
        header("Location: update_post.php?id=" . urlencode($post_id));
        exit();
    }
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Invalid CSRF token!";
        header("Location: update_post.php?id=" . urlencode($post_id));
        exit();
    }
    $stmt = $conn->prepare("UPDATE posts SET title = ?, body = ? WHERE id = ? AND author = ?");
    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        $_SESSION['error'] = "An error occurred. Please try again later.";
        header("Location: update_post.php?id=" . urlencode($post_id));
        exit();
    }
    $stmt->bind_param("ssis", $title, $body, $post_id, $_SESSION['username']);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Post updated successfully!";
        header("Location: dashboard.php");
        exit();
    } else {
        error_log("Error updating post: " . $stmt->error);
        $_SESSION['error'] = "An error occurred while updating the post. Please try again later.";
        header("Location: update_post.php?id=" . urlencode($post_id));
        exit();
    }

    $stmt->close();
    $conn->close();
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $post_id = $_GET['id'];

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    $stmt = $conn->prepare("SELECT title, body FROM posts WHERE id = ? AND author = ?");
    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        $_SESSION['error'] = "An error occurred. Please try again later.";
        header("Location: dashboard.php");
        exit();
    }
    $stmt->bind_param("is", $post_id, $_SESSION['username']);
    $stmt->execute();
    $stmt->bind_result($title, $body);
    $stmt->fetch();
    $stmt->close();
    if (empty($title) && empty($body)) {
        $_SESSION['error'] = "Post not found or you do not have permission to edit this post.";
        header("Location: dashboard.php");
        exit();
    }
} else {
    $_SESSION['error'] = "Post ID is required!";
    header("Location: dashboard.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Post</title>
    <link rel="stylesheet" href="update_postcss.css">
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
                <li><a href="update_profile.php">Update Profile</a></li>
            </ul>
        </aside>
        <main>
            <h2>Update Post</h2>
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

            <form action="update_post.php" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post_id); ?>">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div>
                    <label for="title">Title:</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>
                <div>
                    <label for="body">Body:</label>
                    <textarea id="body" name="body" required><?php echo htmlspecialchars($body); ?></textarea>
                </div>
                <div>
                    <input type="submit" value="Update Post">
                </div>
            </form>
            <a href="dashboard.php">Back to Welcome Page</a>
        </main>
    </div>
</body>
</html>
