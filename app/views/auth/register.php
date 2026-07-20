<?php
// Registration Page View

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="d-flex align-items-center justify-content-center px-3 py-5" style="min-height:calc(100vh - 80px);">
    <div style="width:100%;max-width:440px;">

        <!-- Registration Form Card -->
        <div class="glass-card p-4 p-md-5 fade-in">
            <form method="POST" action="/register">

                <!-- Account Type Selection -->
                <div class="mb-4">
                    <label class="form-label text-sm font-medium text-gray-700 mb-3">Account Type</label>
                    <div class="row g-3">

                        <!-- Fan -->
                        <div class="col-6">
                            <label class="register-type-card w-full" style="width:100%;">
                                <input type="radio" name="user_type" value="fan" checked
                                       class="sr-only" id="type_fan"
                                       onchange="toggleBioField(); updateTypeCards()">
                                <div class="register-type-inner">
                                    <svg style="width:32px;height:32px;margin:0 auto .5rem;display:block;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="font-semibold text-sm">Fan</span>
                                </div>
                                <div class="register-type-border" id="border_fan"></div>
                            </label>
                        </div>

                        <!-- Professional -->
                        <div class="col-6">
                            <label class="register-type-card w-full" style="width:100%;">
                                <input type="radio" name="user_type" value="professional"
                                       class="sr-only" id="type_professional"
                                       onchange="toggleBioField(); updateTypeCards()">
                                <div class="register-type-inner">
                                    <svg style="width:32px;height:32px;margin:0 auto .5rem;display:block;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                    </svg>
                                    <span class="font-semibold text-sm">Professional</span>
                                </div>
                                <div class="register-type-border" id="border_professional"></div>
                            </label>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-400">Professional accounts require admin approval</p>
                </div>

                <!-- Username -->
                <div class="mb-4">
                    <label for="username" class="form-label text-sm font-medium text-gray-700">Username</label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input type="text" id="username" name="username" required
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Choose a username"
                            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>

                <!-- Full Name -->
                <div class="mb-4">
                    <label for="full_name" class="form-label text-sm font-medium text-gray-700">Full Name</label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="full_name" name="full_name" required
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Enter your full name"
                            value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="form-label text-sm font-medium text-gray-700">Email Address</label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" required
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Enter your email"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>

                <!-- Bio (professionals only) -->
                <div id="bioField" class="mb-4" style="display:none;">
                    <label for="bio" class="form-label text-sm font-medium text-gray-700">
                        Bio <span class="text-gray-400">(Optional)</span>
                    </label>
                    <textarea id="bio" name="bio" rows="3"
                        class="glass-input w-full"
                        style="padding:.7rem 1rem;"
                        placeholder="Tell us about yourself — your sport, achievements..."
                    ><?php echo isset($_POST['bio']) ? htmlspecialchars($_POST['bio']) : ''; ?></textarea>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label text-sm font-medium text-gray-700">Password</label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" required minlength="6"
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Create a password (min 6 characters)">
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="confirm_password" class="form-label text-sm font-medium text-gray-700">Confirm Password</label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;pointer-events:none;z-index:5;">
                            <svg class="w-5 h-5" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                            class="glass-input w-full"
                            style="padding:.7rem 1rem .7rem 2.6rem;"
                            placeholder="Confirm your password">
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="glass-btn-primary w-full mb-3"
                        style="width:100%;padding:.75rem 1rem;font-size:.95rem;border-radius:var(--radius-md);">
                    Create Account
                </button>
            </form>

            <!-- Divider -->
            <div class="d-flex align-items-center gap-3 my-4">
                <div class="flex-1" style="height:1px;background:rgba(255,255,255,0.40);"></div>
                <span class="text-xs text-gray-400" style="white-space:nowrap;">Already have an account?</span>
                <div class="flex-1" style="height:1px;background:rgba(255,255,255,0.40);"></div>
            </div>

            <a href="/login"
               class="d-block text-center font-semibold"
               style="width:100%;padding:.72rem 1rem;border-radius:var(--radius-md);
                      background:rgba(255,255,255,0.45);color:#2563EB;
                      border:1px solid rgba(59,130,246,0.28);font-family:var(--font-body);
                      font-weight:600;font-size:.9rem;transition:all .2s ease;text-decoration:none;"
               onmouseover="this.style.background='rgba(255,255,255,0.60)'"
               onmouseout="this.style.background='rgba(255,255,255,0.45)'">
                Sign in here
            </a>
        </div>

    </div>
</div>

<script>
    // Show/hide bio field based on account type — logic preserved
    function toggleBioField() {
        const userType = document.querySelector('input[name="user_type"]:checked').value;
        document.getElementById('bioField').style.display = userType === 'professional' ? 'block' : 'none';
    }

    // Update visual border on type cards (replaces Tailwind peer-checked behaviour)
    function updateTypeCards() {
        const checked = document.querySelector('input[name="user_type"]:checked');
        document.querySelectorAll('.register-type-border').forEach(b => b.style.display = 'none');
        document.querySelectorAll('.register-type-inner').forEach(i => i.style.color = '#4a6080');
        if (checked) {
            const borderId  = 'border_' + checked.value;
            const borderEl  = document.getElementById(borderId);
            if (borderEl) borderEl.style.display = 'block';
            const inner = checked.closest('.register-type-card').querySelector('.register-type-inner');
            if (inner) inner.style.color = 'var(--primary)';
        }
    }

    // Init on page load so Fan card shows selected state
    document.addEventListener('DOMContentLoaded', updateTypeCards);

    // Password match validation — logic preserved
    document.querySelector('form').addEventListener('submit', function(e) {
        const password        = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
        }
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>