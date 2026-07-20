<?php
// Terms of Service Page

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div style="max-width:52rem;margin:0 auto;">

    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:#1e2a3a;margin-bottom:.5rem;">
            Terms of Service
        </h1>
        <p class="text-gray-500 text-sm">Last updated: <?php echo date('F j, Y'); ?></p>
    </div>

    <div class="glass-card p-4 p-md-5 fade-in">

        <div class="mb-4">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Agreement to Terms
            </h2>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                By accessing and using SportCred, you agree to be bound by these Terms of Service and all applicable laws and regulations. If you do not agree with any of these terms, you are prohibited from using this platform.
            </p>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Account Registration
            </h2>
            <ul class="text-gray-600 text-sm mb-0" style="padding-left:1.25rem;line-height:2;">
                <li>You must provide accurate and complete information when creating an account</li>
                <li>You are responsible for maintaining the security of your account</li>
                <li>You must be at least 13 years old to use SportCred</li>
                <li>Professional accounts require admin approval</li>
                <li>One person may not maintain multiple accounts</li>
            </ul>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                User Conduct
            </h2>
            <p class="text-gray-700 text-sm mb-2" style="line-height:1.75;">You agree not to:</p>
            <ul class="text-gray-600 text-sm mb-0" style="padding-left:1.25rem;line-height:2;">
                <li>Post content that is illegal, harmful, or violates others' rights</li>
                <li>Harass, bully, or threaten other users</li>
                <li>Impersonate others or misrepresent your identity</li>
                <li>Spam or engage in unauthorized commercial activities</li>
                <li>Attempt to gain unauthorized access to the platform</li>
                <li>Post content unrelated to sports</li>
            </ul>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Content Ownership
            </h2>
            <p class="text-gray-700 text-sm mb-2" style="line-height:1.75;">
                <strong>Your Content:</strong> You retain ownership of content you post. By posting, you grant SportCred a license to use, display, and distribute your content on the platform.
            </p>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                <strong>Platform Content:</strong> All platform features, design, and functionality are owned by SportCred and protected by intellectual property laws.
            </p>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Account Termination
            </h2>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                We reserve the right to suspend or terminate accounts that violate these terms. You may delete your account at any time through your profile settings.
            </p>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Limitation of Liability
            </h2>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                SportCred is provided "as is" without warranties. We are not liable for any damages arising from your use of the platform, including but not limited to data loss, service interruptions, or user-generated content.
            </p>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Changes to Terms
            </h2>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                We reserve the right to modify these terms at any time. Continued use of SportCred after changes constitutes acceptance of the updated terms.
            </p>
        </div>

        <div style="border-top:1px solid rgba(255,255,255,0.40);padding-top:1.5rem;">
            <h2 style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Contact Information
            </h2>
            <p class="text-gray-700 text-sm mb-0" style="line-height:1.75;">
                For questions about these Terms of Service, please
                <a href="/contact"
                   style="color:var(--primary);font-weight:600;text-decoration:underline;transition:color .2s ease;"
                   onmouseover="this.style.color='var(--primary-dark)'"
                   onmouseout="this.style.color='var(--primary)'">contact us</a>.
            </p>
        </div>

    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>