<?php

include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $email = input($_POST, 'email');
   $password = input($_POST, 'password');
   $login_row = null;

   $result = db_query($conn, "SELECT * FROM `users` WHERE email = ?", [$email]);
   while($row = mysqli_fetch_assoc($result)){
      $stored = $row['password'];
      $is_old_md5 = (bool)preg_match('/^[a-f0-9]{32}$/', $stored);
      $matches = $is_old_md5 ? hash_equals($stored, md5($password)) : password_verify($password, $stored);

      if($matches){
         // Upgrade old MD5 passwords the first time the user logs in.
         if($is_old_md5 || password_needs_rehash($stored, PASSWORD_DEFAULT)){
            db_query($conn, "UPDATE `users` SET password = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $row['id']]);
         }
         $login_row = $row;
         break;
      }
   }

   if($login_row && in_array($login_row['user_type'], ['admin', 'user'], true)){
      session_regenerate_id(true);
      $_SESSION = [];
      $role = $login_row['user_type'];
      $_SESSION[$role.'_name'] = $login_row['name'];
      $_SESSION[$role.'_email'] = $login_row['email'];
      $_SESSION[$role.'_id'] = $login_row['id'];
      header('location:'.($role === 'admin' ? 'admin_page.php' : 'home.php'));
      exit;
   }

   $message[] = 'incorrect email or password!';

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
   
<div class="form-container">

   <form action="" method="post">
      <h3>login now</h3>
      <input type="email" name="email" placeholder="enter your email" required class="box">
      <input type="password" name="password" placeholder="enter your password" required class="box">
      <input type="submit" name="submit" value="login now" class="btn">
      <p>don't have an account? <a href="register.php">register now</a></p>
   </form>

</div>

</body>
</html>