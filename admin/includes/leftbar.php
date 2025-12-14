<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<nav class="admin-sidebar">
    <div class="sidebar-header">
        <h3>Menu</h3>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-item">
            <a href="dashboard.php" class="menu-link">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        
        <li class="menu-item has-submenu">
            <a href="#" class="menu-link">
                <i class="fas fa-tags"></i>
                <span>Brands</span>
                <i class="dropdown-icon fas fa-chevron-down"></i>
            </a>
            <ul class="submenu">
                <li><a href="create-brand.php">Create Brand</a></li>
                <li><a href="manage-brands.php">Manage Brands</a></li>
            </ul>
        </li>

        <li class="menu-item has-submenu">
            <a href="#" class="menu-link">
                <i class="fas fa-user"></i>
                <span>Drivers</span>
                <i class="dropdown-icon fas fa-chevron-down"></i>
            </a>
            <ul class="submenu">
                <li><a href="add-driver.php">Add Driver</a></li>
                <li><a href="manage-driver.php">Manage Driver</a></li>
            </ul>
        </li>

        <li class="menu-item has-submenu">
            <a href="#" class="menu-link">
                <i class="fas fa-car"></i>
                <span>Vehicles</span>
                <i class="dropdown-icon fas fa-chevron-down"></i>
            </a>
            <ul class="submenu">
                <li><a href="post-avehical.php">Post Vehicle</a></li>
                <li><a href="manage-vehicles.php">Manage Vehicles</a></li>
            </ul>
        </li>
        
        <li class="menu-item">
            <a href="manage-bookings.php" class="menu-link">
                <i class="fas fa-calendar-alt"></i>
                <span>Bookings</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="reg-users.php" class="menu-link">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="contact.php" class="menu-link">
                <i class="fas fa-envelope"></i>
                <span>Message</span>
            </a>
        </li>
    </ul>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.admin-sidebar');
    const allMenuItems = document.querySelectorAll('.sidebar-menu .menu-item');
    const allLinks = document.querySelectorAll('.sidebar-menu .menu-link, .submenu a');

    // Handle submenu dropdown toggle
    document.querySelectorAll('.menu-item.has-submenu > .menu-link').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault(); // Prevent default # link behavior
            const parentItem = this.closest('.menu-item');
            parentItem.classList.toggle('open');
        });
    });

// Add this function inside DOMContentLoaded
function setActiveMenu() {
    const currentPath = window.location.pathname.split('/').pop().split('?')[0];

    // Clear all existing active states
    allMenuItems.forEach(item => item.classList.remove('active'));
    allLinks.forEach(link => link.classList.remove('active'));

    allLinks.forEach(link => {
        const linkPath = link.getAttribute('href')?.split('/').pop().split('?')[0];
        if (linkPath === currentPath) {
            link.classList.add('active');

            // Highlight parent .menu-item
            const parentMenuItem = link.closest('.menu-item');
            if (parentMenuItem) {
                parentMenuItem.classList.add('active');
                parentMenuItem.classList.add('open'); // Keeps dropdown open

                // Also highlight parent of submenu if exists
                const parentHasSubmenu = parentMenuItem.closest('.has-submenu');
                if (parentHasSubmenu) {
                    parentHasSubmenu.classList.add('active', 'open');
                }
            }
        }
    });
}

// Call this after initial setup
setActiveMenu();

    // Handle active class on all menu and submenu links
    allLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            // Remove active from all main items and submenu items
            allMenuItems.forEach(item => item.classList.remove('active'));
            document.querySelectorAll('.submenu a').forEach(sublink => sublink.classList.remove('active'));

            // If submenu item clicked
            if (this.closest('.submenu')) {
                this.classList.add('active');
                const parentMenuItem = this.closest('.menu-item');
                if (parentMenuItem) {
                    parentMenuItem.classList.add('active');
                    parentMenuItem.classList.add('open'); // Keep submenu open
                }
            } else {
                // Top-level menu item clicked
                const parentItem = this.closest('.menu-item');
                if (parentItem) parentItem.classList.add('active');
            }
        });
    });

    // Mobile toggle (optional support)
    const menuBtn = document.getElementById('menu-btn');
    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('mobile-open');
        });
    }

    // Close sidebar on outside click (mobile)
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768 &&
            !sidebar.contains(e.target) &&
            !menuBtn?.contains(e.target)) {
            sidebar.classList.remove('mobile-open');
        }
    });
});
</script>