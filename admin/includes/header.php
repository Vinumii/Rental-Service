<?php
session_start();
include('includes/config.php');

// Fetch notifications for admin (only new bookings - status 0)
$notifications = [];
$unreadCount = 0;
if(isset($_SESSION['alogin'])) {
    // Get unread count for badge
    $countSql = "SELECT COUNT(*) as cnt FROM booking 
                 WHERE Status = 0 
                 AND admin_read = 0";
    $countQuery = $dbh->prepare($countSql);
    $countQuery->execute();
    $unreadCount = $countQuery->fetch(PDO::FETCH_OBJ)->cnt;
    
    // Get notifications
    $notificationSql = "SELECT b.id, v.VehiclesTitle, b.Status, b.admin_read, u.FullName, b.PostingDate 
                        FROM booking b
                        JOIN vehicles v ON b.VehicleId = v.id
                        JOIN users u ON b.userEmail = u.EmailId
                        WHERE b.Status = 0 
                        ORDER BY b.PostingDate DESC";
    $notificationQuery = $dbh->prepare($notificationSql);
    $notificationQuery->execute();
    $notifications = $notificationQuery->fetchAll(PDO::FETCH_OBJ);
}
?>

<header class="header">
    <section class="flex">
        <div class="logo">
            <img src="../../assets/images/logo.png" alt="Car Rental Logo">
        </div>

        <nav class="navbar">
            <span class="nav-link" style="font-size: 3rem; color: var(--blue);">Admin Panel</span>
        </nav>

        <div class="icons">
            <div id="notification-btn" class="fas fa-bell">
                <?php if($unreadCount > 0): ?>
                    <span class="notification-badge"><?php echo $unreadCount; ?></span>
                <?php endif; ?>
            </div>
            <div id="admin-user-btn" class="fas fa-user"></div>
        </div>

        <!-- Notification dropdown -->
        <div class="notification-panel" style="display: none;">
            <?php if(count($notifications) > 0): ?>
                <?php foreach($notifications as $notification): ?>
                    <a href="mark-admin-read.php?bid=<?php echo $notification->id; ?>" class="notification-link">
                        <div class="notification-item new <?php echo $notification->admin_read ? 'read' : 'unread'; ?>">
                            <div class="notification-icon">
                                <i class="fas fa-file-circle-plus"></i>
                            </div>
                            <div class="notification-content">
                                <p>New booking by <strong><?php echo htmlentities($notification->FullName); ?></strong> for <strong><?php echo htmlentities($notification->VehiclesTitle); ?></strong></p>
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

        <!-- Profile dropdown -->
        <div class="profile" style="display: none;">
            <?php if(isset($_SESSION['alogin'])) { ?>
                <p class="name">Welcome, <?php echo htmlentities($_SESSION['alogin']); ?></p>
                <div class="flex">
                    <a href="change-password.php" class="btn">Change Password</a>
                    <a href="logout.php" onclick="return confirm('Logout from admin panel?');" class="delete-btn">Logout</a>
                </div>
            <?php } else { ?>
                <div class="flex">
                    <a href="index.php" class="btn">Admin Login</a>
                </div>
            <?php } ?>
        </div>
    </section>
</header>

<style>
.header .navbar span.nav-link {
    font-weight: 700;
    letter-spacing: 0.1rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const adminUserBtn = document.getElementById('admin-user-btn');
    const profile = document.querySelector('.profile');
    const notificationBtn = document.getElementById('notification-btn');
    const notificationPanel = document.querySelector('.notification-panel');

    // Toggle notifications panel
    notificationBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (notificationPanel.style.display === 'none' || notificationPanel.style.display === '') {
            notificationPanel.style.display = 'block';
            profile.style.display = 'none';
        } else {
            notificationPanel.style.display = 'none';
        }
    });

    // Toggle profile dropdown
    adminUserBtn.addEventListener('click', () => {
        if (profile.style.display === 'none' || profile.style.display === '') {
            profile.style.display = 'block';
            notificationPanel.style.display = 'none';
        } else {
            profile.style.display = 'none';
        }
    });

    // Hide when clicking outside
    document.addEventListener('click', (e) => {
        if (!profile.contains(e.target) && !adminUserBtn.contains(e.target)) {
            profile.style.display = 'none';
        }
        if (!notificationPanel.contains(e.target) && !notificationBtn.contains(e.target)) {
            notificationPanel.style.display = 'none';
        }
    });
});
</script>