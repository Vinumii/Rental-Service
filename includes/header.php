<?php
session_start();
require "includes/config.php";

$notifications = [];
$unreadCount = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $fname = trim($_POST['fullname']);
    $email = strtolower(trim($_POST['emailid'])); // Normalize email case
    $contactno = trim($_POST['mobileno']);
    $plainPassword = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']); // Get confirmed password
    $address = trim($_POST['address']);

    // Validate required fields
    if (empty($fname) || empty($email) || empty($contactno) || empty($plainPassword) || empty($confirmPassword)) {
        echo "<script>alert('All fields are required!'); window.location.href='index.php?show=register';</script>";
        exit;
    }

    // --- NEW VALIDATION: Password Length ---
    if (strlen($plainPassword) < 6) {
        echo "<script>alert('Password must be at least 6 characters long!'); window.location.href='index.php?show=register';</script>";
        exit;
    }

    // --- NEW VALIDATION: Password Match ---
    if ($plainPassword !== $confirmPassword) {
        echo "<script>alert('Password and Confirm Password do not match!'); window.location.href='index.php?show=register';</script>";
        exit;
    }

    // Check if email exists
    $checkSql = "SELECT EmailId FROM users WHERE EmailId = :email";
    $checkQuery = $dbh->prepare($checkSql);
    $checkQuery->bindParam(':email', $email, PDO::PARAM_STR);
    $checkQuery->execute();

    if ($checkQuery->rowCount() > 0) {
        echo "<script>alert('Email already registered!'); window.location.href='index.php?show=register';</script>";
        exit;
    }

    // Handle profile picture
    $profilePicNameToSave = '';
    if (isset($_FILES['profilepic']) && $_FILES['profilepic']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['profilepic']['name'], PATHINFO_EXTENSION);
        $uniqueName = 'user_' . time() . '_' . bin2hex(random_bytes(5)) . '.' . $extension;
        $profilePicPath = "admin/uploads/user/" . $uniqueName;

        if (move_uploaded_file($_FILES['profilepic']['tmp_name'], $profilePicPath)) {
            $profilePicNameToSave = $uniqueName;
        }
    }

    // Hash password using MD5 (to match login process)
    $hashedPassword = md5($plainPassword);

    // Insert new user
    $sql = "INSERT INTO users (FullName, EmailId, ContactNo, Password, Address, ProfilePic)
            VALUES (:fname, :email, :contactno, :password, :address, :profilepic)";

    $query = $dbh->prepare($sql);
    $query->bindParam(':fname', $fname, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':contactno', $contactno, PDO::PARAM_STR);
    $query->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
    $query->bindParam(':address', $address, PDO::PARAM_STR);
    $query->bindParam(':profilepic', $profilePicNameToSave, PDO::PARAM_STR);

    if ($query->execute()) {
        // Do not automatically log in
        // $_SESSION['login'] = $email;
        // $_SESSION['fname'] = $fname;
        echo "<script>alert('Registration successful! Please log in.'); window.location.href='index.php?show=login';</script>";
        exit;
    } else {
        echo "<script>alert('Registration failed. Please try again.'); window.location.href='index.php?show=register';</script>";
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = strtolower(trim($_POST['email'])); // Normalize email case
    $password = md5($_POST['password']);

    $sql = "SELECT EmailId, Password, FullName, is_blocked FROM users WHERE EmailId=:email AND Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);

    if ($result) {
        // Check if account is blocked
        if ($result->is_blocked == 1) {
            echo "<script>alert('Your account has been blocked. Contact support for assistance.'); window.location.href='index.php?show=login';</script>";
            exit;
        }

        $_SESSION['login'] = $email;
        $_SESSION['fname'] = $result->FullName;
        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    } else {
        echo "<script>window.location.href = 'index.php?show=login&error=1';</script>";
        exit;
    }
}


if (isset($_SESSION['login'])) {
    $useremail = $_SESSION['login'];

    // Check if user is blocked
    $checkBlocked = $dbh->prepare("SELECT is_blocked FROM users WHERE EmailId = :email");
    $checkBlocked->bindParam(':email', $useremail, PDO::PARAM_STR);
    $checkBlocked->execute();
    $blockedResult = $checkBlocked->fetch(PDO::FETCH_OBJ);
    
    if ($blockedResult && $blockedResult->is_blocked == 1) {
        // Destroy session and redirect
        unset($_SESSION['login']);
        unset($_SESSION['fname']);
        session_destroy();
        echo "<script>alert('Your account has been blocked. Please contact support.'); window.location.href='index.php?show=login';</script>";
        exit;
    }

    // Get unread notification count
    $countSql = "SELECT COUNT(*) as cnt FROM booking
                  WHERE userEmail = :useremail
                  AND Status IN (1, 2)
                  AND is_read = 0";
    $countQuery = $dbh->prepare($countSql);
    $countQuery->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $countQuery->execute();
    $countResult = $countQuery->fetch(PDO::FETCH_OBJ);
    if($countResult) {
        $unreadCount = $countResult->cnt;
    }

    // Get all notifications
    $notificationSql = "SELECT b.id, v.VehiclesTitle, b.Status, b.is_read, b.PostingDate
                         FROM booking b
                         JOIN vehicles v ON b.VehicleId = v.id
                         WHERE b.userEmail = :useremail
                         AND b.Status IN (1, 2)
                         ORDER BY b.PostingDate DESC";
    $notificationQuery = $dbh->prepare($notificationSql);
    $notificationQuery->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $notificationQuery->execute();
    $notifications = $notificationQuery->fetchAll(PDO::FETCH_OBJ);
}
?>

<header class="header">
    <section class="flex">
        <div class="logo">
            <img src="assets/images/logo.png" alt="car rental Logo">
        </div>

        <nav class="navbar">
            <a class="nav-link active" href="index.php">Home</a>
            <a class="nav-link" href="car-listing.php">Car Listing</a>
            <a class="nav-link" href="about.php?type=aboutus">About Us</a>
            <a class="nav-link" href="contact-us.php">Contact Us</a>
            <a class="nav-link" href="faqs.php?type=faqs">FAQs</a>
        </nav>

        <div class="icons">
            <div id="notification-btn" class="fas fa-bell">
                <?php if ($unreadCount > 0): ?>
                    <span class="notification-badge"><?php echo $unreadCount; ?></span>
                <?php endif; ?>
            </div>
            <div id="user-btn" class="fas fa-user"></div>
            <div id="menu-btn" class="fas fa-bars"></div>
        </div>

        <div class="notification-panel">
              <div class="notification-header">
                <h3>Notifications</h3>
            </div>
            <div class="notification-list">
                <?php if (count($notifications) > 0): ?>
                    <?php foreach ($notifications as $notification): ?>
                        <a href="mark-read.php?bid=<?php echo $notification->id; ?>" class="notification-link">
                            <div class="notification-item <?php echo $notification->Status == 1 ? 'confirmed' : 'cancelled'; ?> <?php echo $notification->is_read ? 'read' : 'unread'; ?>">
                                <div class="notification-icon">
                                    <i class="fas fa-<?php echo $notification->Status == 1 ? 'check-circle' : 'times-circle'; ?>"></i>
                                </div>
                                <div class="notification-content">
                                    <p>Your booking for <strong><?php echo htmlentities($notification->VehiclesTitle); ?></strong> has been <strong><?php echo $notification->Status == 1 ? 'CONFIRMED' : 'CANCELLED'; ?></strong></p>
                                    <small><?php echo date('M d, Y h:i A', strtotime($notification->PostingDate)); ?></small>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="notification-item empty">
                        <p>No notifications available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="profile">
            <?php if (isset($_SESSION['login'])) { ?>
                <p class="name">Hello, <?php echo htmlentities($_SESSION['fname']); ?></p>
                <div class="flex">
                    <a href="profile.php" class="btn">Profile</a>
                    <a href="logout.php" onclick="return confirm('Logout from this website?');" class="delete-btn">Logout</a>
                </div>
            <?php } else { ?>
            <p class="name">Please login first!</p>
            <div class="flex">
                <a href="#" id="login-btn" class="btn">Login</a>
                <a href="#" id="register-btn" class="btn">Register</a>
            </div>
            <?php } ?>
        </div>

        </section>

</header>

<div id="login-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h2>Login</h2>
        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="error"></div>
            <input type="submit" name="login" value="Login">
        </form>
        <p>Don't have an account? <a href="#" id="show-register">Register</a></p>
    </div>
</div>

<div id="register-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h2>Register</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="emailid" placeholder="Email" required>
            <input type="text" name="mobileno" placeholder="Mobile Number" required>
            <input type="password" name="password" id="register-password" placeholder="Password (min. 6 characters)" required>
            <input type="password" name="confirm_password" id="confirm-password" placeholder="Confirm Password" required>
            <textarea name="address" placeholder="Address" required></textarea>
            <label for="profilepic">Profile Picture:</label>
            <input type="file" name="profilepic" accept="image/*" required>
            <input type="submit" name="signup" value="Register">
        </form>
        <p>Already have an account? <a href="#" id="show-login">Login</a></p>
    </div>
</div>

<div class="modal-overlay"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Dropdown Panel Elements
    const notificationBtn = document.querySelector('#notification-btn');
    const userBtn = document.querySelector('#user-btn');
    const notificationPanel = document.querySelector('.notification-panel');
    const profilePanel = document.querySelector('.profile');

    notificationBtn.onclick = () => {
        notificationPanel.classList.toggle('active');
        profilePanel.classList.remove('active'); // Close other panel
    };

    userBtn.onclick = () => {
        profilePanel.classList.toggle('active');
        notificationPanel.classList.remove('active'); // Close other panel
    };

    // Hide panels on scroll
    window.onscroll = () => {
        notificationPanel.classList.remove('active');
        profilePanel.classList.remove('active');
    }

    // --- CHANGED SECTION START ---
    // This logic is now more robust and will not interfere with buttons inside the panels.
    document.addEventListener('click', (e) => {
        // If the click is not on the user button AND not inside the profile panel, close it.
        if (!e.target.closest('#user-btn') && !e.target.closest('.profile')) {
            profilePanel.classList.remove('active');
        }

        // If the click is not on the notification button AND not inside the notification panel, close it.
        if (!e.target.closest('#notification-btn') && !e.target.closest('.notification-panel')) {
            notificationPanel.classList.remove('active');
        }
    });


// --- Modal Logic (No changes here, it remains the same) ---
const loginModal = document.getElementById('login-modal');
const registerModal = document.getElementById('register-modal');
const overlay = document.querySelector('.modal-overlay');

// Ensure elements exist before adding event listeners
if (loginModal && registerModal && overlay) {
    const loginBtn = document.getElementById('login-btn');
    const registerBtn = document.getElementById('register-btn');
    const showLogin = document.getElementById('show-login');
    const showRegister = document.getElementById('show-register');
    const closeBtns = document.querySelectorAll('.close-btn');

    loginBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        openModal(loginModal);
    });

    registerBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        openModal(registerModal);
    });

    showLogin?.addEventListener('click', (e) => {
        e.preventDefault();
        closeModal(registerModal);
        openModal(loginModal);
    });

    showRegister?.addEventListener('click', (e) => {
        e.preventDefault();
        closeModal(loginModal);
        openModal(registerModal);
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            closeModal(loginModal);
            closeModal(registerModal);
        });
    });

    overlay.addEventListener('click', () => {
        closeModal(loginModal);
        closeModal(registerModal);
    });
}

    function openModal(modal) {
        if (!modal) return;
        modal.style.display = 'block';
        if (overlay) overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {
        if (!modal) return;
        modal.style.display = 'none';
        if (overlay) overlay.style.display = 'none';
        document.body.style.overflow = '';
    }

const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('show') === 'login') {
    openModal(loginModal);

    if (urlParams.has('error')) {
        const errorDiv = loginModal.querySelector('.error');
        if (errorDiv) errorDiv.textContent = 'Invalid email or password.';
    }
}
if (urlParams.get('show') === 'register') openModal(registerModal);


    // --- NEW JAVASCRIPT FOR CLIENT-SIDE VALIDATION ---
    const registerForm = registerModal.querySelector('form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(event) {
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            if (password.length < 6) {
                alert('Password must be at least 6 characters long.');
                event.preventDefault(); // Stop form submission
                return false;
            }
            if (password !== confirmPassword) {
                alert('Password and Confirm Password do not match.');
                event.preventDefault(); // Stop form submission
                return false;
            }
            return true; // Allow form submission
        });
    }
});
</script>