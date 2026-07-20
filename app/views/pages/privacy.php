<?php
// Privacy Policy Page

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div style="max-width:52rem;margin:0 auto;">

    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:#1e2a3a;margin-bottom:.5rem;">
            Privacy Policy
        </h1>
        <p class="text-gray-500 text-sm">Last updated: <?php echo date('F j, Y'); ?></p>
    </div>

    <div class="glass-card p-4 p-md-5 fade-in">

        <!-- Introduction -->
        <div class="mb-4">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Introduction
            </h2>
            <p class="text-gray-700 mb-0" style="line-height:1.75;">
                At SportCred, we take your privacy seriously. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our platform.
            </p>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Information We Collect
            </h2>
            <h3 class="font-semibold text-gray-700 mb-2" style="font-size:.95rem;">Personal Information</h3>
            <ul class="text-gray-600 text-sm mb-4" style="padding-left:1.25rem;line-height:2;">
                <li>Name and username</li>
                <li>Email address</li>
                <li>Profile information (bio, profile picture)</li>
                <li>Account type (Fan or Professional)</li>
            </ul>
            <h3 class="font-semibold text-gray-700 mb-2" style="font-size:.95rem;">Usage Information</h3>
            <ul class="text-gray-600 text-sm mb-0" style="padding-left:1.25rem;line-height:2;">
                <li>Posts, comments, and reactions</li>
                <li>Following and follower relationships</li>
                <li>Activity logs and interactions</li>
            </ul>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                How We Use Your Information
            </h2>
            <p class="text-gray-700 text-sm mb-2" style="line-height:1.75;">We use the information we collect to:</p>
            <ul class="text-gray-600 text-sm mb-0" style="padding-left:1.25rem;line-height:2;">
                <li>Provide and maintain our services</li>
                <li>Personalize your experience on the platform</li>
                <li>Send notifications about activity on your posts</li>
                <li>Improve our platform and user experience</li>
                <li>Ensure security and prevent fraud</li>
            </ul>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Information Sharing
            </h2>
            <p class="text-gray-700 text-sm mb-2" style="line-height:1.75;">
                We do not sell your personal information. We may share your information in the following circumstances:
            </p>
            <ul class="text-gray-600 text-sm mb-0" style="padding-left:1.25rem;line-height:2;">
                <li><strong>Public Posts:</strong> Posts you create are visible to your followers</li>
                <li><strong>Profile Information:</strong> Your profile information is visible to other users</li>
                <li><strong>Legal Requirements:</strong> When required by law or to protect rights and safety</li>
            </ul>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Data Security
            </h2>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                We implement appropriate technical and organizational security measures to protect your personal information. However, no method of transmission over the internet is 100% secure.
            </p>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Your Rights
            </h2>
            <p class="text-gray-700 text-sm mb-2" style="line-height:1.75;">You have the right to:</p>
            <ul class="text-gray-600 text-sm mb-0" style="padding-left:1.25rem;line-height:2;">
                <li>Access your personal information</li>
                <li>Update or correct your information</li>
                <li>Delete your account and data</li>
                <li>Control your privacy settings</li>
            </ul>
        </div>

        <div style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Contact Us
            </h2>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                If you have any questions about this Privacy Policy, please
                <a href="/contact"
                   style="color:var(--primary);font-weight:600;text-decoration:underline;transition:color .2s ease;"
                   onmouseover="this.style.color='var(--primary-dark)'"
                   onmouseout="this.style.color='var(--primary)'">contact us</a>.
            </p>
        </div>

    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>