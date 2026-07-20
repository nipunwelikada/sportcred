<?php
// Common Header Layout with Navigation and Notifications

$isLoggedIn = Session::isLoggedIn();
$username = Session::get('username', 'Guest');
$userType = Session::get('user_type', '');
$currentPage = $_SERVER['REQUEST_URI'];

// Fetch fresh profile data from DB so avatar always reflects latest image/name
$fullName = $username;
$profileImage = '';
if ($isLoggedIn) {
    $headerUserId = Session::getUserId();
    $headerUserModel = new User();
    $headerUser = $headerUserModel->findById($headerUserId);
    if ($headerUser) {
        $fullName     = !empty($headerUser['full_name']) ? $headerUser['full_name'] : $username;
        $profileImage = $headerUser['profile_image'] ?? '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportCred - Social Media for Sports</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" href="/assets/favicon/apple-touch-icon.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

    <!-- Main Custom CSS -->
    <link rel="stylesheet" href="/assets/css/custom.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>

    <!-- Main JavaScript -->
    <script src="/assets/js/app.js"></script>

</head>
<body>

    <!-- Navigation Bar — Glassmorphism -->
    <nav class="glass-nav">
        <div class="max-w-7xl px-3 px-sm-4 px-lg-5">
            <div class="d-flex justify-content-between align-items-center" style="height:64px;">

                <!-- Logo -->
                <div class="d-flex align-items-center">
                    <a href="/home" class="d-flex align-items-center gap-2 text-decoration-none">
                        <img src="/assets/images/logo.png" alt="SportCred" style="height:40px;width:auto;" onerror="this.style.display='none'">
                        <span class="text-2xl font-bold text-primary drop-shadow-sm" style="font-family:var(--font-display);font-size:1.5rem;font-weight:800;color:var(--primary);">SportCred</span>
                    </a>
                </div>

                <?php if ($isLoggedIn): ?>

                    <!-- Search Bar (hidden on mobile) -->
                    <div class="d-none d-md-flex flex-grow-1 mx-4" style="max-width:480px;">
                        <form action="/search" method="GET" class="w-full position-relative" style="width:100%;">
                            <input
                                type="text"
                                name="q"
                                id="searchInput"
                                placeholder="Search users and posts…"
                                value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                                class="glass-input glass-input-pill w-full"
                                style="width:100%;padding:.5rem 1rem .5rem 2.6rem;"
                                autocomplete="off"
                            >
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 style="position:absolute;left:0.85rem;top:50%;transform:translateY(-50%);width:18px;height:18px;pointer-events:none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>

                            <!-- Search Suggestions Dropdown -->
                            <div id="searchSuggestions"
                                 class="hidden absolute glass-dropdown"
                                 style="top:calc(100% + 8px);left:0;right:0;max-height:320px;overflow-y:auto;z-index:1050;">
                                <!-- Populated via JavaScript -->
                            </div>
                        </form>
                    </div>

                    <!-- Nav Icon Links (desktop) -->
                    <div class="d-none d-md-flex align-items-center gap-1">

                        <!-- Home -->
                        <a href="/home"
                           class="nav-icon-btn <?php echo (strpos($currentPage, '/home') !== false) ? 'nav-icon-active' : ''; ?>"
                           title="Home">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span class="nav-tooltip">Home</span>
                        </a>

                        <!-- Profile -->
                        <a href="/profile"
                           class="nav-icon-btn <?php echo (strpos($currentPage, '/profile') !== false) ? 'nav-icon-active' : ''; ?>"
                           title="Profile">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="nav-tooltip">Profile</span>
                        </a>

                        <?php if ($userType === 'admin'): ?>
                        <!-- Admin -->
                        <a href="/admin/dashboard"
                           class="nav-icon-btn <?php echo (strpos($currentPage, '/admin') !== false) ? 'nav-icon-active' : ''; ?>"
                           title="Admin Dashboard">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="nav-tooltip">Admin</span>
                        </a>
                        <?php endif; ?>
                    </div>

                    <!-- Right Side: Notifications + User -->
                    <div class="d-flex align-items-center gap-2 ms-2">

                        <!-- Notification Bell -->
                        <div class="position-relative" id="notificationDropdown">
                            <button onclick="toggleNotifications()"
                                    class="nav-icon-btn"
                                    title="Notifications"
                                    type="button">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span id="notificationBadge"
                                      class="hidden position-absolute bg-red-500 text-white pulse"
                                      style="top:2px;right:2px;min-width:18px;height:18px;border-radius:9999px;
                                             font-size:10px;font-weight:700;line-height:18px;text-align:center;
                                             padding:0 3px;border:2px solid rgba(255,255,255,0.80);">
                                </span>
                            </button>

                            <!-- Notification Dropdown -->
                            <div id="notificationMenu"
                                 class="hidden glass-dropdown position-absolute end-0"
                                 style="top:calc(100% + 10px);width:340px;max-height:400px;overflow-y:auto;">
                                <div class="px-4 py-3 d-flex justify-content-between align-items-center"
                                     style="border-bottom:1px solid rgba(255,255,255,0.25);">
                                    <h6 class="mb-0 font-semibold" style="font-family:var(--font-display);color:#243040;">Notifications</h6>
                                    <button onclick="markAllRead()"
                                            class="btn btn-link btn-sm p-0 text-primary text-decoration-none"
                                            style="font-size:12px;font-weight:600;">
                                        Mark all read
                                    </button>
                                </div>
                                <div id="notificationList" style="border-top:none;">
                                    <!-- Loaded via JavaScript -->
                                </div>
                            </div>
                        </div>

                        <!-- User Avatar + Name + Logout -->
                        <div class="d-flex align-items-center gap-2">

                            <!-- Avatar with initials fallback -->
                            <div class="position-relative flex-shrink-0" style="width:36px;height:36px;">
                                <?php if (!empty($profileImage) && $profileImage !== 'default.png'): ?>
                                    <img src="/uploads/profiles/<?php echo htmlspecialchars($profileImage); ?>"
                                         alt="<?php echo htmlspecialchars($fullName); ?>"
                                         class="rounded-full object-cover profile-image-border"
                                         style="width:36px;height:36px;"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="rounded-full d-flex align-items-center justify-content-center text-white select-none position-absolute inset-0"
                                         style="display:none!important;width:36px;height:36px;
                                                background:linear-gradient(135deg,#60a5fa,#6366f1);
                                                font-family:var(--font-display);font-size:13px;font-weight:700;
                                                box-shadow:0 0 0 2px rgba(255,255,255,0.75);">
                                        <?php echo strtoupper(substr($fullName, 0, 1)); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="rounded-full d-flex align-items-center justify-content-center text-white select-none"
                                         style="width:36px;height:36px;
                                                background:linear-gradient(135deg,#60a5fa,#6366f1);
                                                font-family:var(--font-display);font-size:13px;font-weight:700;
                                                box-shadow:0 0 0 2px rgba(255,255,255,0.75);">
                                        <?php echo strtoupper(substr($fullName, 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Full name (sm+) -->
                            <span class="d-none d-sm-block text-sm font-medium"
                                  style="color:#3d5168;font-family:var(--font-body);">
                                <?php echo htmlspecialchars($fullName); ?>
                            </span>

                            <!-- Logout -->
                            <a href="/logout"
                               class="glass-btn-danger"
                               title="Logout"
                               style="padding:.42rem .9rem;font-size:13px;">
                                <svg style="width:14px;height:14px;margin-right:4px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </a>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Guest Navigation -->
                    <div class="d-flex align-items-center gap-2">
                        <a href="/login"
                           class="px-4 py-2 text-decoration-none"
                           style="color:#3d5168;font-family:var(--font-body);font-weight:500;
                                  padding:.45rem 1rem;border-radius:var(--radius-sm);
                                  transition:color .2s ease;">
                            Login
                        </a>
                        <a href="/register" class="glass-btn-primary">Register</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if (Session::has('flash')): ?>
        <div class="max-w-7xl px-3 px-sm-4 px-lg-5 mt-3">
            <?php if ($successMsg = Session::getFlash('success')): ?>
                <div class="glass-alert-success px-4 py-3 mb-3 fade-in" role="alert">
                    <p class="mb-0 font-medium"><?php echo htmlspecialchars($successMsg); ?></p>
                </div>
            <?php endif; ?>
            <?php if ($errorMsg = Session::getFlash('error')): ?>
                <div class="glass-alert-error px-4 py-3 mb-3 fade-in" role="alert">
                    <p class="mb-0 font-medium"><?php echo htmlspecialchars($errorMsg); ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="max-w-7xl px-3 px-sm-4 px-lg-5 py-4 py-md-5">