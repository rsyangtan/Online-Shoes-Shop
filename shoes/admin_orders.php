<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:login.php');
    exit;
}

if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $update_payment = $_POST['update_payment'];
    mysqli_query($conn, "UPDATE `orders` SET payment_status = '$update_payment' WHERE id = '$order_id'") or die('query failed');
    $message[] = 'Payment status has been updated!';
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `orders` WHERE id = '$delete_id'") or die('query failed');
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
   <title>Placed Orders</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Admin CSS (same as admin page) -->
   <link rel="stylesheet" href="css/admin_style.css">

   
   <style>
      body {
           font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
           background: #D2B48C;
           margin: 0;
           padding: 0;
           color: #fff;
       }
       /* Table Styling */
       .placed-orders {
           padding: 20px;
       }

       .placed-orders h1 {
           font-size: 2rem;
           color: #5c4033;
           margin-bottom: 20px;
           text-transform: uppercase;
           text-align: center;
       }

       table {
           width: 95%;
           margin: 0 auto;
           border-collapse: collapse;
           background: #f3e5ab;
           color: #4b2e2e;
           border-radius: 12px;
           overflow: hidden;
           box-shadow: 0 6px 15px rgba(0,0,0,0.3);
           font-size: 0.95rem;
       }

       table th, table td {
           border: 1px solid #e0c097;
           padding: 10px;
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
       .option-btn, .delete-btn {
           padding: 6px 12px;
           border: none;
           border-radius: 6px;
           color: #fff;
           font-size: 0.85rem;
           cursor: pointer;
           margin: 2px;
           text-decoration: none;
           display: inline-block;
       }

       .option-btn {
           background: #a97142;
       }

       .option-btn:hover {
           background: #8b5e3c;
       }

       .delete-btn {
           background: #b23c17;
       }

       .delete-btn:hover {
           background: #8b2c10;
       }

       select {
           padding: 4px;
           border-radius: 5px;
           border: 1px solid #ccc;
           font-size: 0.85rem;
       }

       .empty {
           margin-top: 30px;
           color: #5c4033;
           font-size: 1.3rem;
           text-align: center;
       }
   </style>
</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="placed-orders">

   <h1>Placed Orders</h1>

   <?php
   $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');

   if(mysqli_num_rows($select_orders) > 0){
       echo "<table>
           <thead>
               <tr>
                   <th>User ID</th>
                   <th>Placed On</th>
                   <th>Name</th>
                   <th>Number</th>
                   <th>Email</th>
                   <th>Address</th>
                   <th>Total Products</th>
                   <th>Total Price</th>
                   <th>Payment Method</th>
                   <th>Size</th>
                   <th>Payment Status</th>
                   <th>Action</th>
               </tr>
           </thead>
           <tbody>";

       while($fetch_orders = mysqli_fetch_assoc($select_orders)){
           echo "<tr>
               <td>{$fetch_orders['user_id']}</td>
               <td>{$fetch_orders['placed_on']}</td>
               <td>{$fetch_orders['name']}</td>
               <td>{$fetch_orders['number']}</td>
               <td>{$fetch_orders['email']}</td>
               <td>{$fetch_orders['address']}</td>
               <td>{$fetch_orders['total_products']}</td>
               <td>Rs.{$fetch_orders['total_price']}/-</td>
               <td>{$fetch_orders['method']}</td>
               <td>".($fetch_orders['size'] ?? '')."</td>
               <td>
                   <form method='post' style='display:inline;'>
                       <input type='hidden' name='order_id' value='{$fetch_orders['id']}'>
                       <select name='update_payment'>
                           <option disabled selected>{$fetch_orders['payment_status']}</option>
                           <option value='pending'>pending</option>
                           <option value='completed'>completed</option>
                       </select>
                       <input type='submit' name='update_order' value='Update' class='option-btn'>
                   </form>
               </td>
               <td>
                   <a href='admin_orders.php?delete={$fetch_orders['id']}' class='delete-btn' onclick=\"return confirm('Delete this order?');\">Delete</a>
               </td>
           </tr>";
       }

       echo "</tbody></table>";
   } else {
       echo '<p class="empty">No orders placed yet!</p>';
   }
   ?>

</section>

<script src="js/admin_script.js"></script>
</body>
</html>
