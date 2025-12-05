<?php  
if (isset($_POST['logout-submit'])){
  session_destroy();
  echo 
  "<script>
    window.location.href = '';
  </script>";
}
?>