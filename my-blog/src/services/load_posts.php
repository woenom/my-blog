<?php
include '../config/database.php';

// Определяем, с какого поста начинать загрузку
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 0;

$sql = "SELECT * FROM posts ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $connection->query($sql);

$posts = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $posts[] = $row; // Добавляем каждую строку в массив
    }
}

// Устанавливаем заголовок для JSON ответа
header('Content-Type: application/json');
echo json_encode($posts); // Возвращаем массив постов в формате JSON

$connection->close();
?>