<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'] ?? null;

if (!$admin_id) {
    header('location:login.php');
    exit;
}

if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']); // prevent SQL injection
    mysqli_query($conn, "DELETE FROM `users` WHERE id = '$delete_id'") or die('query failed');
    header('location:admin_users.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Users</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Admin CSS -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
     body {
         font-family: 'Segoe UI', sans-serif;
         background: #D2B48C;
         margin: 0;
         padding: 0;
         color: #fff;
      }

      .users {
         padding: 30px;
         text-align: center;
      }

      .users h1 {
         font-size: 2.5rem;
         color: #5A3E2B;
         margin-bottom: 25px;
         text-transform: uppercase;
         letter-spacing: 2px;
      }

      table {
         width: 95%;
         margin: 0 auto;
         border-collapse: collapse;
         background: #f3e5ab;
         color: #4b2e2e;
         border-radius: 12px;
         overflow: hidden;
         box-shadow: 0 6px 20px rgba(0,0,0,0.3);
         font-size: 0.95rem;
      }

      table th, table td {
         border: 1px solid #e0c097;
         padding: 12px;
         text-align: center;
      }

      table th {
         background: #8b5e3c;
         color: #fff;
         font-weight: bold;
         text-transform: uppercase;
      }

      table tr:nth-child(even) {
         background: #f9f1d1;
      }

      table tr:hover {
         background: #f7deb4;
         transition: 0.3s;
      }

      /* Buttons */
      .delete-btn {
         padding: 6px 12px;
         border: none;
         border-radius: 6px;
         color: #fff;
         font-size: 0.85rem;
         cursor: pointer;
         margin: 2px;
         text-decoration: none;
         display: inline-block;
         background: #b23c17;
         transition: 0.3s;
      }

      .delete-btn:hover {
         background: #8b2c10;
         transform: scale(1.05);
      }

      .empty {
         margin-top: 30px;
         color: #f3e5ab;
         font-size: 1.3rem;
      }
   </style>
</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="users">

   <h1 class="title">Users & Admin Accounts</h1>

   <div class="box-container">
      <?php
         $select_users = mysqli_query($conn, "SELECT * FROM `users`") or die('query failed');
         if(mysqli_num_rows($select_users) > 0){
            while($fetch_users = mysqli_fetch_assoc($select_users)){
      ?>
      <div class="box">
         <p>User ID : <span><?php echo $fetch_users['id']; ?></span></p>
         <p>Username : <span><?php echo htmlspecialchars($fetch_users['name']); ?></span></p>
         <p>Email : <span><?php echo htmlspecialchars($fetch_users['email']); ?></span></p>
         <p>User Type : 
            <span style="color:<?php echo ($fetch_users['user_type'] == 'admin') ? 'var(--orange)' : '#4b2e2e'; ?>">
               <?php echo $fetch_users['user_type']; ?>
            </span>
         </p>
         <a href="admin_users.php?delete=<?php echo $fetch_users['id']; ?>" onclick="return confirm('Delete this user?');" class="delete-btn">
            Delete
         </a>
      </div>
      <?php
         }
      } else {
         echo '<p class="empty" style="text-align:center; margin-top:20px;">No users found!</p>';
      }
      ?>
   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>
