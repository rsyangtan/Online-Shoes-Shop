<?php
@include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = [];

if (isset($_POST['send'])) {
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $number = trim(mysqli_real_escape_string($conn, $_POST['number']));
    $msg = trim(mysqli_real_escape_string($conn, $_POST['message']));

    // Check for duplicate message
    $stmt = $conn->prepare("SELECT * FROM `message` WHERE name=? AND email=? AND number=? AND message=? AND user_id=?");
    $stmt->bind_param("ssssi", $name, $email, $number, $msg, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $message[] = 'Message sent already!';
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO `message`(user_id, name, email, number, message) VALUES(?,?,?,?,?)");
        $stmt_insert->bind_param("issss", $user_id, $name, $email, $number, $msg);
        $stmt_insert->execute();
        $message[] = 'Message sent successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Us</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
       .contact {
           display: flex;
           justify-content: center;
           align-items: center;
           margin: 40px 0;
       }

       .contact form {
           background: #fdf6e3; /* Light brown */
           padding: 25px;
           border-radius: 10px;
           box-shadow: 0 0 10px rgba(0,0,0,0.1);
           width: 400px;
       }

       .contact form h3 {
           margin-bottom: 20px;
           text-align: center;
           color: #8B5E3C;
       }

       .contact form .box, 
       .contact form textarea {
           width: 100%;
           padding: 10px;
           margin: 10px 0;
           border: 1px solid #d2b48c;
           border-radius: 5px;
           background: #fff9f3;
       }

       .contact form .btn {
           width: 100%;
           padding: 12px;
           background: #d2b48c;
           color: white;
           border: none;
           border-radius: 5px;
           cursor: pointer;
           font-weight: bold;
           transition: 0.3s;
       }

       .contact form .btn:hover {
           background: #b19070;
       }

       .message {
           text-align: center;
           color: green;
           margin-bottom: 10px;
       }

       .message.error {
           color: tomato;
       }
   </style>
</head>
<body>
   
<?php @include 'header.php'; ?>



<section class="contact">
    <form action="" method="POST">
        <h3>Send us a message!</h3>

        <?php if (!empty($message)): ?>
            <p class="message <?php echo strpos($message[0], 'already') !== false ? 'error' : ''; ?>">
                <?php echo $message[0]; ?>
            </p>
        <?php endif; ?>

        <input type="text" name="name" placeholder="Enter your name" class="box" required> 
        <input type="email" name="email" placeholder="Enter your email" class="box" required>
        <input type="number" name="number" placeholder="Enter your number" class="box" required>
        <textarea name="message" class="box" placeholder="Enter your message" required cols="30" rows="10"></textarea>
        <input type="submit" value="Send Message" name="send" class="btn">
    </form>
</section>

<?php @include 'footer.php'; ?>
<script src="js/script.js"></script>

</body>
</html>
