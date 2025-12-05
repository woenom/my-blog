<?php  
if (isset($_POST['post-submit'])){
  include 'src/config/database.php';
  $title = htmlspecialchars (trim ($_POST['post-title']));
  $content = htmlspecialchars (trim ($_POST['post-text']));
  $user_id = $_SESSION['user_id'];
  $insertQuery = $connection->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
  $insertQuery->bind_param("sss",$user_id, $title, $content);
  if ($insertQuery->execute()) {
      $message = "Пост отправлен";
  } else {
      $message = "Error: ".$insertQuery->error;
  }
  $insertQuery->close();
  //Сообщение для отладки отправки формы
  //echo $message;
  $connection->close();
  echo 
  "<script>
    window.location.href = '';
  </script>";
}
?>