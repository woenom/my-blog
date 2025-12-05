<?php  
if (isset($_POST['comment-submit'])){
  include 'src/config/database.php';
  $text = htmlspecialchars (trim ($_POST['comment_text']));
  $user_id = $_SESSION['user_id'];
  $post_id = $_POST['post_id'];
  $insertQuery = $connection->prepare("INSERT INTO comments (post_id, user_id, text) VALUES (?, ?, ?)");
  $insertQuery->bind_param("sss",$post_id, $user_id, $text);
  if ($insertQuery->execute()) {
      $message = "Коментарий отправлен";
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