<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Compact Professional Footer</title>

<!-- Font Awesome CDN -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
/>

<style>
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #fffdf8;
    color: #333;
  }

  .footer {
    background-color: #b08968;
    color: #f1ede7;
    padding: 40px 30px 25px;
    font-size: 14px;
  }

  .footer a {
    color: #f1ede7;
    text-decoration: none;
    transition: color 0.3s ease;
  }

  .footer a:hover {
    color: #e2c28d;
  }

  .footer .container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 25px;
  }

  .footer .box {
    padding: 8px 6px;
    display: flex;
    flex-direction: column;
  }

  .footer .box h3 {
    font-size: 18px;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 700;
    border-bottom: 2px solid #e2c28d;
    padding-bottom: 8px;
  }

  .footer .box a,
  .footer .box p {
    margin-bottom: 10px;
    font-weight: 500;
    font-size: 13px;
  }

  .footer .box p i {
    margin-right: 10px;
    color: #e2c28d;
  }

  .footer .social-links {
    display: flex;
    gap: 12px;
    margin-top: 8px;
  }

  .footer .social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #e2c28d;
    color: #b08968;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    font-size: 16px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    transition: background-color 0.3s ease, color 0.3s ease;
  }

  .footer .social-links a:hover {
    background: #fff;
    color: #b08968;
  }

  .footer .credit {
    text-align: center;
    margin-top: 30px;
    font-size: 12px;
    border-top: 1px solid rgba(241, 237, 231, 0.5);
    padding-top: 15px;
    font-weight: 500;
    letter-spacing: 0.5px;
    color: #f1ede7cc;
  }

  .footer .credit span {
    font-weight: 700;
    color: #e2c28d;
  }

  @media (max-width: 480px) {
    .footer {
      padding: 30px 15px 15px;
      font-size: 12px;
    }

    .footer .box h3 {
      font-size: 16px;
      margin-bottom: 12px;
    }

    .footer .social-links a {
      width: 26px;
      height: 26px;
      font-size: 14px;
    }
  }
</style>
</head>
<body>

<section class="footer">
  <div class="container">

    <div class="box">
      <h3>Contact Info</h3>
      <p><i class="fas fa-phone"></i> +977-9765549229</p>
      <p><i class="fas fa-envelope"></i> syantanrenuka45@gmail.com</p>
      <p><i class="fas fa-map-marker-alt"></i> Lalitpur, Nepal</p>
    </div>

    <div class="box">
      <h3>Follow Us</h3>
      <div class="social-links">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="Linkedin"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>

  </div>

  <div class="credit">
    &copy; <?= date('Y'); ?> by <span>WALKORA</span> — Shoes that give off a positive, confident vibe.
  </div>
</section>

</body>
</html>
