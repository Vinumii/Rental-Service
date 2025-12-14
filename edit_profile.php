<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Default profile image
$defaultImage = 'assets/images/users/default-profile.svg';

if(strlen($_SESSION['login'])==0) { 
    header('location:index.php');
    exit;
}

$msg = "";
$error = "";

if(isset($_POST['updateprofile'])) {
    $email = $_SESSION['login'];
    
    // Get current profile picture filename
    $getCurrentPic = $dbh->prepare("SELECT ProfilePic FROM users WHERE EmailId = :email");
    $getCurrentPic->bindParam(':email', $email, PDO::PARAM_STR);
    $getCurrentPic->execute();
    $currentPic = $getCurrentPic->fetch(PDO::FETCH_OBJ);
    $oldProfilePic = $currentPic->ProfilePic;

    // Process profile picture upload
    $newProfilePic = $oldProfilePic;
    if(isset($_FILES['profilepic']) && $_FILES['profilepic']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profilepic'];
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if(!in_array($file['type'], $allowedTypes)) {
            $error = "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
        } 
        // Validate file size (max 2MB)
        elseif ($file['size'] > 2000000) {
            $error = "File size is too large. Maximum allowed is 2MB.";
        } else {
            // Generate unique filename
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $targetPath = "admin/uploads/user/" . $filename;
            
            // Move uploaded file
            if(move_uploaded_file($file['tmp_name'], $targetPath)) {
                $newProfilePic = $filename;
                
                // Delete old profile picture if it exists
                if(!empty($oldProfilePic)) {
                    $oldFilePath = "admin/uploads/user/" . $oldProfilePic;
                    if(file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            } else {
                $error = "There was an error uploading your file.";
            }
        }
    }

    // Only proceed with updates if no errors
    if(empty($error)) {
        $name = $_POST['fullname'];
        $mobileno = $_POST['mobilenumber'];
        $dob = $_POST['dob'];
        $adress = $_POST['address'];
        $city = $_POST['city'];
        $country = $_POST['country'];

        $sql = "UPDATE users SET FullName=:name, ContactNo=:mobileno, dob=:dob, 
                Address=:adress, City=:city, Country=:country, ProfilePic=:profilepic 
                WHERE EmailId=:email";
        $query = $dbh->prepare($sql);
        $query->bindParam(':name', $name, PDO::PARAM_STR);
        $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
        $query->bindParam(':dob', $dob, PDO::PARAM_STR);
        $query->bindParam(':adress', $adress, PDO::PARAM_STR);
        $query->bindParam(':city', $city, PDO::PARAM_STR);
        $query->bindParam(':country', $country, PDO::PARAM_STR);
        $query->bindParam(':profilepic', $newProfilePic, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();

        $msg = "Profile Updated Successfully";

    if(!empty($_POST['password']) && !empty($_POST['newpassword']) && !empty($_POST['confirmpassword'])) {

        $password = md5($_POST['password']);
        $newpassword = md5($_POST['newpassword']);
        $confirmpassword = md5($_POST['confirmpassword']);

        if($newpassword != $confirmpassword) {
            $error = "New Password and Confirm Password do not match!";
        } else {

            $sql ="SELECT Password FROM users WHERE EmailId=:email and Password=:password";
            $query= $dbh->prepare($sql);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':password', $password, PDO::PARAM_STR);
            $query->execute();

            if($query->rowCount() > 0) {
                $con = "UPDATE users SET Password=:newpassword WHERE EmailId=:email";
                $chngpwd1 = $dbh->prepare($con);
                $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
                $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
                $chngpwd1->execute();
                $msg .= " Password Updated Successfully.";
            } else {
                $error = "Your current password is incorrect.";
            }
        }
    }
}    
}

// Get user data for display
$useremail = $_SESSION['login'];
$sql = "SELECT * FROM users WHERE EmailId=:useremail";
$query = $dbh->prepare($sql);
$query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Profile | Quick Rentals</title>

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/edit_profile.css">
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap" rel="stylesheet">

<script>
function valid() {
    const newPass = document.getElementById("newpassword");
    const confirmPass = document.getElementById("confirmpassword");
    
    if(newPass.value !== confirmPass.value) {
        alert("New Password and Confirm Password do not match!");
        return false;
    }
    return true;
}

function updateFileName(input) {
    const fileName = input.files[0] ? input.files[0].name : "No file chosen";
    document.querySelector(".custom-file-label").textContent = fileName;
}
</script>
</head>
<body>

<?php include('includes/header.php'); ?>

<!--Page Header-->
<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Update Profile</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Update Profile</li>
      </ul>
    </div>
  </div>
</section>
<!-- /Page Header--> 

<section class="user_profile inner_pages">
  <div class="container">
    <div class="row justify-content-center">
      <div class="c-box">
        <div class="info-box">
          <h3 class="box-title">Update Your Profile</h3>
          
          <?php if($error): ?>
          <div class="errorWrap">
            <i class="fas fa-exclamation-circle"></i>
            <div><?php echo htmlentities($error); ?></div>
          </div>
          <?php endif; ?>
          
          <?php if($msg): ?>
          <div class="succWrap">
            <i class="fas fa-check-circle"></i>
            <div><?php echo htmlentities($msg); ?></div>
          </div>
          <?php endif; ?>

          <div class="profile-header text-center">
            <div class="profile-image">
              <?php
                $profileImage = !empty($result->ProfilePic) ? "admin/uploads/user/" . htmlentities($result->ProfilePic) : $defaultImage;
              ?>
              <img src="<?php echo $profileImage; ?>" alt="Profile Image" class="profile-img">
              <div class="upload-overlay">
                <i class="fas fa-camera"></i>
              </div>
            </div>
            <h2 style="margin-top: 20px; font-size: 2.2rem; color: var(--black);"><?php echo htmlentities($result->FullName); ?></h2>
            <div style="font-size: 1.4rem; color: var(--light-color);"><?php echo htmlentities($result->EmailId); ?></div>
          </div>

          <form method="post" enctype="multipart/form-data" onsubmit="return valid();">
            <div class="form-group">
              <label>Update Profile Picture</label>
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="profilepic" name="profilepic" accept="image/*" onchange="updateFileName(this)">
                <label class="custom-file-label" for="profilepic">
                  <i class="fas fa-cloud-upload-alt"></i> Choose File
                </label>
                <small class="form-text" style="font-size: 1.3rem; color: var(--light-color);">JPG, PNG or GIF (Max 2MB)</small>
              </div>
            </div>

            <div class="date-display">
              <div class="date-item">
                <span class="date-label">Registration Date</span>
                <span class="date-value"><?php echo htmlentities($result->RegDate); ?></span>
              </div>
              <?php if($result->UpdationDate): ?>
              <div class="date-item">
                <span class="date-label">Last Updated</span>
                <span class="date-value"><?php echo htmlentities($result->UpdationDate); ?></span>
              </div>
              <?php endif; ?>
            </div>

            <div class="form-group">
              <label for="fullname">Full Name</label>
              <input type="text" id="fullname" name="fullname" class="form-control" value="<?php echo htmlentities($result->FullName); ?>" required>
            </div>
            
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" class="form-control" value="<?php echo htmlentities($result->EmailId); ?>" readonly>
            </div>
            
            <div class="form-group">
              <label for="mobilenumber">Phone Number</label>
              <input type="tel" id="mobilenumber" name="mobilenumber" class="form-control" value="<?php echo htmlentities($result->ContactNo); ?>" required>
            </div>
            
            <div class="form-group">
              <label for="dob">Date of Birth (dd/mm/yyyy)</label>
              <input type="text" id="dob" name="dob" class="form-control" value="<?php echo htmlentities($result->dob); ?>">
            </div>
            
            <div class="form-group">
              <label for="address">Your Address</label>
              <textarea id="address" name="address" class="form-control"><?php echo htmlentities($result->Address); ?></textarea>
            </div>
            
            <div class="form-group">
              <label for="city">City</label>
              <input type="text" id="city" name="city" class="form-control" value="<?php echo htmlentities($result->City); ?>">
            </div>
            
            <div class="form-group">
              <label for="country">Country</label>
              <input type="text" id="country" name="country" class="form-control" value="<?php echo htmlentities($result->Country); ?>">
            </div>

            <div class="password-section">
              <h6><i class="fas fa-lock"></i> Change Password (optional)</h6>
              <p style="font-size: 1.4rem; color: var(--light-color); margin-bottom: 2rem;">Leave these fields blank if you don't want to change your password</p>
              
              <div class="form-group">
                <label for="password">Current Password</label>
                <input type="password" id="password" name="password" class="form-control">
              </div>
              
              <div class="form-group">
                <label for="newpassword">New Password</label>
                <input type="password" id="newpassword" name="newpassword" class="form-control">
              </div>
              
              <div class="form-group">
                <label for="confirmpassword">Confirm Password</label>
                <input type="password" id="confirmpassword" name="confirmpassword" class="form-control">
              </div>
            </div>

            <div class="text-center">
              <button type="submit" name="updateprofile" class="btn-save">
                <i class="fas fa-save"></i> Save Changes
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>

<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/interface.js"></script> 
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

<script>
// Profile image click triggers file input
document.querySelector('.profile-image').addEventListener('click', function() {
    document.getElementById('profilepic').click();
});
</script>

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