<?php
@include 'config.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = []; // Always keep this as an array

// Function to fetch single product by ID
function getProduct($conn, $product_id) {
    $stmt = $conn->prepare("SELECT * FROM `products` WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ------------------------- Add to Wishlist -------------------------
if (isset($_POST['add_to_wishlist'])) {
    $product_id = intval($_POST['product_id'] ?? 0);

    if ($product_id > 0) {
        $product = getProduct($conn, $product_id);

        if ($product) {
            // Check if already in wishlist
            $stmt = $conn->prepare("SELECT 1 FROM `wishlist` WHERE pid = ? AND user_id = ?");
            $stmt->bind_param("ii", $product_id, $user_id);
            $stmt->execute();
            $wishlist_exists = $stmt->get_result()->num_rows > 0;

            // Check if already in cart
            $stmt = $conn->prepare("SELECT 1 FROM `cart` WHERE pid = ? AND user_id = ?");
            $stmt->bind_param("ii", $product_id, $user_id);
            $stmt->execute();
            $cart_exists = $stmt->get_result()->num_rows > 0;

            if ($wishlist_exists) {
                $message[] = 'Already added to wishlist';
            } elseif ($cart_exists) {
                $message[] = 'Already added to cart';
            } else {
                $stmt = $conn->prepare("INSERT INTO `wishlist` (user_id, pid, name, price, image) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iisis", $user_id, $product_id, $product['name'], $product['price'], $product['image']);
                $stmt->execute();
                $message[] = 'Product added to wishlist';
            }
        } else {
            $message[] = 'Product not found';
        }
    }
}

// ------------------------- Add to Cart -------------------------
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id'] ?? 0);
    $product_quantity = max(1, intval($_POST['product_quantity'] ?? 1));

    if ($product_id > 0) {
        $product = getProduct($conn, $product_id);

        if ($product) {
            // Check if already in cart
            $stmt = $conn->prepare("SELECT 1 FROM `cart` WHERE pid = ? AND user_id = ?");
            $stmt->bind_param("ii", $product_id, $user_id);
            $stmt->execute();
            $cart_exists = $stmt->get_result()->num_rows > 0;

            if ($cart_exists) {
                $message[] = 'Already added to cart';
            } else {
                // Remove from wishlist if exists
                $stmt = $conn->prepare("DELETE FROM `wishlist` WHERE pid = ? AND user_id = ?");
                $stmt->bind_param("ii", $product_id, $user_id);
                $stmt->execute();

                // Insert into cart
                $stmt = $conn->prepare("INSERT INTO `cart` (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iisdis", $user_id, $product_id, $product['name'], $product['price'], $product_quantity, $product['image']);
                $stmt->execute();
                $message[] = 'Product added to cart';
            }
        } else {
            $message[] = 'Product not found';
        }
    }
}

// ------------------------- Fetch Product for Quick View -------------------------
$product_data = null;
if (isset($_GET['pid'])) {
    $pid = intval($_GET['pid']);
    $product_data = getProduct($conn, $pid);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Quick View</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">
   <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg, #5c4033, #8b5e3c);
    color: white
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* === Header === */
header {
    width: 100%;
    background: white;
    color: white;
    padding: 15px 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

header h1 {
    font-size: 1.8rem;
    font-weight: bold;
    letter-spacing: 2px;
}

header nav a {
    color: #D2B48C;
    margin-left: 20px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

header nav a:hover {
    color: #fff;
}

h1.title {
    display: block;
    width: 100%;
    background: linear-gradient(90deg, #5c4033, #D2B48C, #5c4033);
    color: #fff;
    text-align: center;
    font-size: 2.5rem;
    padding: 20px 0;
    margin-bottom: 30px;
    text-transform: uppercase;
    letter-spacing: 3px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}



.messages {
    width: 60%;
    margin: 10px auto 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.messages p {
    background: rgba(0, 0, 0, 0.6);
    padding: 12px 16px;
    border-radius: 8px;
    text-align: center;
    font-weight: 500;
    color: #f3e5ab;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    animation: fadeIn 0.5s ease;
}


.product-detail-box {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(12px);
    padding: 40px;
    border-radius: 15px;
    max-width: 450px;
    width: 90%;
    text-align: center;
    color: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    margin-bottom: 30px;
    animation: fadeIn 0.6s ease-in-out;
}

.product-detail-box .image {
    width: 50%;
    max-height: 600px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

.product-detail-box .name {
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 8px;
    color: #FFD700;
}

.product-detail-box .description {
    font-size: 0.95rem;
    color: #f3e5ab;
    margin-bottom: 12px;
}

.product-detail-box .price {
    font-size: 1.3rem;
    color: #ffcf91;
    margin-bottom: 20px;
}


.qty {
    width: 60px;
    padding: 8px;
    margin: 10px 0 20px;
    text-align: center;
    border-radius: 6px;
    border: 2px solid #f3e5ab;
    background: rgba(0,0,0,0.2);
    color: #fff;
    font-weight: bold;
}

.option-btn, .btn {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 12px;
    font-size: 1rem;
    font-weight: bold;
    text-transform: uppercase;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.option-btn {
    background: #D2B48C;
    color: #5c4033;
}

.option-btn:hover {
    background: #c19a6b;
    transform: translateY(-2px);
}

.btn {
    background: #b23c17;
    color: #fff;
}

.btn:hover {
    background: #8b2c10;
    transform: translateY(-2px);
}

.more-btn {
    text-align: center;
    margin: 20px 0 50px;
}

.more-btn .option-btn {
    width: auto;
    padding: 10px 25px;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

   </style>

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="quick-view">
    <h1 class="title">Product Details</h1>

    <!-- Display Messages -->
    <?php if (!empty($message) && is_array($message)): ?>
    <div class="messages">
        <?php foreach ($message as $msg): ?>
            <p><?php echo htmlspecialchars($msg); ?></p>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Product Details -->
    <?php if ($product_data): ?>
    <form action="" method="POST" class="product-detail-box">
         <img src="uploaded_img/<?php echo htmlspecialchars($product_data['image']); ?>" alt="" class="image">
         <div class="name"><?php echo htmlspecialchars($product_data['name']); ?></div>
         <div class="description"><?php echo htmlspecialchars($product_data['details']); ?></div>
         <div class="price">Rs. <?php echo htmlspecialchars($product_data['price']); ?>/-</div>

         <input type="number" name="product_quantity" value="1" min="1" class="qty">
         <input type="hidden" name="product_id" value="<?php echo $product_data['id']; ?>">

         <input type="submit" value="Add to Wishlist" name="add_to_wishlist" class="option-btn">
         <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
    </form>
    <?php else: ?>
        <p class="empty">No product details available!</p>
    <?php endif; ?>

    <div class="more-btn">
        <a href="home.php" class="option-btn">Go to Home Page</a>
    </div>
</section>

<?php @include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
