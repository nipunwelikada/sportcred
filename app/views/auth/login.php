<?php
// Login Page View

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="d-flex align-items-center justify-content-center px-3 py-5" style="min-height:calc(100vh - 80px);">
    <div style="width:100%;max-width:420px;">

        <!-- Login Form Card -->
        <div class="glass-card p-4 p-md-5 fade-in">
            <form method="POST" action="/login">

                <!-- Email Field -->
                <div class="mb-4">
                    <label for="email" class="form-label text-sm font-medium text-gray-700">
                        Email Address
                    </label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Enter your email"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                        >
                    </div>
                </div>

                <!-- Password Field -->
                <div class="mb-4">
                    <label for="password" class="form-label text-sm font-medium text-gray-700">
                        Password
                    </label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Enter your password"
                        >
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="glass-btn-primary w-full mb-3"
                        style="width:100%;padding:.75rem 1rem;font-size:.95rem;border-radius:var(--radius-md);">
                    Sign In
                </button>

                <!-- Forgot Password -->
                <div class="text-center">
                    <a href="/forgot-password"
                       class="text-sm"
                       style="color:var(--primary);transition:color .2s ease;"
                       onmouseover="this.style.color='var(--primary-dark)'"
                       onmouseout="this.style.color='var(--primary)'">
                        Forgot your password?
                    </a>
                </div>
            </form>

            <!-- Divider -->
            <div class="d-flex align-items-center gap-3 my-4">
                <div class="flex-1" style="height:1px;background:rgba(255,255,255,0.40);"></div>
                <span class="text-xs text-gray-400" style="white-space:nowrap;">Don't have an account?</span>
                <div class="flex-1" style="height:1px;background:rgba(255,255,255,0.40);"></div>
            </div>

            <!-- Register Link -->
            <a href="/register"
               class="d-block text-center font-semibold"
               style="width:100%;padding:.72rem 1rem;border-radius:var(--radius-md);
                      background:rgba(255,255,255,0.45);color:#2563EB;
                      border:1px solid rgba(59,130,246,0.28);font-family:var(--font-body);
                      font-weight:600;font-size:.9rem;transition:all .2s ease;text-decoration:none;"
               onmouseover="this.style.background='rgba(255,255,255,0.60)'"
               onmouseout="this.style.background='rgba(255,255,255,0.45)'">
                Create a new account
            </a>
        </div>

    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>