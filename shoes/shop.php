<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:login.php');
    exit();
}

$message = [];

if (isset($_POST['add_to_wishlist'])) {
    $product_id = $_POST['product_id'] ?? '';
    if ($product_id !== '') {
        $product_query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$product_id' LIMIT 1") or die('query failed');
        if (mysqli_num_rows($product_query) > 0) {
            $product = mysqli_fetch_assoc($product_query);
            $product_name = mysqli_real_escape_string($conn, $product['name']);
            $product_price = $product['price'];
            $product_image = mysqli_real_escape_string($conn, $product['image']);

            $check_wishlist = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id = '$user_id' AND name = '$product_name'") or die('query failed');
            $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND name = '$product_name'") or die('query failed');

            if (mysqli_num_rows($check_wishlist) > 0) {
                $message[] = 'Product already in wishlist.';
            } elseif (mysqli_num_rows($check_cart) > 0) {
                $message[] = 'Product already in cart.';
            } else {
                mysqli_query($conn, "INSERT INTO wishlist(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
                $message[] = 'Product added to wishlist!';
            }
        } else {
            $message[] = 'Product not found!';
        }
    }
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'] ?? '';
    $product_quantity = intval($_POST['product_quantity'] ?? 1);
    if ($product_quantity < 1) $product_quantity = 1;

    if ($product_id !== '') {
        $product_query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$product_id' LIMIT 1") or die('query failed');
        if (mysqli_num_rows($product_query) > 0) {
            $product = mysqli_fetch_assoc($product_query);
            $product_name = mysqli_real_escape_string($conn, $product['name']);
            $product_price = $product['price'];
            $product_image = mysqli_real_escape_string($conn, $product['image']);

            $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND name = '$product_name'") or die('query failed');

            if (mysqli_num_rows($check_cart) > 0) {
                $message[] = 'Product already in cart.';
            } else {
                // Remove from wishlist if exists
                mysqli_query($conn, "DELETE FROM wishlist WHERE user_id = '$user_id' AND name = '$product_name'") or die('query failed');

                mysqli_query($conn, "INSERT INTO cart(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
                $message[] = 'Product added to cart!';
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
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Shop - WALKORA</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

   <style>
      :root {
         --light-orange: #fce6d8;
         --dark-orange: #e67e22;
         --text-color: #333;
         --btn-bg: #e67e22;
         --btn-bg-hover: #cf6f1b;
         --border-color: #ddd;
      }
      body {
         font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
         background: #fffdf8;
         color: var(--text-color);
         margin: 0;
         padding: 20px;
      }
      h1.title {
         max-width: 900px;
         margin: 0 auto 15px;
         font-weight: 700;
         font-size: 2rem;
         color: var(--dark-orange);
         text-align: center;
      }
      .home-btn {
         display: block;
         max-width: 900px;
         margin: 0 auto 30px;
         padding: 10px 20px;
         background: var(--btn-bg);
         color: white;
         border-radius: 6px;
         font-weight: 600;
         text-align: center;
         text-decoration: none;
         transition: background 0.3s ease;
         cursor: pointer;
      }
      .home-btn:hover {
         background: var(--btn-bg-hover);
      }
      table {
         max-width: 900px;
         margin: 0 auto 40px;
         width: 100%;
         border-collapse: collapse;
         background: white;
         box-shadow: 0 2px 10px rgba(0,0,0,0.1);
         border-radius: 8px;
         overflow: hidden;
      }
      table thead {
         background: var(--light-orange);
      }
      table th, table td {
         padding: 12px 15px;
         text-align: center;
         border-bottom: 1px solid var(--border-color);
         vertical-align: middle;
      }
      table th {
         font-weight: 700;
         color: var(--dark-orange);
         text-transform: uppercase;
         font-size: 14px;
      }
      table td img {
         width: 70px;
         height: 70px;
         object-fit: cover;
         border-radius: 8px;
      }
      .desc-cell {
         max-width: 250px;
         white-space: nowrap;
         overflow: hidden;
         text-overflow: ellipsis;
         color: #666;
      }
      .qty-input {
         width: 60px;
         padding: 6px;
         border: 1px solid var(--border-color);
         border-radius: 5px;
         text-align: center;
      }
      .btn, .option-btn {
         padding: 8px 15px;
         border: none;
         border-radius: 5px;
         font-weight: 600;
         cursor: pointer;
         transition: background 0.3s ease;
         font-size: 0.9rem;
      }
      .btn {
         background: var(--btn-bg);
         color: white;
         margin-left: 5px;
      }
      .btn:hover {
         background: var(--btn-bg-hover);
      }
      .option-btn {
         background: transparent;
         border: 2px solid var(--btn-bg);
         color: var(--btn-bg);
      }
      .option-btn:hover {
         background: var(--btn-bg);
         color: white;
      }
      .action-cell {
         white-space: nowrap;
      }
      /* Popup alert style */
      #alert-box {
         position: fixed;
         top: 20px;
         left: 50%;
         transform: translateX(-50%);
         background-color: var(--dark-orange);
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
<?php @include 'header.php'; ?>

<h1 class="title">All Products</h1>

<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Name & Description</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $select_products = mysqli_query($conn, "SELECT * FROM products") or die('query failed');
        if (mysqli_num_rows($select_products) > 0) {
            while ($product = mysqli_fetch_assoc($select_products)) {
        ?>
        <tr>
            <form method="POST">
                <td><img src="uploaded_img/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"></td>
                <td class="desc-cell">
                    <strong><?php echo htmlspecialchars($product['name']); ?></strong><br />
                    <?php echo htmlspecialchars($product['details']); ?>
                </td>
                <td>Rs. <?php echo number_format($product['price'], 2); ?>/-</td>
                <td>
                    <input type="number" name="product_quantity" class="qty-input" value="1" min="1" />
                </td>
                <td class="action-cell">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>" />
                    <input type="submit" value="Add to Wishlist" name="add_to_wishlist" class="option-btn" />
                    <input type="submit" value="Add to Cart" name="add_to_cart" class="btn" />
                </td>
            </form>
        </tr>
        <?php
            }
        } else {
            echo '<tr><td colspan="5" style="padding:20px; text-align:center; color:#999;">No products available</td></tr>';
        }
        ?>
    </tbody>
</table>

<!-- Popup alert container -->
<div id="alert-box"></div>
<?php @include 'footer.php'; ?>
<script>
    // Show popup message if message array has any messages
    <?php if (!empty($message)): ?>
        const alertBox = document.getElementById('alert-box');
        alertBox.textContent = <?php echo json_encode(implode(' ', $message)); ?>;
        alertBox.style.display = 'block';
        setTimeout(() => {
            alertBox.style.display = 'none';
        }, 3000);
    <?php endif; ?>
</script>

</body>
</html>
