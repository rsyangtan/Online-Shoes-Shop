<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'] ?? null;

if (!$admin_id) {
   header('location:login.php');
   exit;
}

// Add Product
if(isset($_POST['add_product'])){
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $price = mysqli_real_escape_string($conn, $_POST['price']);
   $details = mysqli_real_escape_string($conn, $_POST['details']);
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;

   $select_product_name = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$name'") or die('query failed');

   if(mysqli_num_rows($select_product_name) > 0){
      $message[] = 'Product name already exists!';
   }else{
      $insert_product = mysqli_query($conn, "INSERT INTO `products`(name, details, price, image) VALUES('$name', '$details', '$price', '$image')") or die('query failed');
      if($insert_product){
         if($image_size > 2000000){
            $message[] = 'Image size is too large!';
         }else{
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'Product added successfully!';
         }
      }
   }
}

// Delete Product
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $select_delete_image = mysqli_query($conn, "SELECT image FROM `products` WHERE id = '$delete_id'") or die('query failed');
   $fetch_delete_image = mysqli_fetch_assoc($select_delete_image);
   unlink('uploaded_img/'.$fetch_delete_image['image']);
   mysqli_query($conn, "DELETE FROM `products` WHERE id = '$delete_id'") or die('query failed');
   mysqli_query($conn, "DELETE FROM `wishlist` WHERE pid = '$delete_id'") or die('query failed');
   mysqli_query($conn, "DELETE FROM `cart` WHERE pid = '$delete_id'") or die('query failed');
   header('location:admin_products.php');
   exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Products</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
   <!-- Custom Admin CSS -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
      body {
         background:#D2B48C;
         font-family: 'Segoe UI', sans-serif;
         margin: 0;
         padding: 0;
         color: #fff;
      }

      h3 {
         color: #f3e5ab;
         text-align: center;
         margin-bottom: 20px;
         text-transform: uppercase;
         letter-spacing: 2px;
      }

      .add-products form {
         max-width: 500px;
         margin: 30px auto;
         padding: 20px;
         background: #f3e5ab;
         border-radius: 12px;
         box-shadow: 0 6px 20px rgba(0,0,0,0.3);
      }

      .add-products form .box {
         width: 100%;
         padding: 12px;
         margin: 10px 0;
         border-radius: 8px;
         border: 1px solid #c59d5f;
      }

      .add-products .btn {
         background: #8b5e3c;
         color: #fff;
         padding: 12px 20px;
         border-radius: 8px;
         border: none;
         cursor: pointer;
         transition: 0.3s;
         width: 100%;
         margin-top: 10px;
      }

      .add-products .btn:hover {
         background: #b07d4f;
         transform: scale(1.03);
      }

      .show-products {
         padding: 40px 20px;
      }

      .show-products .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         gap: 20px;
         margin-top: 30px;
      }

      .show-products .box {
         background: #f3e5ab;
         padding: 20px;
         border-radius: 12px;
         text-align: center;
         box-shadow: 0 6px 20px rgba(0,0,0,0.3);
         color: #4b2e2e;
         position: relative;
         transition: 0.3s;
      }

      .show-products .box:hover {
         transform: translateY(-5px);
         box-shadow: 0 12px 25px rgba(0,0,0,0.4);
      }

      .show-products .image {
         max-width: 100%;
         border-radius: 8px;
         margin-bottom: 15px;
      }

      .show-products .price {
         position: absolute;
         top: 10px;
         left: 10px;
         background: #8b5e3c;
         color: #fff;
         padding: 5px 12px;
         border-radius: 8px;
         font-size: 0.9rem;
      }

      .show-products .option-btn, .show-products .delete-btn {
         display: inline-block;
         margin: 5px;
         padding: 8px 16px;
         border-radius: 6px;
         text-decoration: none;
         color: #fff;
         font-size: 0.85rem;
         transition: 0.3s;
      }

      .option-btn {
         background: #f39c12;
      }
      .option-btn:hover {
         background: #d68910;
      }

      .delete-btn {
         background: #b23c17;
      }
      .delete-btn:hover {
         background: #8b2c10;
      }

      .empty {
         text-align: center;
         margin-top: 30px;
         font-size: 1.2rem;
         color: #f3e5ab;
      }
   </style>
</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="add-products">
   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Add New Product</h3>
      <input type="text" class="box" required placeholder="Enter product name" name="name">
      <input type="number" min="0" class="box" required placeholder="Enter product price" name="price">
      <textarea name="details" class="box" required placeholder="Enter product details" cols="30" rows="5"></textarea>
      <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">
      <input type="submit" value="Add Product" name="add_product" class="btn">
   </form>
</section>

<section class="show-products">
   <h3 style="text-align:center;">Manage Products</h3>
   <div class="box-container">
      <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <div class="box">
         <div class="price">Rs.<?php echo $fetch_products['price']; ?>/-</div>
         <img class="image" src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <div class="details"><?php echo $fetch_products['details']; ?></div>
         <a href="admin_update_product.php?update=<?php echo $fetch_products['id']; ?>" class="option-btn">Update</a>
         <a href="admin_products.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?');">Delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">No products added yet!</p>';
      }
      ?>
   </div>
</section>

<script src="js/admin_script.js"></script>

</body>
</html>
