<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:login.php');
    exit();
}

$message = [];

// Handle deletion of one cart item
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id' AND user_id = '$user_id'") or die('query failed');
    $message[] = 'Product removed from cart!';
}

// Handle deletion of all cart items
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    $message[] = 'All products removed from cart!';
}

// Update quantity of a cart item
if (isset($_POST['update_quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $cart_quantity = max(1, intval($_POST['cart_quantity'])); // Minimum quantity 1
    mysqli_query($conn, "UPDATE `cart` SET quantity = '$cart_quantity' WHERE id = '$cart_id' AND user_id = '$user_id'") or die('query failed');
    $message[] = 'Cart quantity updated!';
}

// Handle add to cart or wishlist from recommendation forms
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_wishlist']) || isset($_POST['add_to_cart'])) {
        $product_id = intval($_POST['product_id']);
        $product_quantity = max(1, intval($_POST['product_quantity'] ?? 1));

        // Fetch product details
        $product_query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$product_id' LIMIT 1");
        if (mysqli_num_rows($product_query) > 0) {
            $product = mysqli_fetch_assoc($product_query);
            $product_name = mysqli_real_escape_string($conn, $product['name']);
            $product_price = $product['price'];
            $product_image = mysqli_real_escape_string($conn, $product['image']);

            if (isset($_POST['add_to_wishlist'])) {
                // Check if product in wishlist or cart
                $check_wishlist = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id = '$user_id' AND name = '$product_name'");
                $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND name = '$product_name'");

                if (mysqli_num_rows($check_wishlist) > 0) {
                    $message[] = 'Product already in wishlist.';
                } elseif (mysqli_num_rows($check_cart) > 0) {
                    $message[] = 'Product already in cart.';
                } else {
                    mysqli_query($conn, "INSERT INTO wishlist(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
                    $message[] = 'Product added to wishlist!';
                }
            } elseif (isset($_POST['add_to_cart'])) {
                // Check if product already in cart
                $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND name = '$product_name'");
                if (mysqli_num_rows($check_cart) > 0) {
                    $message[] = 'Product already in cart.';
                } else {
                    // Remove from wishlist if present
                    mysqli_query($conn, "DELETE FROM wishlist WHERE user_id = '$user_id' AND name = '$product_name'");
                    mysqli_query($conn, "INSERT INTO cart(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
                    $message[] = 'Product added to cart!';
                }
            }
        } else {
            $message[] = 'Product not found!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>Shopping Cart - WALKORA</title>

   <!-- Font Awesome & Google Fonts -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet" />

   <style>
       *{
           margin:0; padding:0; box-sizing:border-box;
           font-family:'Poppins',sans-serif;
       }
       body{
           background:#f7f3ef;
           color:#4b2e2e;
       }
       a{text-decoration:none;color:#b3754a;}
       a:hover{text-decoration:underline;}

       header, footer{
           background:#b3754a;
           color:#fff;
           text-align:center;
           padding:20px;
       }

       .heading{
           text-align:center;
           padding:40px 20px;
           background:#e8d4c4;
       }
       .heading h3{font-size:28px;margin-bottom:10px;}
       .heading p{font-size:18px;}

       .shopping-cart{
           max-width:1200px;
           margin:40px auto;
           padding:20px;
       }
       .shopping-cart h1.title{
           text-align:center;
           margin-bottom:30px;
           color:#4b2e2e;
       }

       .box-container{
           display:grid;
           grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
           gap:20px;
       }
       .box{
           background:#fff;
           border-radius:15px;
           padding:20px;
           text-align:center;
           box-shadow:0 4px 15px rgba(0,0,0,0.1);
           position:relative;
           transition:0.3s;
       }
       .box:hover{transform:translateY(-5px);}
       .box .fas.fa-times{
           position:absolute;
           top:15px; right:15px;
           color:#c44;
           font-size:18px;
       }
       .box .fas.fa-eye{
           position:absolute;
           top:15px; left:15px;
           color:#b3754a;
           font-size:18px;
       }
       .box img.image{
           max-width:150px;
           margin:15px 0;
       }
       .box .name{
           font-size:20px;
           font-weight:600;
           margin:10px 0;
       }
       .box .price{
           color:#b3754a;
           font-size:18px;
           margin-bottom:15px;
       }
       .qty{
           width:60px;
           padding:5px;
           border-radius:8px;
           border:1px solid #ccc;
           text-align:center;
           margin:5px 0 10px;
       }
       .btn, .option-btn, .delete-btn{
           display:inline-block;
           margin:5px;
           padding:10px 20px;
           border-radius:25px;
           font-size:16px;
           cursor:pointer;
           border:none;
           transition:0.3s;
       }
       .btn{
           background:#b3754a;
           color:#fff;
       }
       .btn:hover{background:#8d5a38; transform:scale(1.05);}
       .option-btn{
           background:#b3754a;
           color:#fff;
       }
       .option-btn:hover{background:#8d5a38;}
       .delete-btn{
           background:#c44;
           color:#fff;
       }
       .delete-btn:hover{background:#a22;}
       .disabled{
           pointer-events:none;
           opacity:0.5;
       }
       .sub-total{
           font-size:16px;
           margin-top:10px;
       }
       .empty{
           text-align:center;
           font-size:20px;
           color:#888;
       }

       .cart-total, .more-btn{
           text-align:center;
           margin-top:40px;
           background:#fff;
           padding:20px;
           border-radius:15px;
           box-shadow:0 4px 15px rgba(0,0,0,0.1);
       }
       .cart-total p{
           font-size:22px;
           margin-bottom:20px;
       }
       /* Popup alert style */
       #alert-box {
          position: fixed;
          top: 20px;
          left: 50%;
          transform: translateX(-50%);
          background-color: #b3754a;
          color: white;
          padding: 15px 30px;
          border-radius: 8px;
          box-shadow: 0 2px 10px rgba(0,0,0,0.2);
          font-weight: 600;
          z-index: 1000;
          display: none;
       }
   </style>
</head>
<body>

<header>
    <h1>WALKORA</h1>
</header>

<section class="heading">
    <h3>Shopping Cart</h3>
    <p><a href="home.php">Home</a> / Cart</p>
</section>

<section class="shopping-cart">

    <h1 class="title">Products Added</h1>

    <div class="box-container">

    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
    ?>
    <div class="box">
        <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="fas fa-times" onclick="return confirm('Delete this from cart?');"></a>
        <a href="view_page.php?pid=<?php echo $fetch_cart['pid']; ?>" class="fas fa-eye"></a>
        <img src="uploaded_img/<?php echo htmlspecialchars($fetch_cart['image']); ?>" alt="" class="image">
        <div class="name"><?php echo htmlspecialchars($fetch_cart['name']); ?></div>
        <div class="price">Rs.<?php echo $fetch_cart['price']; ?>/-</div>
        <form action="" method="post">
            <input type="hidden" value="<?php echo $fetch_cart['id']; ?>" name="cart_id">
            <input type="number" min="1" value="<?php echo $fetch_cart['quantity']; ?>" name="cart_quantity" class="qty" required>
            <input type="submit" value="Update" class="option-btn" name="update_quantity">
        </form>
        <div class="sub-total"> Sub-total : <span>Rs.<?php echo $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>/-</span> </div>
    </div>
    <?php
        $grand_total += $sub_total;
        }
    }else{
        echo '<p class="empty">Your cart is empty</p>';
    }
    ?>
    </div>

    <div class="more-btn">
        <a href="cart.php?delete_all" class="delete-btn <?php echo ($grand_total > 0) ? '' : 'disabled'; ?>" onclick="return confirm('Delete all from cart?');">Delete All</a>
    </div>

    <div class="cart-total">
        <p>Grand Total : <span>Rs.<?php echo $grand_total; ?>/-</span></p>
        <a href="shop.php" class="option-btn">Continue Shopping</a>
        <a href="checkout.php" class="btn <?php echo ($grand_total > 0) ? '' : 'disabled'; ?>">Proceed to Checkout</a>
    </div>

</section>

<section class="products">
   <h3 class="title" >Recommended for You</h3>
   <div class="box-container">
   <?php
      // User-based collaborative filtering recommendation (simplified)
      $user_products = [];
      $get_user_products = mysqli_query($conn, "
         SELECT pid FROM wishlist WHERE user_id='$user_id'
         UNION
         SELECT pid FROM cart WHERE user_id='$user_id'
      ");
      while ($row = mysqli_fetch_assoc($get_user_products)) {
         $user_products[] = $row['pid'];
      }

      if (!empty($user_products)) {
         $user_products_str = implode(",", $user_products);

         // Find similar users
         $get_similar_users = mysqli_query($conn, "
            SELECT DISTINCT user_id FROM wishlist WHERE pid IN ($user_products_str) AND user_id != '$user_id' UNION
            SELECT DISTINCT user_id FROM cart WHERE pid IN ($user_products_str) AND user_id != '$user_id'
         ");

         $similar_users = [];
         while ($row = mysqli_fetch_assoc($get_similar_users)) {
            $similar_users[] = $row['user_id'];
         }

         if (!empty($similar_users)) {
            $similar_users_str = implode(",", $similar_users);

        // Get recommended products from similar users, excluding those user already has
        $get_recommended = mysqli_query($conn, "SELECT DISTINCT pid FROM wishlist WHERE user_id IN ($similar_users_str) UNION
        SELECT DISTINCT pid FROM cart  WHERE user_id IN ($similar_users_str)
        ");
            $recommended_pids = [];
            while ($row = mysqli_fetch_assoc($get_recommended)) {
               if (!in_array($row['pid'], $user_products)) {
                  $recommended_pids[] = $row['pid'];
               }
            }
            if (!empty($recommended_pids)) {
               $recommended_str = implode(",", $recommended_pids);
               $get_products = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($recommended_str) LIMIT 6");

               while ($fetch_products = mysqli_fetch_assoc($get_products)) {
   ?>
   <form action="" method="POST" class="box">
      <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= htmlspecialchars($fetch_products['image']); ?>" alt="" class="image">
      <div class="name"><?= htmlspecialchars($fetch_products['name']); ?></div>
      <div class="price">Rs.<?= $fetch_products['price']; ?>/-</div>
      <div class="description"><?= htmlspecialchars($fetch_products['details']); ?></div>
      <input type="number" name="product_quantity" value="1" min="1" class="qty" required>
      <input type="hidden" name="product_id" value="<?= $fetch_products['id']; ?>">
      <input type="submit" value="Add to wishlist" name="add_to_wishlist" class="option-btn">
      <input type="submit" value="Add to cart" name="add_to_cart" class="btn">
   </form>
   <?php
               }
            } else {
               echo '<p class="empty">No recommended products found.</p>';
            }
         } else {
            echo '<p class="empty">No similar users found.</p>';
         }
      } else {
         // Fallback to popular products
         $get_popular = mysqli_query($conn, "
            SELECT p.*, COUNT(c.pid) as count 
            FROM products p 
            LEFT JOIN cart c ON p.id = c.pid 
            GROUP BY p.id 
            ORDER BY count DESC 
            LIMIT 6
         ");
         
         if(mysqli_num_rows($get_popular) > 0){
            while($fetch_products = mysqli_fetch_assoc($get_popular)){
   ?>
   <form action="" method="POST" class="box">
      <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= htmlspecialchars($fetch_products['image']); ?>" alt="" class="image">
      <div class="name"><?= htmlspecialchars($fetch_products['name']); ?></div>
      <div class="price">Rs.<?= $fetch_products['price']; ?>/-</div>
      <input type="number" name="product_quantity" value="1" min="1" class="qty" required>
      <input type="hidden" name="product_id" value="<?= $fetch_products['id']; ?>">
      <input type="submit" value="Add to wishlist" name="add_to_wishlist" class="option-btn">
      <input type="submit" value="Add to cart" name="add_to_cart" class="btn">
   </form>
   <?php
            }
         } else {
            echo '<p class="empty">No popular products found.</p>';
         }
      }
   ?>
   </div>
</section>

<footer>
    <p>© 2025 WALKORA. All Rights Reserved.</p>
</footer>

<!-- Popup alert container -->
<div id="alert-box"></div>

<script>
    (function(){
        const messages = <?php echo json_encode($message); ?>;
        if(messages.length > 0){
            const alertBox = document.getElementById('alert-box');
            alertBox.textContent = messages.join(' ');
            alertBox.style.display = 'block';
            setTimeout(() => {
                alertBox.style.display = 'none';
            }, 3000);
        }
    })();
</script>

<script src="js/script.js"></script>
</body>
</html>
