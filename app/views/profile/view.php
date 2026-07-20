<?php
// User Profile Page View

require_once dirname(__DIR__) . '/layouts/header.php';

$isOwnProfile = ($user['id'] == $currentUserId);
$canFollow = !$isOwnProfile && $user['user_type'] === 'professional' && $user['is_approved'];
?>

<div style="max-width:52rem;margin:0 auto;">

    <!-- Profile Header Card -->
    <div class="glass-card p-4 p-md-5 mb-4 fade-in">
        <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4">

            <!-- Profile Picture -->
            <div class="flex-shrink-0">
                <img
                    src="/uploads/profiles/<?php echo htmlspecialchars($user['profile_image']); ?>"
                    alt="<?php echo htmlspecialchars($user['username']); ?>"
                    class="rounded-full object-cover profile-image-border"
                    style="width:112px;height:112px;"
                    onerror="this.src='/uploads/profiles/default.png'">
            </div>

            <!-- Profile Info -->
            <div class="flex-grow-1 text-center text-md-start">

                <!-- Name row + action button -->
                <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start justify-content-md-between mb-3 gap-3">
                    <div>
                        <h1 style="font-family:var(--font-display);font-size:1.75rem;font-weight:800;
                                   color:#1e2a3a;margin-bottom:.25rem;">
                            <?php echo htmlspecialchars($user['full_name']); ?>
                        </h1>
                        <p class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 text-gray-500 text-sm mb-0">
                            @<?php echo htmlspecialchars($user['username']); ?>

                            <?php if ($user['user_type'] === 'professional'): ?>
                                <span style="padding:.12rem .5rem;border-radius:var(--radius-pill);font-size:10px;
                                             font-weight:700;letter-spacing:.04em;
                                             background:rgba(59,130,246,0.14);color:#2563EB;
                                             border:1px solid rgba(59,130,246,0.25);">
                                    PROFESSIONAL
                                </span>
                            <?php elseif ($user['user_type'] === 'admin'): ?>
                                <span style="padding:.12rem .5rem;border-radius:var(--radius-pill);font-size:10px;
                                             font-weight:700;letter-spacing:.04em;
                                             background:rgba(147,51,234,0.12);color:#7c3aed;
                                             border:1px solid rgba(147,51,234,0.25);">
                                    ADMIN
                                </span>
                            <?php else: ?>
                                <span style="padding:.12rem .5rem;border-radius:var(--radius-pill);font-size:10px;
                                             font-weight:700;letter-spacing:.04em;
                                             background:rgba(107,114,128,0.12);color:#4b5563;
                                             border:1px solid rgba(107,114,128,0.25);">
                                    FAN
                                </span>
                            <?php endif; ?>
                        </p>
                    </div>

                    <!-- Action Button -->
                    <?php if ($isOwnProfile): ?>
                        <a href="/profile/edit"
                           class="glass-btn-primary d-inline-flex align-items-center gap-2"
                           style="padding:.5rem 1.25rem;font-size:.875rem;">
                            <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Profile
                        </a>
                    <?php elseif ($canFollow): ?>
                        <button
                            id="followButton"
                            onclick="toggleFollow(<?php echo $user['id']; ?>)"
                            class="<?php echo $isFollowing ? 'follow-btn-following' : 'glass-btn-primary'; ?>"
                            style="padding:.5rem 1.25rem;font-size:.875rem;border-radius:var(--radius-sm);
                                   font-family:var(--font-body);font-weight:600;cursor:pointer;">
                            <?php echo $isFollowing ? 'Following' : 'Follow'; ?>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Bio -->
                <?php if (!empty($user['bio'])): ?>
                    <p class="text-gray-700 mb-4" style="line-height:1.65;">
                        <?php echo nl2br(htmlspecialchars($user['bio'])); ?>
                    </p>
                <?php endif; ?>

                <!-- Stats -->
                <div class="d-flex justify-content-center justify-content-md-start gap-4 text-center">
                    <div>
                        <span class="d-block font-bold text-gray-800"
                              style="font-family:var(--font-display);font-size:1.6rem;">
                            <?php echo $user['post_count']; ?>
                        </span>
                        <span class="text-sm text-gray-500">Posts</span>
                    </div>

                    <?php if ($isOwnProfile): ?>
                        <a href="/user/<?php echo $user['id']; ?>/followers"
                           class="text-center text-decoration-none"
                           style="transition:opacity .2s ease;"
                           onmouseover="this.style.opacity='.72'"
                           onmouseout="this.style.opacity='1'">
                            <span class="d-block font-bold text-gray-800"
                                  style="font-family:var(--font-display);font-size:1.6rem;">
                                <?php echo $user['follower_count']; ?>
                            </span>
                            <span class="text-sm text-gray-500">Followers</span>
                        </a>
                        <a href="/user/<?php echo $user['id']; ?>/following"
                           class="text-center text-decoration-none"
                           style="transition:opacity .2s ease;"
                           onmouseover="this.style.opacity='.72'"
                           onmouseout="this.style.opacity='1'">
                            <span class="d-block font-bold text-gray-800"
                                  style="font-family:var(--font-display);font-size:1.6rem;">
                                <?php echo $user['following_count']; ?>
                            </span>
                            <span class="text-sm text-gray-500">Following</span>
                        </a>
                    <?php else: ?>
                        <div class="text-center">
                            <span class="d-block font-bold text-gray-800"
                                  style="font-family:var(--font-display);font-size:1.6rem;">
                                <?php echo $user['follower_count']; ?>
                            </span>
                            <span class="text-sm text-gray-500">Followers</span>
                        </div>
                        <div class="text-center">
                            <span class="d-block font-bold text-gray-800"
                                  style="font-family:var(--font-display);font-size:1.6rem;">
                                <?php echo $user['following_count']; ?>
                            </span>
                            <span class="text-sm text-gray-500">Following</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Member Since -->
                <p class="text-sm text-gray-400 mt-3 mb-0">
                    Member since <?php echo date('F Y', strtotime($user['created_at'])); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Posts Section -->
    <div class="mb-4">
        <h2 class="mb-4" style="font-family:var(--font-display);font-size:1.35rem;font-weight:700;color:#1e2a3a;">
            <?php echo $isOwnProfile ? 'Your Posts' : 'Posts by ' . htmlspecialchars($user['full_name']); ?>
        </h2>

        <div class="d-flex flex-column gap-4">
            <?php if (empty($posts)): ?>

                <!-- Empty State -->
                <div class="glass-card p-5 text-center fade-in">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:72px;height:72px;border-radius:50%;
                                background:rgba(203,213,225,0.25);border:1px solid rgba(203,213,225,0.40);">
                        <svg style="width:32px;height:32px;" fill="none" stroke="#94a3b8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                    </div>
                    <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;
                               color:#3d5168;margin-bottom:.4rem;">No Posts Yet</h3>
                    <p class="text-gray-500 text-sm mb-0">
                        <?php echo $isOwnProfile ? 'Start sharing your thoughts!' : "This user hasn't posted anything yet."; ?>
                    </p>
                </div>

            <?php else: ?>

                <!-- Display Posts -->
                <?php foreach ($posts as $post): ?>
                    <div class="glass-card p-4 p-md-5 fade-in" id="post-<?php echo $post['id']; ?>">

                        <!-- Post Header -->
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="/uploads/profiles/<?php echo htmlspecialchars($post['profile_image']); ?>"
                                     alt="<?php echo htmlspecialchars($post['username']); ?>"
                                     class="rounded-full object-cover profile-image-border flex-shrink-0"
                                     style="width:44px;height:44px;"
                                     onerror="this.src='/uploads/profiles/default.png'">
                                <div>
                                    <p class="font-semibold text-gray-800 mb-0"
                                       style="font-family:var(--font-display);font-size:.95rem;">
                                        <?php echo htmlspecialchars($post['full_name']); ?>
                                    </p>
                                    <p class="text-sm text-gray-500 mb-0 d-flex align-items-center gap-2 flex-wrap">
                                        @<?php echo htmlspecialchars($post['username']); ?>
                                        <?php if ($post['user_type'] === 'professional'): ?>
                                            <span style="padding:.1rem .42rem;border-radius:4px;font-size:10px;
                                                         font-weight:700;letter-spacing:.04em;
                                                         background:rgba(59,130,246,0.13);color:#2563EB;
                                                         border:1px solid rgba(59,130,246,0.25);">
                                                PRO
                                            </span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <!-- Post Time -->
                                <span class="text-sm text-gray-400">
                                    <?php
                                        date_default_timezone_set('America/Halifax');
                                        $postTime = strtotime($post['created_at']);
                                        $now  = time();
                                        $diff = $now - $postTime;
                                        if ($diff < 60)     echo 'Just now';
                                        elseif ($diff < 3600)   echo floor($diff / 60)   . 'm ago';
                                        elseif ($diff < 86400)  echo floor($diff / 3600) . 'h ago';
                                        elseif ($diff < 604800) echo floor($diff / 86400). 'd ago';
                                        else echo date('M j, Y', $postTime);
                                    ?>
                                </span>

                                <!-- Edit/Delete Menu (own profile only) — Alpine.js preserved -->
                                <?php if ($isOwnProfile): ?>
                                    <div class="position-relative" x-data="{ open: false }">
                                        <button @click="open = !open" type="button"
                                                class="d-flex align-items-center justify-content-center"
                                                style="width:32px;height:32px;border-radius:50%;border:none;
                                                       background:transparent;color:#94a3b8;cursor:pointer;
                                                       transition:all .2s ease;"
                                                onmouseover="this.style.background='rgba(255,255,255,0.55)';this.style.color='#4a6080'"
                                                onmouseout="this.style.background='transparent';this.style.color='#94a3b8'"
                                                aria-label="Post options">
                                            <svg style="width:18px;height:18px;" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                            </svg>
                                        </button>

                                        <div x-show="open"
                                             @click.away="open = false"
                                             x-transition:enter="transition ease-out duration-100"
                                             x-transition:enter-start="transform opacity-0 scale-95"
                                             x-transition:enter-end="transform opacity-100 scale-100"
                                             x-transition:leave="transition ease-in duration-75"
                                             x-transition:leave-start="transform opacity-100 scale-100"
                                             x-transition:leave-end="transform opacity-0 scale-95"
                                             class="position-absolute end-0 mt-2"
                                             style="width:176px;border-radius:var(--radius-md);z-index:1040;
                                                    background:rgba(255,255,255,0.88);backdrop-filter:blur(18px);
                                                    -webkit-backdrop-filter:blur(18px);
                                                    border:1px solid rgba(255,255,255,0.65);
                                                    box-shadow:0 8px 28px rgba(31,38,135,0.13);
                                                    display:none;">
                                            <a href="/post/edit/<?php echo $post['id']; ?>"
                                               class="d-flex align-items-center gap-2 px-4 py-3 text-sm text-gray-700"
                                               style="border-radius:var(--radius-md) var(--radius-md) 0 0;
                                                      text-decoration:none;transition:background .15s ease;"
                                               onmouseover="this.style.background='rgba(255,255,255,0.72)'"
                                               onmouseout="this.style.background='transparent'">
                                                <svg style="width:15px;height:15px;color:#64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Edit Post
                                            </a>
                                            <button onclick="deletePost(<?php echo $post['id']; ?>)"
                                                    class="w-full d-flex align-items-center gap-2 px-4 py-3 text-sm"
                                                    style="width:100%;border:none;background:transparent;color:#ef4444;
                                                           border-radius:0 0 var(--radius-md) var(--radius-md);
                                                           cursor:pointer;font-family:var(--font-body);
                                                           transition:background .15s ease;"
                                                    onmouseover="this.style.background='rgba(254,226,226,0.60)'"
                                                    onmouseout="this.style.background='transparent'">
                                                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Delete Post
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Post Content -->
                        <div class="mb-4">
                            <p class="text-gray-800 mb-0" style="white-space:pre-wrap;line-height:1.65;">
                                <?php echo htmlspecialchars($post['content']); ?>
                            </p>
                            <?php if (!empty($post['image'])): ?>
                                <img src="/uploads/posts/<?php echo htmlspecialchars($post['image']); ?>"
                                     alt="Post image"
                                     class="mt-3 w-full object-cover cursor-pointer"
                                     style="width:100%;max-height:400px;border-radius:var(--radius-md);
                                            object-fit:cover;transition:opacity .2s ease;"
                                     onclick="openLightbox('/uploads/posts/<?php echo htmlspecialchars($post['image']); ?>')"
                                     onmouseover="this.style.opacity='.88'"
                                     onmouseout="this.style.opacity='1'">
                            <?php endif; ?>
                        </div>

                        <!-- Post Stats -->
                        <div class="d-flex align-items-center gap-4 py-3 text-sm text-gray-400"
                             style="border-top:1px solid rgba(255,255,255,0.40);border-bottom:1px solid rgba(255,255,255,0.40);">
                            <span><?php echo $post['reaction_count']; ?> reactions</span>
                            <span><?php echo $post['comment_count']; ?> comments</span>
                        </div>

                        <!-- Post Actions -->
                        <div class="d-flex align-items-center justify-content-around pt-3">
                            <!-- Like -->
                            <button onclick="toggleReaction(<?php echo $post['id']; ?>, this)"
                                    class="d-flex align-items-center gap-2 <?php echo ($post['user_reacted'] ?? 0) ? 'text-primary' : 'text-gray-500'; ?>"
                                    style="padding:.45rem .85rem;border-radius:var(--radius-sm);border:none;
                                           background:transparent;cursor:pointer;font-family:var(--font-body);
                                           font-size:.875rem;font-weight:500;transition:all .2s ease;"
                                    onmouseover="this.style.background='rgba(255,255,255,0.50)'"
                                    onmouseout="this.style.background='transparent'">
                                <svg style="width:20px;height:20px;" fill="<?php echo ($post['user_reacted'] ?? 0) ? 'currentColor' : 'none'; ?>" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                <span class="font-medium">React</span>
                            </button>

                            <!-- Comment -->
                            <button onclick="toggleComments(<?php echo $post['id']; ?>)"
                                    class="d-flex align-items-center gap-2 text-gray-500"
                                    style="padding:.45rem .85rem;border-radius:var(--radius-sm);border:none;
                                           background:transparent;cursor:pointer;font-family:var(--font-body);
                                           font-size:.875rem;font-weight:500;transition:all .2s ease;"
                                    onmouseover="this.style.background='rgba(255,255,255,0.50)'"
                                    onmouseout="this.style.background='transparent'">
                                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span class="font-medium">Comment</span>
                            </button>
                        </div>

                        <!-- Comments Section -->
                        <div id="comments-<?php echo $post['id']; ?>" class="hidden mt-4 pt-4"
                             style="border-top:1px solid rgba(255,255,255,0.40);">
                            <div class="d-flex gap-3 mb-4">
                                <img src="/uploads/profiles/<?php echo htmlspecialchars(Session::get('profile_image', 'default.png')); ?>"
                                     alt="You"
                                     class="rounded-full object-cover profile-image-border flex-shrink-0"
                                     style="width:36px;height:36px;"
                                     onerror="this.src='/uploads/profiles/default.png'">
                                <div class="flex-grow-1">
                                    <form onsubmit="addComment(event, <?php echo $post['id']; ?>)">
                                        <input type="text"
                                               placeholder="Write a comment…"
                                               class="glass-input w-full"
                                               style="width:100%;padding:.5rem 1rem;"
                                               required>
                                        <button type="submit" class="hidden">Submit</button>
                                    </form>
                                </div>
                            </div>
                            <div id="comment-list-<?php echo $post['id']; ?>" class="d-flex flex-column gap-3">
                                <!-- Loaded via JavaScript -->
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Image Lightbox -->
<div id="imageLightbox" class="hidden position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
     style="z-index:9999;background:rgba(0,0,0,0.82);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);"
     onclick="closeLightbox()">
    <button onclick="closeLightbox()"
            class="d-flex align-items-center justify-content-center position-absolute"
            style="top:1.25rem;right:1.25rem;width:40px;height:40px;border-radius:50%;
                   background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.26);
                   backdrop-filter:blur(8px);cursor:pointer;transition:background .2s ease;"
            aria-label="Close"
            onmouseover="this.style.background='rgba(255,255,255,0.28)'"
            onmouseout="this.style.background='rgba(255,255,255,0.14)'">
        <svg style="width:18px;height:18px;" fill="none" stroke="white" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
    <div class="d-flex align-items-center justify-content-center w-100 h-100"
         style="padding:2rem;" onclick="event.stopPropagation()">
        <img id="lightboxImage" src="" alt="Full size image"
             style="max-width:min(90vw,900px);max-height:88vh;object-fit:contain;
                    border-radius:var(--radius-lg);
                    box-shadow:0 25px 60px rgba(0,0,0,0.60);
                    border:1px solid rgba(255,255,255,0.14);">
    </div>
</div>

<script>
    // Follow/unfollow toggle — logic preserved, className updated to Bootstrap-compat
    function toggleFollow(userId) {
        const button = document.getElementById('followButton');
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
                    button.className = 'follow-btn-following';
                } else {
                    button.textContent = 'Follow';
                    button.className = 'glass-btn-primary';
                }
                // Reload to update follower count — preserved
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Delete post — logic preserved
    function deletePost(postId) {
        if (!confirm('Are you sure you want to delete this post? This action cannot be undone.')) return;

        fetch('/post/delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `post_id=${postId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const postElement = document.getElementById('post-' + postId);
                postElement.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                postElement.style.opacity   = '0';
                postElement.style.transform = 'scale(0.95)';
                setTimeout(() => { postElement.remove(); location.reload(); }, 300);
            } else {
                alert(data.message || 'Failed to delete post');
            }
        })
        .catch(error => { console.error('Error:', error); alert('Failed to delete post'); });
    }

    // Lightbox — logic preserved
    function openLightbox(imageSrc) {
        document.getElementById('lightboxImage').src = imageSrc;
        document.getElementById('imageLightbox').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('imageLightbox').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLightbox();
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>