<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:login.php');
    exit;
}

// ========== Handle Wishlist ==========
if (isset($_POST['add_to_wishlist'])) {
    $product_id = $_POST['product_id'];
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = $_POST['product_price'];
    $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);

    $check_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name='$product_name' AND user_id='$user_id'");
    $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name='$product_name' AND user_id='$user_id'");

    if (mysqli_num_rows($check_wishlist) > 0) {
        $message[] = 'Already added to wishlist';
    } elseif (mysqli_num_rows($check_cart) > 0) {
        $message[] = 'Already added to cart';
    } else {
        mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) 
                             VALUES('$user_id','$product_id','$product_name','$product_price','$product_image')");
        $message[] = 'Product added to wishlist';
    }
}

// ========== Handle Cart ==========
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = $_POST['product_price'];
    $product_quantity = $_POST['product_quantity'];
    $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);

    $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name='$product_name' AND user_id='$user_id'");

    if (mysqli_num_rows($check_cart) > 0) {
        $message[] = 'Already added to cart';
    } else {
        mysqli_query($conn, "DELETE FROM `wishlist` WHERE name='$product_name' AND user_id='$user_id'");
        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) 
                             VALUES('$user_id','$product_id','$product_name','$product_price','$product_quantity','$product_image')");
        $message[] = 'Product added to cart';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <title>Search Products - WALKORA</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
   <link rel="stylesheet" href="css/style.css" />
   <style>
      /* ===== Reset & Base Styles ===== */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
      }

      body {
        background-color: #FFE5B4; /* Light warm orange */
        color: #5A3E1B; /* Dark brown text */
        min-height: 100vh;
        line-height: 1.6;
        background-size: cover;
        background-attachment: fixed;
      }

      /* ===== Heading Section ===== */
      .heading {
        text-align: center;
        padding: 50px 20px 40px;
        background: rgba(255, 183, 77, 0.85); /* golden translucent */
        backdrop-filter: blur(10px);
        color: #4A2E0D;
        margin-bottom: 30px;
        border-bottom: 2px solid rgba(255, 140, 0, 0.4);
        box-shadow: 0 4px 15px rgba(255, 140, 0, 0.4);
      }

      .heading h3 {
        font-size: 2.5rem;
        margin-bottom: 8px;
        text-shadow: 0 2px 6px rgba(255, 140, 0, 0.6);
        letter-spacing: 1.1px;
      }

      .heading p {
        font-size: 1rem;
        color: #6D4A00;
        font-weight: 500;
      }

      .heading p a {
        color: #D17A00;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
      }

      .heading p a:hover {
        color: #5A3E1B;
        text-decoration: underline;
      }

      /* ===== Messages ===== */
      .message {
        max-width: 600px;
        margin: 15px auto;
        background-color: rgba(255, 183, 77, 0.25);
        color: #5A3E1B;
        padding: 15px 25px;
        border-radius: 10px;
        font-weight: 600;
        text-align: center;
        box-shadow: 0 0 12px rgba(255, 183, 77, 0.7);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 183, 77, 0.3);
        user-select: none;
      }

      /* ===== Search Form ===== */
      .search-form {
        display: flex;
        justify-content: center;
        margin: 40px 0 50px;
        max-width: 100%;
        padding: 0 15px;
      }

      .search-form .box {
        width: 320px;
        padding: 14px 18px;
        border: none;
        border-radius: 10px 0 0 10px;
        font-size: 1rem;
        outline: none;
        background-color: rgba(255, 183, 77, 0.3);
        color: #5A3E1B;
        backdrop-filter: blur(6px);
        transition: background-color 0.3s ease;
      }

      .search-form .box::placeholder {
        color: #8C4D00;
        font-style: italic;
      }

      .search-form .box:focus {
        background-color: rgba(255, 183, 77, 0.5);
      }

      .search-form .btn {
        padding: 14px 25px;
        background-color: #FFAB40;
        color: #4A2E0D;
        border: none;
        border-radius: 0 10px 10px 0;
        cursor: pointer;
        font-weight: 700;
        font-size: 1rem;
        transition: background-color 0.3s ease, color 0.3s ease;
        backdrop-filter: blur(6px);
        box-shadow: 0 3px 6px rgba(255, 171, 64, 0.7);
      }

      .search-form .btn:hover {
        background-color: #e68a00;
        color: #fff;
      }

      /* ===== Search Results Section ===== */
      .products.search-results {
        padding: 40px 25px 60px;
        background-color: rgba(255, 183, 77, 0.5);
        border-radius: 20px;
        margin: 0 auto 50px;
        max-width: 1200px;
        box-shadow: 0 8px 30px rgba(255, 140, 0, 0.5);
        backdrop-filter: blur(15px);
      }

      .products.search-results .title {
        text-align: center;
        font-size: 2.25rem;
        color: #d17a00;
        font-weight: 700;
        margin-bottom: 40px;
        position: relative;
        text-shadow: 0 0 8px rgba(209, 122, 0, 0.7);
      }

      .products.search-results .title::after {
        content: "";
        width: 90px;
        height: 4px;
        background: #d17a00;
        display: block;
        margin: 15px auto 0;
        border-radius: 6px;
        box-shadow: 0 0 12px #d17a00;
      }

      /* ===== Product Grid ===== */
      .products.search-results .box-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 28px;
      }

      /* ===== Individual Product Boxes ===== */
      .products.search-results .box {
        background-color: rgba(255, 183, 77, 0.35);
        border: 1.5px solid rgba(255, 140, 0, 0.6);
        padding: 20px 15px 25px;
        text-align: center;
        border-radius: 16px;
        transition: transform 0.35s ease, box-shadow 0.35s ease, background-color 0.35s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        backdrop-filter: blur(15px);
        color: #5A3E1B;
        box-shadow: 0 4px 12px rgba(255, 140, 0, 0.45);
      }

      .products.search-results .box:hover {
        transform: translateY(-10px);
        background-color: rgba(255, 183, 77, 0.65);
        box-shadow: 0 18px 38px rgba(255, 140, 0, 0.8);
      }

      /* ===== Product Image ===== */
      .products.search-results .box img {
        width: 70%;
        height: 160px;
        object-fit: contain;
        margin-bottom: 15px;
        transition: transform 0.3s ease;
        border-radius: 8px;
        filter: drop-shadow(0 4px 8px rgba(255,140,0,0.6));
      }

      .products.search-results .box:hover img {
        transform: scale(1.1);
      }

      /* ===== Product Name ===== */
      .products.search-results .box .name {
        font-weight: 700;
        font-size: 1.25rem;
        color: #5A3E1B;
        margin-bottom: 8px;
        min-height: 48px;
      }

      /* ===== Product Price ===== */
      .products.search-results .box .price {
        font-size: 1.2rem;
        color: #d17a00;
        font-weight: 600;
        margin: 10px 0 15px;
      }

      /* ===== Quantity Input ===== */
      .products.search-results .box .qty {
        width: 80px;
        padding: 8px;
        margin-bottom: 20px;
        border: 1.5px solid rgba(209, 122, 0, 0.6);
        text-align: center;
        border-radius: 8px;
        background: rgba(255, 210, 140, 0.4);
        color: #5A3E1B;
        font-weight: 600;
        font-size: 1rem;
        outline: none;
        transition: border-color 0.3s ease;
      }

      .products.search-results .box .qty:focus {
        border-color: #d17a00;
        background: rgba(255, 210, 140, 0.6);
      }

      /* ===== Buttons (Add to Wishlist & Cart) ===== */
      .products.search-results .option-btn,
      .products.search-results .btn {
        background-color: rgba(209, 122, 0, 0.4);
        color: #fff1d0;
        padding: 12px 18px;
        border-radius: 12px;
        cursor: pointer;
        transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        border: none;
        font-weight: 700;
        font-size: 1rem;
        margin: 0 6px 0 6px;
        min-width: 130px;
        user-select: none;
        box-shadow: 0 2px 8px rgba(209, 122, 0, 0.7);
      }

      .products.search-results .option-btn:hover,
      .products.search-results .btn:hover {
        background-color: #d17a00;
        color: #fff1d0;
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(209, 122, 0, 0.9);
      }

      /* ===== Empty message styling ===== */
      .empty {
        text-align: center;
        color: #5A3E1B;
        font-size: 1.2rem;
        font-weight: 600;
        padding: 50px 0;
        user-select: none;
      }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<?php if (!empty($message)) foreach ($message as $msg) echo '<div class="message">'.htmlspecialchars($msg).'</div>'; ?>

<section class="heading">
    <h3>Search Products</h3>
   
</section>

<section class="search-form">
    <form action="" method="POST" autocomplete="off">
        <input type="text" class="box" placeholder="Search products..." name="search_box" required />
        <input type="submit" class="btn" value="Search" name="search_btn" />
    </form>
</section>

<section class="products search-results">
   <h3 class="title">Search Results</h3>
   <div class="box-container">
<?php
if (isset($_POST['search_btn'])) {
    $search_box = mysqli_real_escape_string($conn, $_POST['search_box']);
    $products = mysqli_query($conn, "SELECT * FROM products WHERE name LIKE '%$search_box%'");

    if (mysqli_num_rows($products) > 0) {
        while ($product = mysqli_fetch_assoc($products)) {
?>
<form action="" method="POST" class="box">
    <a href="view_page.php?pid=<?= $product['id']; ?>" class="fas fa-eye" title="View Details" style="color:#d17a00; font-size:1.3rem; position:absolute; top:15px; right:15px;"></a>
    <img src="uploaded_img/<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" />
    <div class="name"><?= htmlspecialchars($product['name']); ?></div>
    <div class="price">Rs.<?= $product['price']; ?>/-</div>
    <input type="number" name="product_quantity" value="1" min="1" class="qty" />
    <input type="hidden" name="product_id" value="<?= $product['id']; ?>" />
    <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']); ?>" />
    <input type="hidden" name="product_price" value="<?= $product['price']; ?>" />
    <input type="hidden" name="product_image" value="<?= htmlspecialchars($product['image']); ?>" />
    <input type="submit" value="Add to wishlist" name="add_to_wishlist" class="option-btn" />
    <input type="submit" value="Add to cart" name="add_to_cart" class="btn" />
</form>
<?php
        }
    } else {
        echo '<p class="empty">No results found!</p>';
    }
} else {
    echo '<p class="empty">Search something!</p>';
}
?>
   </div>
</section>

<?php @include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
