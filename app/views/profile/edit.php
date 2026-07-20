<?php
// Edit Profile Page View

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div style="max-width:48rem;margin:0 auto;">

    <!-- Page Header -->
    <div class="mb-4">
        <h1 style="font-family:var(--font-display);font-size:1.9rem;font-weight:800;color:#1e2a3a;margin-bottom:.3rem;">
            Edit Profile
        </h1>
        <p class="text-gray-500 text-sm">Update your profile information</p>
    </div>

    <!-- Edit Profile Form Card -->
    <div class="glass-card p-4 p-md-5 fade-in">
        <form method="POST" action="/profile/update" enctype="multipart/form-data">

            <!-- Hidden current image — preserved -->
            <input type="hidden" name="current_profile_image" value="<?php echo htmlspecialchars($user['profile_image']); ?>">

            <!-- Profile Picture Section -->
            <div class="mb-4">
                <label class="form-label text-sm font-medium text-gray-700">Profile Picture</label>
                <div class="d-flex align-items-center gap-4 flex-wrap">
                    <img
                        id="profilePreview"
                        src="/uploads/profiles/<?php echo htmlspecialchars($user['profile_image']); ?>"
                        alt="Profile"
                        class="rounded-full object-cover profile-image-border flex-shrink-0"
                        style="width:88px;height:88px;"
                        onerror="this.src='/uploads/profiles/default.png'">
                    <div>
                        <label class="d-inline-flex align-items-center gap-2 text-sm font-medium cursor-pointer"
                               style="padding:.5rem 1rem;border-radius:var(--radius-sm);
                                      background:rgba(255,255,255,0.55);border:1px solid rgba(203,213,225,0.60);
                                      color:#516a82;cursor:pointer;transition:all .2s ease;"
                               onmouseover="this.style.background='rgba(255,255,255,0.78)';this.style.color='var(--primary)'"
                               onmouseout="this.style.background='rgba(255,255,255,0.55)';this.style.color='#516a82'">
                            <svg style="width:18px;height:18px;flex-shrink:0;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Change Photo
                            <input type="file" name="profile_image" accept="image/*"
                                   class="hidden" onchange="previewProfileImage(this)">
                        </label>
                        <p class="text-xs text-gray-400 mt-2 mb-0">JPG, PNG or GIF (Max 5MB)</p>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);"></div>

            <!-- Username -->
            <div class="mb-4">
                <label for="username" class="form-label text-sm font-medium text-gray-700">
                    Username <span style="color:#f87171;">*</span>
                </label>
                <input type="text" id="username" name="username" required
                    value="<?php echo htmlspecialchars($user['username']); ?>"
                    class="glass-input w-full"
                    style="width:100%;padding:.7rem 1rem;"
                    placeholder="Your username">
            </div>

            <!-- Full Name -->
            <div class="mb-4">
                <label for="full_name" class="form-label text-sm font-medium text-gray-700">
                    Full Name <span style="color:#f87171;">*</span>
                </label>
                <input type="text" id="full_name" name="full_name" required
                    value="<?php echo htmlspecialchars($user['full_name']); ?>"
                    class="glass-input w-full"
                    style="width:100%;padding:.7rem 1rem;"
                    placeholder="Your full name">
            </div>

            <!-- Bio -->
            <div class="mb-4">
                <label for="bio" class="form-label text-sm font-medium text-gray-700">Bio</label>
                <textarea id="bio" name="bio" rows="4"
                    class="glass-input w-full"
                    style="width:100%;padding:.7rem 1rem;resize:none;"
                    placeholder="Tell us about yourself..."
                ><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                <p class="text-xs text-gray-400 mt-1 mb-0">Write a short bio about yourself</p>
            </div>

            <!-- Account Info (read-only) -->
            <div class="mb-4 p-3"
                 style="background:rgba(241,245,249,0.62);border:1px solid rgba(255,255,255,0.55);
                        border-radius:var(--radius-md);">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Account Information</h3>
                <div class="d-flex flex-column gap-2 text-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-gray-500">Email:</span>
                        <span class="font-medium text-gray-800"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-gray-500">Account Type:</span>
                        <span class="font-medium text-gray-800" style="text-transform:capitalize;">
                            <?php echo htmlspecialchars($user['user_type']); ?>
                        </span>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-3 mb-0">Email and account type cannot be changed</p>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex align-items-center justify-content-end gap-3">
                <a href="/profile"
                   class="font-semibold text-sm"
                   style="padding:.65rem 1.4rem;border-radius:var(--radius-sm);
                          background:rgba(255,255,255,0.42);color:#516a82;
                          border:1px solid rgba(203,213,225,0.58);text-decoration:none;
                          font-family:var(--font-body);font-weight:600;
                          transition:background .2s ease;"
                   onmouseover="this.style.background='rgba(255,255,255,0.68)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.42)'">
                    Cancel
                </a>
                <button type="submit" class="glass-btn-primary"
                        style="padding:.65rem 1.5rem;font-size:.9rem;">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    // Preview profile image before upload — logic preserved
    function previewProfileImage(input) {
        const preview = document.getElementById('profilePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>