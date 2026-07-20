<?php
// Forgot Password Page

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="d-flex align-items-center justify-content-center px-3 py-5" style="min-height:calc(100vh - 80px);">
    <div style="width:100%;max-width:420px;">

        <!-- Form Card -->
        <div class="glass-card p-4 p-md-5 mb-3 fade-in">
            <form method="POST" action="/forgot-password/send">

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="form-label text-sm font-medium text-gray-700">
                        Email Address
                    </label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" required autofocus
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Enter your email">
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="glass-btn-primary w-full mb-3"
                        style="width:100%;padding:.75rem 1rem;font-size:.95rem;border-radius:var(--radius-md);">
                    Send Reset Link
                </button>

                <!-- Back to Login -->
                <div class="text-center">
                    <a href="/login"
                       class="text-sm"
                       style="color:var(--primary);transition:color .2s ease;"
                       onmouseover="this.style.color='var(--primary-dark)'"
                       onmouseout="this.style.color='var(--primary)'">
                        ← Back to Login
                    </a>
                </div>
            </form>
        </div>

        <!-- Security Notice -->
        <div class="glass-card px-4 py-3 fade-in"
             style="background:rgba(219,234,254,0.55);border-color:rgba(147,197,253,0.40);">
            <p class="font-semibold text-sm mb-1" style="color:#1e40af;">🔒 Security Notice</p>
            <p class="text-sm" style="color:#3b6fd4;margin:0;">
                The reset link will expire in 1 hour. If you don't receive an email, check your spam folder.
            </p>
        </div>

    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>