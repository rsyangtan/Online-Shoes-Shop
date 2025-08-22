<?php
if (isset($message)) {
    foreach ($message as $msg) {
        echo '
        <div class="message">
            <span>' . $msg . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>';
    }
}
?>

<style>
/* === BASIC STYLES === */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #fff8f1;
}

.message {
    background-color: #ffe0b2;
    color: #333;
    padding: 12px 20px;
    margin: 10px;
    border-left: 5px solid #fb8c00;
    border-radius: 4px;
    position: relative;
}

.message i {
    position: absolute;
    right: 15px;
    top: 12px;
    cursor: pointer;
}

/* === HEADER STYLES === */
.header {
    background: linear-gradient(to right, #ffecb3, #ffe0b2);
    padding: 20px 40px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

/* === LOGO === */
.logo {
    font-family: 'Fontdiner Swanky', cursive;
    font-size: 30px;
    color: brown;
    text-decoration: none;
}

/* === NAVIGATION === */
.navbar ul {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.navbar ul li a {
    text-decoration: none;
    color: #333;
    font-weight: 600;
    transition: color 0.2s ease;
}

.navbar ul li a:hover {
    color: #ff6f00;
}

/* === ICONS === */
.icons {
    display: flex;
    align-items: center;
    gap: 15px;
    font-size: 18px;
}

.icons a {
    color: #333;
    text-decoration: none;
    position: relative;
}

.icons a span {
    position: absolute;
    top: -8px;
    right: -12px;
    background: #ff6f00;
    color: white;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 50%;
}

/* === ACCOUNT BOX === */
.account-box {
    display: none;
    position: absolute;
    top: 90px;
    right: 40px;
    background: #fff3e0;
    border: 1px solid #fbc02d;
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.account-box.active {
    display: block;
}

.account-box p {
    margin: 5px 0;
    font-size: 15px;
    color: #333;
}

.account-box .delete-btn {
    display: inline-block;
    margin-top: 10px;
    background: #e53935;
    color: white;
    padding: 6px 12px;
    text-decoration: none;
    border-radius: 4px;
}

/* === TOGGLER (optional for mobile) === */
#menu-btn, #user-btn {
    cursor: pointer;
}

/* Optional responsive nav toggle */
.navbar ul.active {
    display: block;
    background: #ffe0b2;
    padding: 10px;
    position: absolute;
    top: 70px;
    right: 40px;
    border-radius: 8px;
}
</style>

<header class="header">
    <div class="flex">
        <a href="home.php" class="logo">Walkora</a>

        <nav class="navbar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="orders.php">Orders</a></li>
            </ul>
        </nav>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <a href="search_page.php" class="fas fa-search"></a>
            <div id="user-btn" class="fas fa-user"></div>

            <?php
            $select_wishlist_count = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id = '$user_id'") or die('query failed');
            $wishlist_num_rows = mysqli_num_rows($select_wishlist_count);
            ?>
            <a href="wishlist.php"><i class="fas fa-heart"></i><span>(<?= $wishlist_num_rows ?>)</span></a>

            <?php
            $select_cart_count = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'") or die('query failed');
            $cart_num_rows = mysqli_num_rows($select_cart_count);
            ?>
            <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?= $cart_num_rows ?>)</span></a>
        </div>

        <div class="account-box">
            <p>Username: <span><?= $_SESSION['user_name']; ?></span></p>
            <p>Email: <span><?= $_SESSION['user_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">Logout</a>
        </div>
    </div>
</header>

<script>
document.querySelector('#user-btn').onclick = () => {
    document.querySelector('.account-box').classList.toggle('active');
};

document.querySelector('#menu-btn').onclick = () => {
    document.querySelector('.navbar ul').classList.toggle('active');
};
</script>
