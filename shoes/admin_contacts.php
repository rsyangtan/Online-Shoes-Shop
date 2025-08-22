<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'] ?? null;

if (!$admin_id) {
   header('location:login.php');
   exit;
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `message` WHERE id = '$delete_id'") or die('query failed');
   header('location:admin_contacts.php');
   exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Messages</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
      body {
         background:#D2B48C ;
         font-family: 'Segoe UI', sans-serif;
         margin: 0;
         padding: 0;
         color: #fff;
      }

      h1.title {
         text-align: center;
         color: #5A3E2B;
         text-transform: uppercase;
         margin-top: 20px;
         letter-spacing: 2px;
      }

      .messages .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
         gap: 20px;
         padding: 30px;
      }

      .messages .box {
         background: #f3e5ab;
         color: #4b2e2e;
         padding: 20px;
         border-radius: 12px;
         box-shadow: 0 6px 20px rgba(0,0,0,0.3);
         transition: 0.3s;
         position: relative;
      }

      .messages .box:hover {
         transform: translateY(-5px);
         box-shadow: 0 12px 25px rgba(0,0,0,0.4);
      }

      .messages .box p {
         margin: 8px 0;
         font-size: 0.95rem;
      }

      .messages .box span {
         font-weight: bold;
         color: #8b5e3c;
      }

      .delete-btn {
         display: inline-block;
         background: #b23c17;
         color: #fff;
         padding: 8px 16px;
         border-radius: 6px;
         text-decoration: none;
         font-size: 0.85rem;
         margin-top: 12px;
         transition: 0.3s;
      }

      .delete-btn:hover {
         background: #8b2c10;
         transform: scale(1.05);
      }

      .empty {
         text-align: center;
         font-size: 1.2rem;
         color: #f3e5ab;
         margin: 50px 0;
      }
   </style>
</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="messages">

   <h1 class="title">User Messages</h1>

   <div class="box-container">
      <?php
         $select_message = mysqli_query($conn, "SELECT * FROM `message`") or die('query failed');
         if(mysqli_num_rows($select_message) > 0){
            while($fetch_message = mysqli_fetch_assoc($select_message)){
      ?>
      <div class="box">
         <p>User ID : <span><?php echo $fetch_message['user_id']; ?></span></p>
         <p>Name : <span><?php echo $fetch_message['name']; ?></span></p>
         <p>Number : <span><?php echo $fetch_message['number']; ?></span></p>
         <p>Email : <span><?php echo $fetch_message['email']; ?></span></p>
         <p>Message : <span><?php echo $fetch_message['message']; ?></span></p>
         <a href="admin_contacts.php?delete=<?php echo $fetch_message['id']; ?>" onclick="return confirm('Delete this message?');" class="delete-btn">Delete</a>
      </div>
      <?php
         }
      } else {
         echo '<p class="empty">You have no messages!</p>';
      }
      ?>
   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>
