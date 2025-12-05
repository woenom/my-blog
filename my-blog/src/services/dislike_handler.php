<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
$response = ['success' => false, 'message' => 'Неизвестная ошибка.'];

include '../config/database.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['postId'])) {
    $postId = intval($_POST['postId']); // Получаем ID поста и приводим к целому числу для безопасности

    // --- Безопасное обновление данных в базе ---
    // Используем подготовленные выражения для защиты от SQL-инъекций
    $stmt = $connection->prepare("UPDATE posts SET dislikes = dislikes + 1 WHERE id = ?");

    if ($stmt) {
        $stmt->bind_param("i", $postId); // "i" означает, что $postId - это integer

        if ($stmt->execute()) {
            // Запрос успешно выполнен. Получим новое количество лайков.
            $selectStmt = $connection->prepare("SELECT dislikes FROM posts WHERE id = ?");
            if ($selectStmt) {
                $selectStmt->bind_param("i", $postId);
                $selectStmt->execute();
                $selectStmt->bind_result($newLikesCount);
                $selectStmt->fetch();
                $selectStmt->close();

                $response = [
                    'success' => true,
                    'message' => 'Лайк успешно добавлен!',
                    'newLikesCount' => $newLikesCount
                ];
            } else {
                $response = ['success' => false, 'message' => 'Ошибка при получении нового количества лайков.'];
            }
            $stmt->close();
        } else {
            $response = ['success' => false, 'message' => 'Ошибка выполнения запроса к базе данных: ' . $stmt->error];
            $stmt->close();
        }
    } else {
        $response = ['success' => false, 'message' => 'Ошибка подготовки запроса к базе данных: ' . $conn->error];
    }
} else {
    $response = ['success' => false, 'message' => 'Некорректный запрос.'];
}
//Сообщение для отладки отправки формы
//echo $message;
$connection->close();
echo json_encode($response);
?>