<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Check if user is logged in
$userEmail = isset($_SESSION['login']) ? $_SESSION['login'] : '';
$userDetails = null;
if(!empty($userEmail)) {
    $sql = "SELECT * FROM users WHERE EmailId = :email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $userEmail, PDO::PARAM_STR);
    $query->execute();
    $userDetails = $query->fetch(PDO::FETCH_OBJ);
}

// Process form submission
$successMsg = $errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Basic validation
    if (empty($name) || empty($email) || empty($contact) || empty($message)) {
        $errorMsg = 'All fields are required.';
    } else {
        try {
            // Insert into contact table
            $sql = "INSERT INTO contact (name, EmailId, ContactNumber, Message) 
                     VALUES (:name, :email, :contact, :message)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':name', $name, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':contact', $contact, PDO::PARAM_STR);
            $query->bindParam(':message', $message, PDO::PARAM_STR);
            $query->execute();
            
            $successMsg = 'Your message has been sent successfully!';
        } catch (PDOException $e) {
            $errorMsg = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>Contact Us | Quick Rentals</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> 
<link rel="stylesheet" href="assets/css/contact.css" type="text/css">
</head>
<body>

<?php include('includes/header.php');?>

<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Contact Us</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Contact Us</li>
      </ul>
    </div>
  </div>
</section>

<section class="contact-section">
  <div class="contact-main">
    <div class="contact-container">
        <!-- Map Section -->
        <div class="contact-map">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15845.107694718116!2d79.96249737467333!3d6.878393217604728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2517dc82b3451%3A0xc1d6a7b2d4e6120f!2sKiribathgoda!5e0!3m2!1sen!2slk!4v1717672439343!5m2!1sen!2slk" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        
        <!-- Contact Form -->
        <div class="contact-form">
            <h2>Get in Touch</h2>
            
            <?php if(!empty($successMsg)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $successMsg; ?>
                </div>
            <?php endif; ?>
            
            <?php if(!empty($errorMsg)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $errorMsg; ?>
                </div>
            <?php endif; ?>
            
            <?php if($userDetails): ?>
                <div class="login-notice">
                    <i class="fas fa-info-circle"></i>
                    You are logged in as 
                    <span class="user-name"><?php echo htmlentities($userDetails->FullName); ?></span>. 
                    Your details have been pre-filled.
                </div>
                <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="name" 
                        name="name" 
                        placeholder="Your full name" 
                        value="<?php echo $userDetails ? htmlentities($userDetails->FullName) : (isset($_POST['name']) ? htmlentities($_POST['name']) : ''); ?>" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        class="form-control" 
                        id="email" 
                        name="email" 
                        placeholder="Your email address" 
                        value="<?php echo $userDetails ? htmlentities($userDetails->EmailId) : (isset($_POST['email']) ? htmlentities($_POST['email']) : ''); ?>" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input 
                        type="tel" 
                        class="form-control" 
                        id="contact" 
                        name="contact" 
                        placeholder="Your phone number" 
                        value="<?php echo $userDetails ? htmlentities($userDetails->ContactNo) : (isset($_POST['contact']) ? htmlentities($_POST['contact']) : ''); ?>" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea 
                        class="form-control" 
                        id="message" 
                        name="message" 
                        placeholder="How can we help you?" 
                        required
                    ><?php echo isset($_POST['message']) ? htmlentities($_POST['message']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
  </div>
</section>

<section class="contact-info">
    <div class="info-card">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Our Location</h3>
        <p>125 Makola Road,<br>Kiribathgoda, Sri Lanka</p>
    </div>
    
    <div class="info-card">
        <i class="fas fa-phone-alt"></i>
        <h3>Call Us</h3>
        <p>+94 11 234 5678<br>+94 77 890 1234</p>
    </div>
    
    <div class="info-card">
        <i class="fas fa-envelope"></i>
        <h3>Email Us</h3>
        <p>info@quickrentals.com<br>support@quickrentals.com</p>
    </div>
    
    <div class="info-card">
        <i class="fas fa-clock"></i>
        <h3>Opening Hours</h3>
        <p>Monday - Sunday<br>24H Open</p>
    </div>
</section>

<?php include('includes/footer.php');?>

<!--Back to top-->
<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
<!--/Back to top--> 

<script>
// Simple animation for form elements
document.addEventListener('DOMContentLoaded', function() {
    const formGroups = document.querySelectorAll('.form-group');
    
    formGroups.forEach((group, index) => {
        setTimeout(() => {
            group.style.opacity = '1';
            group.style.transform = 'translateY(0)';
        }, 150 * index);
    });
    
    // Back to top button
    const backTopBtn = document.querySelector('.back-top');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backTopBtn.style.display = 'block';
        } else {
            backTopBtn.style.display = 'none';
        }
    });
    
    backTopBtn.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
</script>

</body>
</html>