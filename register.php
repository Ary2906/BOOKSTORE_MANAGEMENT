<?php

include 'config.php';

if(isset($_POST['submit'])){

   $name = trim(input($_POST, 'name'));
   $email = trim(input($_POST, 'email'));
   $password = input($_POST, 'password');

   $select_users = db_query($conn, "SELECT id FROM `users` WHERE email = ?", [$email]);

   if($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === ''){
      $message[] = 'please enter a valid name, email and password!';
   }elseif(mysqli_num_rows($select_users) > 0){
      $message[] = 'user already exist!';
   }elseif($password !== input($_POST, 'cpassword')){
      $message[] = 'confirm password not matched!';
   }else{
      // New accounts are always customers. Promote admins in the database only.
      db_query($conn, "INSERT INTO `users`(name, email, password, user_type) VALUES(?, ?, ?, 'user')",
         [$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
      header('location:login.php');
      exit;
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>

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
      <h3>register now</h3>
      <input type="text" name="name" placeholder="enter your name" required class="box">
      <input type="email" name="email" placeholder="enter your email" required class="box">
      <input type="password" name="password" placeholder="enter your password" required class="box">
      <input type="password" name="cpassword" placeholder="confirm your password" required class="box">
      <input type="submit" name="submit" value="register now" class="btn">
      <p>already have an account? <a href="login.php">login now</a></p>
   </form>

</div>

</body>
</html>