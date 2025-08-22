<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
   header('location:login.php');
   exit();
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $product_price = $_POST['product_price'] ?? 0;
    $product_image = $_POST['product_image'] ?? '';
    $product_quantity = 1;

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '".mysqli_real_escape_string($conn,$product_name)."' AND user_id = '$user_id'") or die('query failed');

    if (mysqli_num_rows($check_cart_numbers) > 0) {
        $message[] = 'Already added to cart';
    } else {
        $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '".mysqli_real_escape_string($conn,$product_name)."' AND user_id = '$user_id'") or die('query failed');

        if (mysqli_num_rows($check_wishlist_numbers) > 0) {
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '".mysqli_real_escape_string($conn,$product_name)."' AND user_id = '$user_id'") or die('query failed');
        }

        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) 
        VALUES('$user_id', '$product_id', '".mysqli_real_escape_string($conn,$product_name)."', '$product_price', '$product_quantity', '".mysqli_real_escape_string($conn,$product_image)."')") or die('query failed');

        $message[] = 'Product added to cart';
    }
}

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE id = '$delete_id'") or die('query failed');
    header('location:wishlist.php');
    exit();
}

if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
    header('location:wishlist.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Wishlist - WALKORA</title>

   <!-- Font Awesome & Google Fonts -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet" />

   <style>
       * {
           margin: 0; padding: 0; box-sizing: border-box;
           font-family: 'Poppins', sans-serif;
       }
       body {
           background: #f7f3ef;
           color: #4b2e2e;
       }
       a {
           text-decoration: none;
           color: #b3754a;
           transition: color 0.3s ease;
       }
       a:hover {
           text-decoration: underline;
           color: #8d5a38;
       }
       header, footer {
           background: #b3754a;
           color: #fff;
           text-align: center;
           padding: 20px;
           font-weight: 700;
           font-size: 1.5rem;
       }
       .heading {
           text-align: center;
           padding: 40px 20px;
           background: #e8d4c4;
           font-weight: 600;
           font-size: 1.4rem;
       }
       .heading p {
           font-size: 1rem;
           margin-top: 8px;
       }
       .wishlist {
           max-width: 1200px;
           margin: 40px auto;
           padding: 20px;
       }
       .wishlist h1.title {
           text-align: center;
           margin-bottom: 30px;
           color: #4b2e2e;
           font-weight: 700;
           font-size: 2rem;
       }
       .box-container {
           display: grid;
           grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
           gap: 20px;
       }
       .box {
           background: #fff;
           border-radius: 15px;
           padding: 20px;
           text-align: center;
           box-shadow: 0 4px 15px rgba(0,0,0,0.1);
           position: relative;
           transition: transform 0.3s ease;
       }
       .box:hover {
           transform: translateY(-5px);
       }
       .box .fas.fa-times {
           position: absolute;
           top: 15px;
           right: 15px;
           color: #c44;
           font-size: 18px;
           cursor: pointer;
       }
       .box .fas.fa-eye {
           position: absolute;
           top: 15px;
           left: 15px;
           color: #b3754a;
           font-size: 18px;
       }
       .box img.image {
           max-width: 150px;
           margin: 15px 0;
           border-radius: 12px;
           object-fit: cover;
       }
       .box .name {
           font-size: 20px;
           font-weight: 600;
           margin: 10px 0;
           color: #4b2e2e;
       }
       .box .price {
           color: #b3754a;
           font-size: 18px;
           margin-bottom: 15px;
           font-weight: 700;
       }
       .btn {
           display: inline-block;
           background: #b3754a;
           color: #fff;
           padding: 10px 20px;
           border: none;
           border-radius: 25px;
           cursor: pointer;
           font-size: 16px;
           font-weight: 600;
           transition: background 0.3s ease, transform 0.3s ease;
       }
       .btn:hover {
           background: #8d5a38;
           transform: scale(1.05);
       }
       .wishlist-total {
           text-align: center;
           margin-top: 40px;
           background: #fff;
           padding: 20px;
           border-radius: 15px;
           box-shadow: 0 4px 15px rgba(0,0,0,0.1);
           font-weight: 700;
           font-size: 1.3rem;
       }
       .wishlist-total p {
           margin-bottom: 20px;
           color: #4b2e2e;
       }
       .option-btn, .delete-btn {
           display: inline-block;
           margin: 10px 15px 0 15px;
           padding: 10px 25px;
           border-radius: 25px;
           font-size: 16px;
           font-weight: 600;
           cursor: pointer;
           transition: background 0.3s ease;
           border: none;
       }
       .option-btn {
           background: #b3754a;
           color: #fff;
       }
       .option-btn:hover {
           background: #8d5a38;
       }
       .delete-btn {
           background: #c44;
           color: #fff;
       }
       .delete-btn:hover {
           background: #a22;
       }
       .delete-btn.disabled {
           pointer-events: none;
           opacity: 0.5;
       }
       .empty {
           text-align: center;
           font-size: 20px;
           color: #888;
           font-weight: 600;
       }
   </style>
</head>
<body>

<header>
    WALKORA
</header>

<section class="heading">
    <h3>Your Wishlist</h3>
    <p><a href="home.php">Home</a> / Wishlist</p>
</section>

<section class="wishlist">

    <h1 class="title">Products Added</h1>

    <div class="box-container">
    <?php
        $grand_total = 0;
        $select_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
        if (mysqli_num_rows($select_wishlist) > 0) {
            while ($fetch_wishlist = mysqli_fetch_assoc($select_wishlist)) {
    ?>
    <form action="" method="POST" class="box">
        <a href="wishlist.php?delete=<?php echo (int)$fetch_wishlist['id']; ?>" class="fas fa-times" onclick="return confirm('Delete this from wishlist?');"></a>
        <a href="view_page.php?pid=<?php echo (int)$fetch_wishlist['pid']; ?>" class="fas fa-eye"></a>
        <img src="uploaded_img/<?php echo htmlspecialchars($fetch_wishlist['image']); ?>" alt="<?php echo htmlspecialchars($fetch_wishlist['name']); ?>" class="image">
        <div class="name"><?php echo htmlspecialchars($fetch_wishlist['name']); ?></div>
        <div class="price">Rs.<?php echo number_format($fetch_wishlist['price'], 2); ?>/-</div>
        <input type="hidden" name="product_id" value="<?php echo (int)$fetch_wishlist['pid']; ?>">
        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($fetch_wishlist['name']); ?>">
        <input type="hidden" name="product_price" value="<?php echo (float)$fetch_wishlist['price']; ?>">
        <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($fetch_wishlist['image']); ?>">
        <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
    </form>
    <?php
        $grand_total += $fetch_wishlist['price'];
            }
        } else {
            echo '<p class="empty">Your wishlist is empty</p>';
        }
    ?>
    </div>

    <?php if ($grand_total > 0) : ?>
    <div class="wishlist-total">
        <p>Grand Total : <span>Rs.<?php echo number_format($grand_total, 2); ?>/-</span></p>
        <a href="shop.php" class="option-btn">Continue Shopping</a>
        <a href="wishlist.php?delete_all" class="delete-btn" onclick="return confirm('Delete all from wishlist?');">Delete All</a>
    </div>
    <?php endif; ?>

</section>

<footer>
    <p>© 2025 WALKORA. All Rights Reserved.</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>
