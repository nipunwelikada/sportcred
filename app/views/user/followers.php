<?php
// Followers List Page

require_once dirname(__DIR__) . '/layouts/header.php';

$isOwnList = ($user['id'] == $currentUserId);
?>

<div style="max-width:52rem;margin:0 auto;">

    <!-- Page Header -->
    <div class="mb-4">
        <a href="/profile/<?php echo $user['id']; ?>"
           class="d-inline-flex align-items-center gap-1 text-sm mb-2"
           style="color:var(--primary);transition:color .2s ease;text-decoration:none;"
           onmouseover="this.style.color='var(--primary-dark)'"
           onmouseout="this.style.color='var(--primary)'">
            ← Back to Profile
        </a>
        <h1 style="font-family:var(--font-display);font-size:1.9rem;font-weight:800;color:#1e2a3a;margin-bottom:.3rem;">
            Followers
        </h1>
        <p class="text-gray-500 text-sm">
            <?php echo $isOwnList
                ? 'People who follow you'
                : 'People who follow ' . htmlspecialchars($user['full_name']); ?>
        </p>
    </div>

    <?php if (empty($followersList)): ?>

        <!-- Empty State -->
        <div class="glass-card p-5 text-center fade-in">
            <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="width:72px;height:72px;border-radius:50%;
                        background:rgba(203,213,225,0.25);border:1px solid rgba(203,213,225,0.40);">
                <svg style="width:32px;height:32px;" fill="none" stroke="#94a3b8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;color:#3d5168;margin-bottom:.4rem;">
                No Followers Yet
            </h3>
            <p class="text-gray-500 text-sm mb-0">
                <?php echo $isOwnList ? 'No one is following you yet' : 'This user has no followers yet'; ?>
            </p>
        </div>

    <?php else: ?>

        <div class="glass-card overflow-hidden fade-in">
            <?php foreach ($followersList as $index => $follower): ?>
                <div class="p-4"
                     style="<?php echo $index > 0 ? 'border-top:1px solid rgba(255,255,255,0.40);' : ''; ?>
                            transition:background .15s ease;"
                     onmouseover="this.style.background='rgba(255,255,255,0.38)'"
                     onmouseout="this.style.background='transparent'">

                    <div class="d-flex align-items-center justify-content-between gap-3">

                        <!-- User Info -->
                        <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1">
                            <a href="/profile/<?php echo $follower['id']; ?>" class="flex-shrink-0">
                                <img src="/uploads/profiles/<?php echo htmlspecialchars($follower['profile_image']); ?>"
                                     alt="<?php echo htmlspecialchars($follower['username']); ?>"
                                     class="rounded-full object-cover profile-image-border"
                                     style="width:56px;height:56px;"
                                     onerror="this.src='/uploads/profiles/default.png'">
                            </a>
                            <div class="min-w-0">
                                <a href="/profile/<?php echo $follower['id']; ?>"
                                   class="d-block font-semibold text-gray-800"
                                   style="font-family:var(--font-display);font-size:1rem;
                                          text-decoration:none;transition:color .2s ease;"
                                   onmouseover="this.style.color='var(--primary)'"
                                   onmouseout="this.style.color=''">
                                    <?php echo htmlspecialchars($follower['full_name']); ?>
                                </a>
                                <p class="text-sm text-gray-500 mb-1 d-flex align-items-center gap-2 flex-wrap">
                                    @<?php echo htmlspecialchars($follower['username']); ?>
                                    <?php if ($follower['user_type'] === 'professional'): ?>
                                        <span style="padding:.1rem .42rem;border-radius:4px;font-size:10px;font-weight:700;
                                                     background:rgba(59,130,246,0.12);color:#2563EB;
                                                     border:1px solid rgba(59,130,246,0.25);">
                                            PROFESSIONAL
                                        </span>
                                    <?php elseif ($follower['user_type'] === 'fan'): ?>
                                        <span style="padding:.1rem .42rem;border-radius:4px;font-size:10px;font-weight:700;
                                                     background:rgba(107,114,128,0.10);color:#4b5563;
                                                     border:1px solid rgba(107,114,128,0.20);">
                                            FAN
                                        </span>
                                    <?php endif; ?>
                                </p>
                                <?php if (!empty($follower['bio'])): ?>
                                    <p class="text-sm text-gray-500 mb-0 text-truncate"
                                       style="max-width:32ch;">
                                        <?php echo htmlspecialchars(substr($follower['bio'], 0, 100)) . (strlen($follower['bio']) > 100 ? '…' : ''); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Follow Button -->
                        <?php if ($follower['id'] != $currentUserId): ?>
                            <?php
                                $isFollowing = false;
                                if ($currentUserId && $follower['user_type'] === 'professional') {
                                    $followModel = new Follow();
                                    $isFollowing = $followModel->isFollowing($currentUserId, $follower['id']);
                                }
                            ?>
                            <?php if ($follower['user_type'] === 'professional'): ?>
                                <button onclick="toggleFollowButton(<?php echo $follower['id']; ?>, this)"
                                        class="<?php echo $isFollowing ? 'follow-btn-following' : 'glass-btn-primary'; ?> flex-shrink-0"
                                        style="padding:.45rem 1.1rem;font-size:.825rem;
                                               border-radius:var(--radius-sm);font-family:var(--font-body);
                                               font-weight:600;cursor:pointer;">
                                    <?php echo $isFollowing ? 'Following' : 'Follow'; ?>
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-3 text-center text-sm text-gray-400">
            <?php echo count($followersList); ?> followers
        </div>

    <?php endif; ?>
</div>

<script>
    // Follow toggle — logic preserved, className updated to custom.css classes
    function toggleFollowButton(userId, button) {
        const isFollowing = button.textContent.trim() === 'Following';
        const url = isFollowing ? '/user/unfollow' : '/user/follow';

        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.following) {
                    button.textContent = 'Following';
                    button.className   = 'follow-btn-following flex-shrink-0';
                } else {
                    button.textContent = 'Follow';
                    button.className   = 'glass-btn-primary flex-shrink-0';
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>