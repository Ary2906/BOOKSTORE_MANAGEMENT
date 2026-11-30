<?php

include 'config.php';

session_start();

$admin_id = require_login('admin_id');

if(isset($_POST['update_order'])){
   $update_payment = input($_POST, 'update_payment');
   if(in_array($update_payment, ['pending', 'completed'], true)){
      db_query($conn, "UPDATE `orders` SET payment_status = ? WHERE id = ?", [$update_payment, (int)input($_POST, 'order_id')]);
      $message[] = 'payment status has been updated!';
   }
}

if(isset($_GET['delete'])){
   db_query($conn, "DELETE FROM `orders` WHERE id = ?", [(int)input($_GET, 'delete')]);
   header('location:admin_orders.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>orders</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="orders">

   <h1 class="title">Bill Invoice of Order</h1>

   <div class="box-container">
      <?php
      $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
      if(mysqli_num_rows($select_orders) > 0){
         while($fetch_orders = mysqli_fetch_assoc($select_orders)){
      ?>
      <div class="box">
         <p> user id : <span><?php echo e($fetch_orders['user_id']); ?></span> </p>
         <p> placed on : <span><?php echo e($fetch_orders['placed_on']); ?></span> </p>
         <p> name : <span><?php echo e($fetch_orders['name']); ?></span> </p>
         <p> number : <span><?php echo e($fetch_orders['number']); ?></span> </p>
         <p> email : <span><?php echo e($fetch_orders['email']); ?></span> </p>
         <p> address : <span><?php echo e($fetch_orders['address']); ?></span> </p>
         <p> total products : <span><?php echo e($fetch_orders['total_products']); ?></span> </p>
         <p> total price : <span>Rs.<?php echo e($fetch_orders['total_price']); ?>/-</span> </p>
         <p> payment method : <span><?php echo e($fetch_orders['method']); ?></span> </p>
         <form action="" method="post">
            <input type="hidden" name="order_id" value="<?php echo e($fetch_orders['id']); ?>">
            <select name="update_payment">
               <option value="" selected disabled><?php echo e($fetch_orders['payment_status']); ?></option>
               <option value="pending">pending</option>
               <option value="completed">completed</option>
            </select>
            <input type="submit" value="update" name="update_order" class="option-btn">
            <a href="admin_orders.php?delete=<?php echo e($fetch_orders['id']); ?>" onclick="return confirm('delete this order?');" class="delete-btn">delete</a>
         </form>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no orders placed yet!</p>';
      }
      ?>
   </div>

</section>










<!-- custom admin js file link  -->
<script src="js/admin_script.js"></script>

</body>
</html>