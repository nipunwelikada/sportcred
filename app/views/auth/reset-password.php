<?php
// Reset Password Page

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="d-flex align-items-center justify-content-center px-3 py-5" style="min-height:calc(100vh - 80px);">
    <div style="width:100%;max-width:420px;">

        <!-- Form Card -->
        <div class="glass-card p-4 p-md-5 fade-in">
            <form method="POST" action="/reset-password/update">

                <!-- Hidden Token — preserved -->
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <!-- New Password -->
                <div class="mb-4">
                    <label for="password" class="form-label text-sm font-medium text-gray-700">
                        New Password
                    </label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" required minlength="6" autofocus
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Enter new password (min 6 characters)">
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="confirm_password" class="form-label text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Confirm new password">
                    </div>
                </div>

                <!-- Password Requirements -->
                <div class="rounded-lg px-4 py-3 mb-4 text-sm"
                     style="background:rgba(219,234,254,0.52);border:1px solid rgba(147,197,253,0.40);
                            border-radius:var(--radius-sm);">
                    <p class="font-semibold mb-1" style="color:#1e40af;">Password Requirements:</p>
                    <ul class="mb-0 ps-3" style="color:#3b6fd4;line-height:1.7;">
                        <li>At least 6 characters long</li>
                        <li>Use a strong, unique password</li>
                    </ul>
                </div>

                <!-- Submit -->
                <button type="submit" class="glass-btn-primary w-full mb-3"
                        style="width:100%;padding:.75rem 1rem;font-size:.95rem;border-radius:var(--radius-md);">
                    Reset Password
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

    </div>
</div>

<script>
    // Password match validation — logic preserved
    document.querySelector('form').addEventListener('submit', function(e) {
        const password        = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>