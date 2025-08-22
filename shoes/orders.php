<?php
@include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user orders securely
$stmt = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Your Orders</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
       .orders-table {
           width: 90%;
           margin: 30px auto;
           border-collapse: collapse;
           background: #fdf6e3; /* Light brown / beige */
           box-shadow: 0 0 10px rgba(0,0,0,0.1);
       }

       .orders-table th {
           background: #d2b48c; /* Tan */
           color: #fff;
           padding: 12px;
           text-align: left;
           font-weight: bold;
       }

       .orders-table td {
           border: 1px solid #d2b48c;
           padding: 10px;
           text-align: left;
       }

       .orders-table tr:nth-child(even) {
           background: #f9f3e8; /* Lighter beige */
       }

       .empty {
           text-align: center;
           color: #555;
           margin-top: 30px;
           font-size: 18px;
       }

       .status-pending {
           color: tomato;
           font-weight: bold;
       }

       .status-completed {
           color: green;
           font-weight: bold;
       }
   </style>
</head>
<body>
   
<?php @include 'header.php'; ?>



<section class="placed-orders">
    <h1 class="title">Placed Orders</h1>

    <?php if ($result_orders->num_rows > 0): ?>
        <table class="orders-table">
            <tr>
                <th>Placed On</th>
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Address</th>
                <th>Payment Method</th>
                <th>Size</th>
                <th>Products</th>
                <th>Total Price</th>
                <th>Payment Status</th>
            </tr>
            <?php while ($order = $result_orders->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['placed_on']); ?></td>
                    <td><?php echo htmlspecialchars($order['name']); ?></td>
                    <td><?php echo htmlspecialchars($order['number']); ?></td>
                    <td><?php echo htmlspecialchars($order['email']); ?></td>
                    <td><?php echo htmlspecialchars($order['address']); ?></td>
                    <td><?php echo htmlspecialchars($order['method']); ?></td>
                    <td><?php echo !empty($order['size']) ? htmlspecialchars($order['size']) : '-'; ?></td>
                    <td><?php echo htmlspecialchars($order['total_products']); ?></td>
                    <td>Rs <?php echo htmlspecialchars($order['total_price']); ?>/-</td>
                    <td class="<?php echo ($order['payment_status'] === 'pending') ? 'status-pending' : 'status-completed'; ?>">
                        <?php echo htmlspecialchars($order['payment_status']); ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="empty">No orders placed yet!</p>
    <?php endif; ?>
</section>

<?php @include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
