<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-no-background.png" type="image">
    <title>Blogging Dashboard</title>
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
                <li><a href="view_post.php">View Posts</a></li>
                <li><a href="#">Update Profile</a></li> 
            </ul>
        </aside>
        <main>
            <h1 class="text-center">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1><br>
            <div id="posts">
            </div>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {fetchPosts();});
        function fetchPosts() {
            fetch('get_posts.php')
                .then(response => response.json())
                .then(posts => {
                    const postsSection = document.getElementById('posts');
                    postsSection.innerHTML = '';
                    posts.forEach(post => {
                        const postDiv = document.createElement('div');
                        postDiv.classList.add('post');
                        postDiv.innerHTML = `
                            <h2>${post.title}</h2>
                            <p>${post.body}</p>
                            <small>Posted by ${post.author}</small>
                        `;
                        postsSection.appendChild(postDiv);
                    });
                })
                .catch(error => console.error('Error fetching posts:', error));
        }
    </script>
</body>
</html>