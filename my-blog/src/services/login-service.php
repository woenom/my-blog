<?php  
if (isset($_POST['login-submit'])){
  include 'src/config/database.php';
  $login = htmlspecialchars (trim ($_POST['auth-login']));
  $password = htmlspecialchars (trim ($_POST['auth-password']));
  $checkPasswordQuery = $connection->prepare("SELECT * FROM users WHERE login = ?");
  $checkPasswordQuery->bind_param("s", $login);
  $checkPasswordQuery->execute();
  $result = $checkPasswordQuery->get_result();
  if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $stored_password_hash = $row['password_hash'];
      if (password_verify($password, $stored_password_hash)) {
          $message = "Вы вошли в аккаунт";
          $_SESSION['user_id'] = $row['id'];
      } else {
          $message = "Неверный пароль.";
      }
  } else {
      $message = "Пользователь с таким логином не найден.";
  }

  $checkPasswordQuery->close();
  //Сообщение для отладки отправки формы
  //echo $message;
  $connection->close();
  echo 
  "<script>
    window.location.href = '';
  </script>";
}
?>