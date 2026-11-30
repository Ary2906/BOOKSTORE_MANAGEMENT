<?php
// Shared security helpers. Loaded by config.php.

// Escape a value before printing it into HTML.
function e($value){
   return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Run a prepared statement. Returns a result set for SELECT, true otherwise.
function db_query($conn, $sql, $params = []){
   $stmt = mysqli_prepare($conn, $sql);
   if(!$stmt){
      error_log('prepare failed: '.mysqli_error($conn));
      die('query failed');
   }
   if($params){
      $values = array_values($params);
      mysqli_stmt_bind_param($stmt, str_repeat('s', count($values)), ...$values);
   }
   if(!mysqli_stmt_execute($stmt)){
      error_log('execute failed: '.mysqli_stmt_error($stmt));
      die('query failed');
   }
   $result = mysqli_stmt_get_result($stmt);
   return $result === false ? true : $result;
}

// Read a request field as a string (rejects array input).
function input($source, $key, $default = ''){
   return isset($source[$key]) && is_string($source[$key]) ? $source[$key] : $default;
}

function require_login($session_key){
   if(!isset($_SESSION[$session_key])){
      header('location:login.php');
      exit;
   }
   return $_SESSION[$session_key];
}

// Add a product to the cart. Name, price and image come from the database,
// never from the browser.
function add_product_to_cart($conn, $user_id, $product_name, $quantity){
   $result = db_query($conn, "SELECT * FROM `products` WHERE name = ? LIMIT 1", [$product_name]);
   $product = mysqli_fetch_assoc($result);
   if(!$product){
      return 'product not found!';
   }
   $in_cart = db_query($conn, "SELECT id FROM `cart` WHERE name = ? AND user_id = ?", [$product['name'], $user_id]);
   if(mysqli_num_rows($in_cart) > 0){
      return 'already added to cart!';
   }
   db_query($conn, "INSERT INTO `cart`(user_id, name, price, quantity, image) VALUES(?, ?, ?, ?, ?)",
      [$user_id, $product['name'], sale_price($product), max(1, (int)$quantity), $product['image']]);
   return 'product added to cart!';
}

function sale_price($product){
   $price = (int)$product['price'];
   $discount = min(100, max(0, (int)($product['discount'] ?? 0)));
   return (int)round($price - ($price * $discount / 100));
}

// Validate and store an uploaded cover image.
// Returns [file name, null] on success or [null, error message].
function save_product_image($file){
   if(!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])){
      return [null, 'image upload failed!'];
   }
   if($file['size'] > 2000000){
      return [null, 'image size is too large'];
   }
   $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
   $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
   if(!isset($types[$mime]) || getimagesize($file['tmp_name']) === false){
      return [null, 'only JPG and PNG images are allowed!'];
   }
   $name = bin2hex(random_bytes(16)).'.'.$types[$mime];
   if(!move_uploaded_file($file['tmp_name'], __DIR__.'/uploaded_img/'.$name)){
      return [null, 'image could not be saved!'];
   }
   return [$name, null];
}

function delete_product_image($name){
   $path = __DIR__.'/uploaded_img/'.basename((string)$name);
   if(is_file($path)){
      unlink($path);
   }
}
