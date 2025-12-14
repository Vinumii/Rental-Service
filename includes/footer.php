<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">

<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/footer.css" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> 
</head>

<body>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-column">
        <div class="footer-logo">
          <img src="assets/images/favicon-icon/favicon.svg" alt="Quick Rentals Logo">
          <h3>Quick Rentals</h3>
        </div>
        <p class="footer-description">
          Premium car rental service offering a wide selection of vehicles for every need. Experience luxury, reliability, and exceptional service on every journey.
        </p>
        <div class="footer-social">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
      
      <div class="footer-column">
        <h4 class="footer-title">Quick Links</h4>
        <ul class="footer-links">
          <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
          <li><a href="car-listing.php"><i class="fas fa-chevron-right"></i> Browse Vehicles</a></li>
          <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
          <li><a href="contact-us.php"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
          <li><a href="terms.php"><i class="fas fa-chevron-right"></i> Terms & Conditions</a></li>
        </ul>
      </div>
      
      <div class="footer-column">
        <h4 class="footer-title">Contact Us</h4>
        <ul class="footer-contact">
          <li><i class="fas fa-map-marker-alt"></i> 125 Makola Road, Kiribathgoda, Sri Lanka</li>
          <li><i class="fas fa-phone-alt"></i> +94 11 234 5678</li>
          <li><i class="fas fa-envelope"></i> info@quickrentals.com</li>
          <li><i class="fas fa-clock"></i> Mon-Sun: 24H Open</li>
        </ul>
      </div>
      
      <div class="footer-column">
        <h4 class="footer-title">Newsletter</h4>
        <p class="footer-subtext">Subscribe for exclusive deals and updates</p>
        <form class="footer-newsletter">
          <input type="email" placeholder="Your Email Address" required>
          <button type="submit">Subscribe <i class="fas fa-paper-plane"></i></button>
        </form>
        <div class="payment-methods">
          <i class="fab fa-cc-visa"></i>
          <i class="fab fa-cc-mastercard"></i>
          <i class="fab fa-cc-amex"></i>
          <i class="fab fa-cc-paypal"></i>
          <i class="fab fa-cc-apple-pay"></i>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Quick Rentals. All Rights Reserved.</p>
      <div class="footer-extra-links">
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Service</a>
        <a href="faqs.php">FAQs</a>
      </div>
    </div>
  </div>
</footer>
</body>
</html>