<?php
@include 'config.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = [];

// Handle order submission
if (isset($_POST['order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method'] ?? '');
    $size = mysqli_real_escape_string($conn, $_POST['size'] ?? '');
    
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin_code']);
    
    $address = "$city, $state, $country - $pin";
    $placed_on = date('d-M-Y');

    // Fetch cart items
    $cart_total = 0;
    $cart_products = [];
    $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');

    if (mysqli_num_rows($cart_query) > 0) {
        while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $cart_products[] = $cart_item['name'].' ('.$cart_item['quantity'].') ';
            $cart_total += $cart_item['price'] * $cart_item['quantity'];
        }
    }

    if ($cart_total == 0) {
        $message[] = 'Your cart is empty!';
    } else {
        $total_products = implode(', ', $cart_products);

        // Check duplicate order
        $order_query = mysqli_query($conn, "SELECT * FROM `orders` 
            WHERE name='$name' AND number='$number' AND email='$email' 
            AND method='$method' AND size='$size' AND address='$address' 
            AND total_products='$total_products' AND total_price='$cart_total'
        ") or die('query failed');

        if (mysqli_num_rows($order_query) > 0) {
            $message[] = 'Order already placed!';
        } else {
            // Insert order
            mysqli_query($conn, "INSERT INTO `orders`
            (user_id, name, number, email, method, size, address, total_products, total_price, placed_on) 
            VALUES
            ('$user_id', '$name', '$number', '$email', '$method', '$size', '$address', '$total_products', '$cart_total', '$placed_on')")
            or die('query failed');

            // Clear cart
            mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
            $message[] = 'Order placed successfully!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>

   <!-- Google Font & Font Awesome -->
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <style>
       /* ===== Global Styling ===== */
       *{
           margin:0;
           padding:0;
           box-sizing:border-box;
           font-family: 'Poppins', sans-serif;
       }
       body{
           background-color: #f7f3ef;
           color: #4b2e2e;
       }
       a{
           color:#b3754a;
           text-decoration:none;
       }
       a:hover{
           text-decoration:underline;
       }

       /* ===== Header & Footer Placeholder ===== */
       header, footer{
           background:#b3754a;
           color:#fff;
           padding:20px;
           text-align:center;
       }

       /* ===== Page Heading ===== */
       .heading{
           text-align:center;
           padding:40px 20px;
           background:#e8d4c4;
       }
       .heading h3{
           font-size:30px;
           margin-bottom:10px;
       }
       .heading p{
           font-size:18px;
       }

       /* ===== Messages ===== */
       .message{
           max-width:600px;
           margin:20px auto;
           padding:15px;
           background:#f0e3d1;
           border:1px solid #b3754a;
           border-radius:10px;
           text-align:center;
           color:#4b2e2e;
           font-weight:500;
       }

       /* ===== Display Order Section ===== */
       .display-order{
           max-width:800px;
           margin:30px auto;
           padding:20px;
           background:#fff;
           border-radius:15px;
           box-shadow:0 4px 15px rgba(0,0,0,0.1);
       }
       .display-order p{
           font-size:18px;
           padding:8px 0;
           display:flex;
           justify-content:space-between;
           border-bottom:1px solid #eee;
       }
       .grand-total{
           margin-top:20px;
           font-size:22px;
           font-weight:700;
           color:#b3754a;
           text-align:right;
       }

       /* ===== Checkout Form ===== */
       .checkout{
           max-width:900px;
           margin:40px auto;
           padding:30px;
           background:#fff;
           border-radius:15px;
           box-shadow:0 4px 20px rgba(0,0,0,0.1);
       }
       .checkout h3{
           text-align:center;
           margin-bottom:25px;
           font-size:28px;
           color:#4b2e2e;
       }
       .checkout .flex{
           display:grid;
           grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
           gap:20px;
       }
       .checkout .inputBox{
           display:flex;
           flex-direction:column;
       }
       .checkout .inputBox span{
           font-weight:500;
           margin-bottom:8px;
       }
       .checkout .inputBox input,
       .checkout .inputBox select{
           padding:12px;
           border-radius:8px;
           border:1px solid #b3754a;
           background:#fef9f5;
           font-size:16px;
           transition:0.3s;
       }
       .checkout .inputBox input:focus,
       .checkout .inputBox select:focus{
           border-color:#8d5a38;
           outline:none;
           background:#fff8f3;
       }

       /* ===== Button ===== */
       .btn{
           display:block;
           width:200px;
           margin:30px auto 0;
           padding:12px 20px;
           background:#b3754a;
           color:#fff;
           border:none;
           border-radius:25px;
           font-size:18px;
           cursor:pointer;
           transition:0.3s;
       }
       .btn:hover{
           background:#8d5a38;
           transform:scale(1.05);
       }

       /* ===== Responsive ===== */
       @media(max-width:600px){
           .heading h3{font-size:24px;}
           .checkout h3{font-size:22px;}
       }
   </style>
</head>
<body>

<header>
    <h1>My Shoe Store</h1>
</header>

<?php if(!empty($message)) : ?>
    <?php foreach($message as $msg): ?>
        <div class="message"><?= $msg; ?></div>
    <?php endforeach; ?>
<?php endif; ?>

<section class="heading">
    <h3>Checkout Order</h3>
    <p><a href="home.php">Home</a> / Checkout</p>
</section>

<section class="display-order">
    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
                $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
                $grand_total += $total_price;
                echo "<p>{$fetch_cart['name']} <span>(Rs.{$fetch_cart['price']}/- x {$fetch_cart['quantity']})</span></p>";
            }
        } else {
            echo '<p class="empty">Your cart is empty</p>';
        }
    ?>
    <div class="grand-total">Grand Total: <span>Rs.<?php echo $grand_total; ?>/-</span></div>
</section>

<section class="checkout">
    <form action="" method="POST">
        <h3>Place Your Order</h3>
        <div class="flex">

            <div class="inputBox">
                <span>Your Name :</span>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="inputBox">
                <span>Your Number :</span>
                <input type="number" name="number" min="0" placeholder="Enter your number" required>
            </div>
            <div class="inputBox">
                <span>Your Email :</span>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="inputBox">
                <span>Payment Method:</span>
                <select name="method" required>
                    <option value="COD">Cash on delivery</option>
                    
                </select>
            </div>
            <div class="inputBox">
                <span>City :</span>
                <input type="text" name="city" placeholder="e.g. Lalitpur" required>
            </div>
            <div class="inputBox">
                <span>State :</span>
                <input type="text" name="state" placeholder="e.g. Bagmati" required>
            </div>
            <div class="inputBox">
                <span>Country :</span>
                <input type="text" name="country" placeholder="e.g. Nepal" required>
            </div>
            <div class="inputBox">
                <span>Pin Code :</span>
                <input type="number" min="0" name="pin_code" placeholder="e.g. 1234" required>
            </div>
            <div class="inputBox">
                <span>Shoe Size:</span>
                <select name="size" required>
                    <option value="" disabled selected>Select size</option>
                    <option value="Small">Small</option>
                    <option value="Medium">Medium</option>
                    <option value="Large">Large</option>
                    <option value="Extra Large">Extra Large</option>
                </select>
            </div>

        </div>

        <input type="submit" name="order" value="Order Now" class="btn">
    </form>
</section>

<footer>
    <p>© 2025 My Shoe Store. All Rights Reserved.</p>
</footer>

</body>
</html>
