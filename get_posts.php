<?php
session_start();
include 'db_config.php';
$sql = "SELECT title, body, author FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}
echo json_encode($posts);
$conn->close();
?>
