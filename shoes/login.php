<?php
@include 'config.php';
session_start();

if(isset($_POST['submit'])){
   $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $email = mysqli_real_escape_string($conn, $filter_email);
   $filter_pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);
   $pass = mysqli_real_escape_string($conn, md5($filter_pass));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $row = mysqli_fetch_assoc($select_users);

      if($row['user_type'] == 'admin'){
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
      }elseif($row['user_type'] == 'user'){
         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email'];
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
      }else{
         $message[] = 'No user found!';
      }
   }else{
      $message[] = 'Incorrect email or password!';
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      body {
         margin: 0;
         padding: 0;
         font-family: 'Poppins', sans-serif;
         display: flex;
         justify-content: center;
         align-items: center;
         height: 100vh;
         background: url('images/wood-bg.jpg') no-repeat center center/cover;
      }

      .form-container {
         background: rgba(210, 180, 140, 0.2); /* Light brown transparent */
         backdrop-filter: blur(12px); /* Blurry effect */
         padding: 40px;
         border-radius: 15px;
         box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
         width: 350px;
         text-align: center;
         animation: fadeIn 0.8s ease-in-out;
      }

      @keyframes fadeIn {
         from { opacity: 0; transform: translateY(20px); }
         to { opacity: 1; transform: translateY(0); }
      }

      .form-container h3 {
         margin-bottom: 20px;
         color: #5A3E2B; /* Dark brown */
         font-size: 28px;
         font-weight: bold;
      }

      .box {
         width: 100%;
         padding: 12px;
         margin: 10px 0;
         border: 1px solid #C19A6B;
         border-radius: 8px;
         background: rgba(255, 255, 255, 0.8);
         font-size: 16px;
         outline: none;
         transition: 0.3s;
      }

      .box:focus {
         border-color: #8B4513;
         box-shadow: 0 0 8px rgba(139, 69, 19, 0.4);
      }

      .btn {
         width: 100%;
         padding: 12px;
         margin-top: 15px;
         background: #D2B48C; /* Light brown */
         color: white;
         font-size: 18px;
         border: none;
         border-radius: 8px;
         cursor: pointer;
         transition: 0.3s;
      }

      .btn:hover {
         background: #8B4513; /* Dark brown */
      }

      .form-container p {
         margin-top: 15px;
         font-size: 14px;
         color: #5A3E2B;
      }

      .form-container p a {
         color: #8B4513;
         font-weight: bold;
         text-decoration: none;
      }

      .form-container p a:hover {
         text-decoration: underline;
      }

      .message {
         background: #ffcccc;
         color: #900;
         padding: 10px;
         border-radius: 8px;
         margin-bottom: 10px;
      }
   </style>
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<div class="message">'.$msg.'</div>';
   }
}
?>
   
<section class="form-container">
   <form action="" method="post">
      <h3>Login Now</h3>
      <input type="email" name="email" class="box" placeholder="Enter your email" required>
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>
      <input type="submit" class="btn" name="submit" value="Login Now">
      <p>Don't have an account? <a href="register.php">Register now</a></p>
   </form>
</section>

</body>
</html>
