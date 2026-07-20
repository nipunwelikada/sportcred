<?php
// Search Results Page

require_once dirname(__DIR__) . '/layouts/header.php';

$currentUserId = Session::getUserId();
?>

<div style="max-width:72rem;margin:0 auto;">

    <!-- Search Header -->
    <div class="mb-4">
        <h1 style="font-family:var(--font-display);font-size:1.9rem;font-weight:800;color:#1e2a3a;margin-bottom:.3rem;">
            Search Results
        </h1>
        <?php if (!empty($query)): ?>
            <p class="text-gray-500 text-sm">
                Results for: <span class="font-semibold text-gray-700">"<?php echo htmlspecialchars($query); ?>"</span>
            </p>
        <?php endif; ?>
    </div>

    <!-- Search Filters -->
    <div class="glass-card p-3 mb-4 fade-in">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="text-sm font-medium text-gray-600 me-1">Filter by:</span>
            <a href="/search?q=<?php echo urlencode($query); ?>&type=all"
               class="<?php echo ($type === 'all') ? 'glass-btn-primary' : 'filter-btn-inactive'; ?>"
               style="text-decoration:none;">
                All
            </a>
            <a href="/search?q=<?php echo urlencode($query); ?>&type=users"
               class="<?php echo ($type === 'users') ? 'glass-btn-primary' : 'filter-btn-inactive'; ?>"
               style="text-decoration:none;">
                Users
            </a>
            <a href="/search?q=<?php echo urlencode($query); ?>&type=posts"
               class="<?php echo ($type === 'posts') ? 'glass-btn-primary' : 'filter-btn-inactive'; ?>"
               style="text-decoration:none;">
                Posts
            </a>
        </div>
    </div>

    <?php if (empty($query)): ?>

        <!-- No Query State -->
        <div class="glass-card p-5 text-center fade-in">
            <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="width:72px;height:72px;border-radius:50%;
                        background:rgba(203,213,225,0.25);border:1px solid rgba(203,213,225,0.40);">
                <svg style="width:32px;height:32px;" fill="none" stroke="#94a3b8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;color:#3d5168;margin-bottom:.4rem;">
                Start Your Search
            </h3>
            <p class="text-gray-500 text-sm mb-0">Enter a search term in the search bar above</p>
        </div>

    <?php elseif (empty($users) && empty($posts)): ?>

        <!-- No Results -->
        <div class="glass-card p-5 text-center fade-in">
            <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="width:72px;height:72px;border-radius:50%;
                        background:rgba(203,213,225,0.25);border:1px solid rgba(203,213,225,0.40);">
                <svg style="width:32px;height:32px;" fill="none" stroke="#94a3b8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;color:#3d5168;margin-bottom:.4rem;">
                No Results Found
            </h3>
            <p class="text-gray-500 text-sm mb-0">Try different keywords or search terms</p>
        </div>

    <?php else: ?>

        <!-- Users Results -->
        <?php if (!empty($users) && ($type === 'all' || $type === 'users')): ?>
            <div class="mb-5">
                <h2 class="mb-3" style="font-family:var(--font-display);font-size:1.3rem;font-weight:700;color:#1e2a3a;">
                    Users (<?php echo count($users); ?>)
                </h2>
                <div class="row g-3 g-md-4">
                    <?php foreach ($users as $user): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="glass-card card-hover p-4 h-100 d-flex flex-column fade-in">

                                <!-- User info row -->
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <a href="/profile/<?php echo $user['id']; ?>" class="flex-shrink-0">
                                        <img src="/uploads/profiles/<?php echo htmlspecialchars($user['profile_image']); ?>"
                                             alt="<?php echo htmlspecialchars($user['username']); ?>"
                                             class="rounded-full object-cover profile-image-border"
                                             style="width:56px;height:56px;"
                                             onerror="this.src='/uploads/profiles/default.png'">
                                    </a>
                                    <div class="min-w-0 flex-grow-1">
                                        <a href="/profile/<?php echo $user['id']; ?>"
                                           class="d-block font-semibold text-gray-800 text-truncate"
                                           style="font-family:var(--font-display);font-size:.95rem;
                                                  text-decoration:none;transition:color .2s ease;"
                                           onmouseover="this.style.color='var(--primary)'"
                                           onmouseout="this.style.color=''">
                                            <?php echo htmlspecialchars($user['full_name']); ?>
                                        </a>
                                        <p class="text-sm text-gray-500 text-truncate mb-1">
                                            @<?php echo htmlspecialchars($user['username']); ?>
                                        </p>
                                        <span style="padding:.1rem .45rem;border-radius:4px;font-size:10px;font-weight:700;
                                                     letter-spacing:.03em;
                                                     <?php echo $user['user_type'] === 'professional'
                                                         ? 'background:rgba(59,130,246,0.12);color:#2563EB;border:1px solid rgba(59,130,246,0.25);'
                                                         : 'background:rgba(107,114,128,0.10);color:#4b5563;border:1px solid rgba(107,114,128,0.20);'; ?>">
                                            <?php echo ucfirst($user['user_type']); ?>
                                        </span>
                                    </div>
                                </div>

                                <?php if (!empty($user['bio'])): ?>
                                    <p class="text-sm text-gray-600 mb-3 flex-grow-1"
                                       style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                        <?php echo htmlspecialchars(substr($user['bio'], 0, 100)) . (strlen($user['bio']) > 100 ? '…' : ''); ?>
                                    </p>
                                <?php else: ?>
                                    <div class="flex-grow-1"></div>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between text-xs text-gray-400 mb-3">
                                    <span><?php echo $user['follower_count']; ?> followers</span>
                                    <span><?php echo $user['post_count']; ?> posts</span>
                                </div>

                                <?php if ($user['id'] != $currentUserId): ?>
                                    <a href="/profile/<?php echo $user['id']; ?>"
                                       class="glass-btn-primary d-block text-center"
                                       style="width:100%;padding:.45rem .75rem;font-size:.825rem;text-decoration:none;">
                                        View Profile
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Posts Results -->
        <?php if (!empty($posts) && ($type === 'all' || $type === 'posts')): ?>
            <div>
                <h2 class="mb-3" style="font-family:var(--font-display);font-size:1.3rem;font-weight:700;color:#1e2a3a;">
                    Posts (<?php echo count($posts); ?>)
                </h2>
                <div class="d-flex flex-column gap-4">
                    <?php foreach ($posts as $post): ?>
                        <div class="glass-card p-4 p-md-5 fade-in" id="post-<?php echo $post['id']; ?>">

                            <!-- Post Header -->
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center gap-3">
                                    <a href="/profile/<?php echo $post['user_id']; ?>" class="flex-shrink-0">
                                        <img src="/uploads/profiles/<?php echo htmlspecialchars($post['profile_image']); ?>"
                                             alt="<?php echo htmlspecialchars($post['username']); ?>"
                                             class="rounded-full object-cover profile-image-border"
                                             style="width:44px;height:44px;"
                                             onerror="this.src='/uploads/profiles/default.png'">
                                    </a>
                                    <div>
                                        <a href="/profile/<?php echo $post['user_id']; ?>"
                                           class="d-block font-semibold text-gray-800"
                                           style="font-family:var(--font-display);font-size:.95rem;
                                                  text-decoration:none;transition:color .2s ease;"
                                           onmouseover="this.style.color='var(--primary)'"
                                           onmouseout="this.style.color=''">
                                            <?php echo htmlspecialchars($post['full_name']); ?>
                                        </a>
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
                                <div id="comment-list-<?php echo $post['id']; ?>" class="d-flex flex-column gap-3"></div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    <?php endif; ?>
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