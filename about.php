<?php 
session_start();
include('includes/config.php');
error_reporting(0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Quick Rentals</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <link rel="stylesheet" href="assets/css/about.css" type="text/css">
</head>
<body>

<?php include('includes/header.php');?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header_wrap">
                <div class="page-heading">
                    <h1>About Us</h1>
                </div>
                <ul class="coustom-breadcrumb">
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li>About Us</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-content">
        <div class="container">
            <div class="section-heading">
                <h2>Your Journey Begins With Us</h2>
                <div class="divider"></div>
                <p>At Quick Rentals, we're more than just a car rental service - we're your trusted partner for every journey. With over 15 years of experience, we've been helping travelers explore destinations with comfort and confidence.</p>
            </div>
            
            <div class="about-grid">
                <div class="about-card">
                    <div class="card-header">
                        <i class="fas fa-history"></i>
                        <h3>Our Story</h3>
                    </div>
                    <div class="card-body">
                        <p>Founded in 2008, Quick Rentals began with a simple mission: to provide reliable, affordable vehicles to travelers. What started as a small fleet of 10 cars has grown into one of the region's most trusted rental services with over 500 vehicles across 15 locations.</p>
                        <p>Our commitment to exceptional service has earned us multiple industry awards and, more importantly, the loyalty of thousands of customers who return year after year.</p>
                    </div>
                </div>
                
                <div class="about-card">
                    <div class="card-header">
                        <i class="fas fa-bullseye"></i>
                        <h3>Our Mission</h3>
                    </div>
                    <div class="card-body">
                        <p>We're dedicated to making car rental simple, fast, and stress-free. Our mission is to deliver exceptional value through:</p>
                        <ul style="text-align: left; padding-left: 20px; font-size: 1.6rem; color: var(--light-color);">
                            <li>Modern, well-maintained vehicles</li>
                            <li>Transparent pricing with no hidden fees</li>
                            <li>24/7 customer support</li>
                            <li>Convenient pickup and drop-off options</li>
                            <li>Flexible rental plans for every budget</li>
                        </ul>
                        <p>We believe every journey should begin with excitement, not paperwork.</p>
                    </div>
                </div>
                
                <div class="about-card">
                    <div class="card-header">
                        <i class="fas fa-handshake"></i>
                        <h3>Our Values</h3>
                    </div>
                    <div class="card-body">
                        <p>At the heart of Quick Rentals are core values that guide everything we do:</p>
                        <p><strong>Integrity:</strong> We're transparent in all our dealings and honor our commitments.</p>
                        <p><strong>Excellence:</strong> From vehicle maintenance to customer service, we strive for perfection.</p>
                        <p><strong>Innovation:</strong> We continuously improve our services through technology and feedback.</p>
                        <p><strong>Sustainability:</strong> We're committed to reducing our environmental impact through efficient operations and a growing fleet of hybrid/electric vehicles.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-heading">
                <h2>Meet Our Leadership</h2>
                <div class="divider"></div>
                <p>Our experienced team combines industry expertise with a passion for customer satisfaction to deliver exceptional service at every step.</p>
            </div>
            
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/CEO.jpg" alt="John Smith">
                    </div>
                    <div class="member-info">
                        <h4>John Smith</h4>
                        <p>Founder & CEO</p>
                        <div class="social-icons" style="display: flex; justify-content: center; gap: 15px;">
                            <a href="#"><i class="fab fa-linkedin" style="color: var(--blue); font-size: 2rem;"></i></a>
                            <a href="#"><i class="fab fa-twitter" style="color: var(--blue); font-size: 2rem;"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/OD.jpg">
                    </div>
                    <div class="member-info">
                        <h4>Sarah Johnson</h4>
                        <p>Operations Director</p>
                        <div class="social-icons" style="display: flex; justify-content: center; gap: 15px;">
                            <a href="#"><i class="fab fa-linkedin" style="color: var(--blue); font-size: 2rem;"></i></a>
                            <a href="#"><i class="fab fa-twitter" style="color: var(--blue); font-size: 2rem;"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/CE.jpg">
                    </div>
                    <div class="member-info">
                        <h4>Michael Chen</h4>
                        <p>Customer Experience</p>
                        <div class="social-icons" style="display: flex; justify-content: center; gap: 15px;">
                            <a href="#"><i class="fab fa-linkedin" style="color: var(--blue); font-size: 2rem;"></i></a>
                            <a href="#"><i class="fab fa-twitter" style="color: var(--blue); font-size: 2rem;"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/Fm.jpg">
                    </div>
                    <div class="member-info">
                        <h4>David Williams</h4>
                        <p>Fleet Manager</p>
                        <div class="social-icons" style="display: flex; justify-content: center; gap: 15px;">
                            <a href="#"><i class="fab fa-linkedin" style="color: var(--blue); font-size: 2rem;"></i></a>
                            <a href="#"><i class="fab fa-twitter" style="color: var(--blue); font-size: 2rem;"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('includes/footer.php');?>

<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/interface.js"></script> 
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>
    
<script>
document.querySelectorAll('.faq-item .question').forEach((question) => {
    question.addEventListener('click', () => {
        const faqItem = question.parentElement;
        faqItem.classList.toggle('active');
        
        // Smooth scroll to keep question visible when opening
        if(faqItem.classList.contains('active')) {
            faqItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
</script>
</body>
</html>