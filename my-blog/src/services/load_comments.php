<?php
include '../config/database.php';

$post_id = $_GET['post_id'];

$comments_connection = ("SELECT c.*,u.login FROM comments c INNER JOIN users u ON c.user_id = u.id WHERE c.post_id = $post_id ORDER BY c.created_at DESC");
$result = $connection->query($comments_connection);

$comments = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $comments[] = $row; // Добавляем каждую строку в массив
    }
}

// Устанавливаем заголовок для JSON ответа
header('Content-Type: application/json');
echo json_encode($comments); // Возвращаем массив постов в формате JSON

$connection->close();
?>