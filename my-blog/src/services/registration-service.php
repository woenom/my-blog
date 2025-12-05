<?php  
if (isset($_POST['reg-submit'])){
  include 'src/config/database.php';
  $login = htmlspecialchars (trim ($_POST['reg-login']));
  $password = htmlspecialchars (trim ($_POST['reg-password']));
  $confirm_password = htmlspecialchars (trim($_POST["confirmPassword"]));
  if ($password!=$confirm_password) {
    $message = "Подтвердите пароль";
  } else{
  $password_hash = password_hash($password, PASSWORD_DEFAULT);
  $checkLoginQuery = $connection->prepare("SELECT id FROM users WHERE login = ?");
  $checkLoginQuery->bind_param("s", $login);
  $checkLoginQuery->execute();
  $checkLoginQuery->store_result();
  if ($checkLoginQuery->num_rows > 0) {
      $message = "Этот логин уже зарегистрирован.";
  }else{
  $insertQuery = $connection->prepare("INSERT INTO users (login, password_hash) VALUES (?, ?)");
  $insertQuery->bind_param("ss", $login, $password_hash);
  if ($insertQuery->execute()) {
      $message = "Аккаунт создан";
  } else {
      $message = "Error: ".$insertQuery->error;
  }
  $insertQuery->close();
  }
  $checkLoginQuery->close();
  }
  //Сообщение для отладки отправки формы
  //echo $message;
  $connection->close();
  echo 
  "<script>
    window.location.href = '';
  </script>";
}
?>