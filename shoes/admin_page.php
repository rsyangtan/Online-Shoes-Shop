<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:login.php');
    exit;
}

/**
 * Dashboard Algorithm Formulas:
 * 
 * 1. Total Pending = Σ(order.total_price) where order.payment_status = 'pending'
 * 2. Total Completed = Σ(order.total_price) where order.payment_status = 'completed'
 * 3. Orders Count = |Orders|
 * 4. Products Count = |Products|
 * 5. Accounts Count = |Users|
 * 6. Messages Count = |Messages|
 */

// Fetch all required counts and totals
$total_pendings = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT SUM(total_price) AS total FROM `orders` WHERE payment_status='pending'"))['total'] ?? 0;

$total_completes = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT SUM(total_price) AS total FROM `orders` WHERE payment_status='completed'"))['total'] ?? 0;

$number_of_orders = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM `orders`"))[0];
$number_of_products = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM `products`"))[0];
$number_of_account = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM `users`"))[0];
$number_of_messages = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM `message`"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
      body {
           font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
           background: #D2B48C;
           margin: 0;
           padding: 0;
           color: #fff;
       }

       /* ====== Dashboard Section ====== */
       .dashboard {
           text-align: center;
           padding: 30px;
       }
       .dashboard h1.title {
           font-size: 2.5rem;
           margin-bottom: 25px;
           color: #5A3E2B;
           text-transform: uppercase;
           letter-spacing: 2px;
       }

       /* ====== Table Styling ====== */
       table.dashboard-table {
           width: 85%;
           margin: 30px auto;
           border-collapse: collapse;
           background: #f3e5ab;
           color: #4b2e2e;
           border-radius: 12px;
           overflow: hidden;
           box-shadow: 0 6px 15px rgba(0,0,0,0.3);
       }
       table.dashboard-table th, 
       table.dashboard-table td {
           border: 1px solid #e0c097;
           padding: 16px;
           text-align: center;
           font-size: 1rem;
       }
       table.dashboard-table th {
           background: #8b5e3c;
           color: #fff;
           font-weight: bold;
           text-transform: uppercase;
       }
       table.dashboard-table tr:nth-child(even) {
           background: #f9f1d1;
       }
       table.dashboard-table tr:hover {
           background: #f7deb4;
           transition: 0.3s;
       }

       /* ====== Button Styling ====== */
       .btn-link {
           display: inline-block;
           padding: 8px 18px;
           background: #a97142;
           color: #fff;
           border-radius: 6px;
           text-decoration: none;
           font-weight: bold;
           font-size: 0.9rem;
           transition: background 0.3s, transform 0.2s;
       }
       .btn-link:hover {
           background: #8b5e3c;
           transform: scale(1.05);
       }
      
       
   </style>
</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="dashboard">
   <h1 class="title">Dashboard Overview</h1>

   <table class="dashboard-table">
       <thead>
           <tr>
               <th>Metric</th>
               <th>Value</th>
               <th>Action</th>
           </tr>
       </thead>
       <tbody>
           <tr>
               <td>Total Pending Payments</td>
               <td>Rs.<?php echo $total_pendings; ?>/-</td>
               <td><a href="admin_orders.php" class="btn-link">View Pending Orders</a></td>
           </tr>
           <tr>
               <td>Total Completed Payments</td>
               <td>Rs.<?php echo $total_completes; ?>/-</td>
               <td><a href="admin_orders.php" class="btn-link">View Completed Orders</a></td>
           </tr>
           <tr>
               <td>Total Orders</td>
               <td><?php echo $number_of_orders; ?></td>
               <td><a href="admin_orders.php" class="btn-link">View All Orders</a></td>
           </tr>
           <tr>
               <td>Total Products</td>
               <td><?php echo $number_of_products; ?></td>
               <td><a href="admin_products.php" class="btn-link">View Products</a></td>
           </tr>
           <tr>
               <td>Total Accounts</td>
               <td><?php echo $number_of_account; ?></td>
               <td><a href="admin_users.php" class="btn-link">View Accounts</a></td>
           </tr>
           <tr>
               <td>Total Messages</td>
               <td><?php echo $number_of_messages; ?></td>
               <td><a href="admin_contacts.php" class="btn-link">View Messages</a></td>
           </tr>
       </tbody>
   </table>
</section>

<script src="js/admin_script.js"></script>
</body>
</html>
