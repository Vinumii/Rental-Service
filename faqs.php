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
<title>FAQs | Quick Rentals</title>

<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/faqs.css" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> 
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">
</head>
<body>

<?php include('includes/header.php');?>

<!--Page Header-->
<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Frequently Asked Questions</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>FAQ</li>
      </ul>
    </div>
  </div>
</section>
<!-- /Page Header--> 

<section class="faq" id="faq">
    <div class="container">
        <div class="faq-image">
            <img src="assets/images/faqs.jpeg" alt="FAQs Image" class="img-responsive">
        </div>

        <div class="faq-categories">
            <div class="category">
                <h4><i class="fas fa-tags"></i> Pricing and Payments</h4>
                <div class="faq-item">
                    <div class="question">
                        <span>What payment methods do you accept?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>We accept credit cards, debit cards, and PayPal. All transactions are securely processed through our encrypted payment gateway.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="question">
                        <span>Are there any hidden fees?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>No, all fees are clearly outlined during the booking process. The price you see is the price you pay.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="question">
                        <span>Can I get a refund for early return?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>Refunds for early returns are calculated based on our pro-rated daily rate and are subject to a minimum rental period.</p>
                    </div>
                </div>
            </div>

            <div class="category">
                <h4><i class="fas fa-car"></i> Vehicle Information</h4>
                <div class="faq-item">
                    <div class="question">
                        <span>What types of vehicles do you offer?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>We offer a wide range of vehicles including economy cars, sedans, SUVs, vans, and luxury vehicles to suit every need.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="question">
                        <span>Can I request a specific vehicle?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>Yes, you can request a specific vehicle during the booking process. Availability will be confirmed within 24 hours.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="question">
                        <span>What is your fuel policy?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>Vehicles are provided with a full tank and should be returned full. Alternatively, you can choose our pre-paid fuel option.</p>
                    </div>
                </div>
            </div>
            
            <div class="category">
                <h4><i class="fas fa-file-contract"></i> Booking & Policies</h4>
                <div class="faq-item">
                    <div class="question">
                        <span>What documents do I need to rent a car?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>You'll need a valid driver's license, credit card in your name, and proof of insurance if not purchasing our coverage.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="question">
                        <span>Can I modify my reservation?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="answer">
                        <p>Yes, you can modify your reservation online up to 24 hours before pickup without any change fees.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="contact-card">
            <div class="contact-icon">
                <i class="fas fa-headset"></i>
            </div>
            <div class="contact-content">
                <h3>Still have questions?</h3>
                <p>Our support team is available 24/7 to assist you</p>
                <a href="contact-us.php" class="btn">Contact Support</a>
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