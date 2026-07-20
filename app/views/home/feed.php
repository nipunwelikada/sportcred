<?php
// Main Feed Page - Display posts from followed professionals

require_once dirname(__DIR__) . '/layouts/header.php';

$userId = Session::getUserId();
$userType = Session::getUserType();
?>

<div style="max-width:52rem;margin:0 auto;">

    <!-- Create Post Section -->
    <div class="glass-card mb-4 overflow-hidden fade-in">

        <!-- Card Header -->
        <div class="px-4 px-md-5 pt-4 pb-3" style="border-bottom:1px solid rgba(255,255,255,0.35);">
            <div class="d-flex align-items-center gap-3">
                <!-- Current user avatar -->
                <div class="position-relative flex-shrink-0" style="width:40px;height:40px;">
                    <?php
                        $cpUser = isset($headerUser) ? $headerUser : null;
                        if ($cpUser && !empty($cpUser['profile_image']) && $cpUser['profile_image'] !== 'default.png'):
                    ?>
                        <img src="/uploads/profiles/<?php echo htmlspecialchars($cpUser['profile_image']); ?>"
                             class="rounded-full object-cover profile-image-border"
                             style="width:40px;height:40px;"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="rounded-full d-flex align-items-center justify-content-center text-white font-bold select-none position-absolute inset-0"
                             style="display:none!important;width:40px;height:40px;font-size:14px;
                                    background:linear-gradient(135deg,#60a5fa,#6366f1);
                                    box-shadow:0 0 0 2px rgba(255,255,255,0.65);">
                            <?php echo strtoupper(substr(Session::get('username','U'),0,1)); ?>
                        </div>
                    <?php else: ?>
                        <div class="rounded-full d-flex align-items-center justify-content-center text-white font-bold select-none"
                             style="width:40px;height:40px;font-size:14px;
                                    background:linear-gradient(135deg,#60a5fa,#6366f1);
                                    box-shadow:0 0 0 2px rgba(255,255,255,0.65);">
                            <?php echo strtoupper(substr(Session::get('username','U'),0,1)); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-0">Share something with your followers…</p>
            </div>
        </div>

        <!-- Form Body -->
        <form method="POST" action="/post/create" enctype="multipart/form-data" id="createPostForm">
            <div class="px-4 px-md-5 pt-4">
                <textarea
                    name="content"
                    id="postContent"
                    rows="3"
                    required
                    class="glass-input w-full"
                    style="width:100%;padding:.7rem 1rem;resize:none;"
                    placeholder="What's on your mind?"
                ></textarea>
            </div>

            <!-- Image Preview -->
            <div id="imagePreview" class="hidden px-4 px-md-5 pt-3">
                <div class="position-relative d-inline-block">
                    <img src="" alt="Preview"
                         class="object-cover rounded-xl"
                         style="width:96px;height:96px;border:2px solid rgba(255,255,255,0.45);">
                    <button type="button" onclick="removeImage()"
                            class="d-flex align-items-center justify-content-center text-white position-absolute"
                            style="top:-8px;right:-8px;width:22px;height:22px;border-radius:50%;
                                   background:rgba(239,68,68,0.85);border:none;font-size:10px;
                                   font-weight:700;cursor:pointer;line-height:1;">✕</button>
                </div>
            </div>

            <!-- Action Bar -->
            <div class="px-4 px-md-5 py-3 d-flex align-items-center justify-content-between"
                 style="border-top:1px solid rgba(255,255,255,0.35);margin-top:12px;">
                <label class="d-flex align-items-center gap-2 cursor-pointer"
                       style="padding:.45rem .75rem;border-radius:var(--radius-sm);
                              transition:background .2s ease;cursor:pointer;"
                       onmouseover="this.style.background='rgba(255,255,255,0.32)'"
                       onmouseout="this.style.background='transparent'">
                    <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-sm font-medium" style="color:#2563EB;">Add Photo</span>
                    <input type="file" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                </label>

                <button type="submit" class="glass-btn-primary"
                        style="padding:.48rem 1.6rem;font-size:.875rem;">
                    Post
                </button>
            </div>
        </form>
    </div>

    <!-- Posts Feed -->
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
                <h3 style="font-family:var(--font-display);font-size:1.15rem;font-weight:700;color:#3d5168;margin-bottom:.4rem;">
                    No Posts Yet
                </h3>

                <?php if ($userType === 'fan' || $userType === 'professional'): ?>
                    <p class="text-gray-500 text-sm mb-4">
                        <?php if ($userType === 'fan'): ?>
                            Follow professionals to see their posts in your feed
                        <?php else: ?>
                            Follow other professionals to see their posts, or create your first post!
                        <?php endif; ?>
                    </p>

                    <?php if (isset($professionals) && !empty($professionals)): ?>
                        <div class="mt-3 text-start">
                            <h4 class="font-semibold text-gray-700 mb-3" style="font-family:var(--font-display);">
                                Suggested Professionals:
                            </h4>
                            <div class="row g-3">
                                <?php foreach ($professionals as $pro): ?>
                                    <div class="col-12 col-sm-6">
                                        <div class="p-3 h-100"
                                             style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.30);
                                                    border-radius:var(--radius-md);transition:box-shadow .2s ease;"
                                             onmouseover="this.style.boxShadow='0 4px 20px rgba(31,38,135,0.10)'"
                                             onmouseout="this.style.boxShadow='none'">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <img src="/uploads/profiles/<?php echo htmlspecialchars($pro['profile_image']); ?>"
                                                     alt="<?php echo htmlspecialchars($pro['username']); ?>"
                                                     class="rounded-full object-cover profile-image-border flex-shrink-0"
                                                     style="width:44px;height:44px;"
                                                     onerror="this.src='/uploads/profiles/default.png'">
                                                <div class="min-w-0">
                                                    <h5 class="font-semibold text-gray-800 mb-0"
                                                        style="font-size:.9rem;font-family:var(--font-display);">
                                                        <?php echo htmlspecialchars($pro['full_name']); ?>
                                                    </h5>
                                                    <p class="text-sm text-gray-500 mb-0">
                                                        @<?php echo htmlspecialchars($pro['username']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <?php if (!empty($pro['bio'])): ?>
                                                <p class="text-sm text-gray-600 mb-3">
                                                    <?php echo htmlspecialchars(substr($pro['bio'], 0, 80)) . (strlen($pro['bio']) > 80 ? '…' : ''); ?>
                                                </p>
                                            <?php endif; ?>
                                            <button onclick="followUser(<?php echo $pro['id']; ?>, this)"
                                                    class="glass-btn-primary w-full"
                                                    style="width:100%;padding:.42rem .75rem;font-size:.825rem;">
                                                Follow
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <p class="text-gray-500 text-sm mb-0">Be the first to create a post!</p>
                <?php endif; ?>
            </div>

        <?php else: ?>

            <!-- Display Posts -->
            <?php foreach ($posts as $post): ?>
                <div class="glass-card p-4 p-md-5 fade-in" id="post-<?php echo $post['id']; ?>">

                    <!-- Post Header -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <a href="/profile/<?php echo $post['user_id']; ?>" class="flex-shrink-0">
                                <img src="/uploads/profiles/<?php echo htmlspecialchars($post['profile_image']); ?>"
                                     alt="<?php echo htmlspecialchars($post['username']); ?>"
                                     class="rounded-full object-cover profile-image-border"
                                     style="width:46px;height:46px;"
                                     onerror="this.src='/uploads/profiles/default.png'">
                            </a>
                            <div>
                                <a href="/profile/<?php echo $post['user_id']; ?>"
                                   class="font-semibold text-gray-800 d-block"
                                   style="font-family:var(--font-display);font-size:.95rem;
                                          transition:color .2s ease;"
                                   onmouseover="this.style.color='var(--primary)'"
                                   onmouseout="this.style.color=''">
                                    <?php echo htmlspecialchars($post['full_name']); ?>
                                </a>
                                <p class="text-sm text-gray-500 mb-0 d-flex align-items-center gap-2 flex-wrap">
                                    @<?php echo htmlspecialchars($post['username']); ?>
                                    <?php if ($post['user_type'] === 'professional'): ?>
                                        <span class="d-inline-flex align-items-center"
                                              style="padding:.1rem .45rem;border-radius:4px;font-size:10px;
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

                            <!-- Edit/Delete Menu (post owner only) — Alpine.js preserved -->
                            <?php if ($post['user_id'] == $userId): ?>
                                <div class="position-relative" x-data="{ open: false }">
                                    <button @click="open = !open"
                                            class="d-flex align-items-center justify-content-center"
                                            style="width:32px;height:32px;border-radius:50%;border:none;
                                                   background:transparent;color:#94a3b8;cursor:pointer;
                                                   transition:all .2s ease;"
                                            onmouseover="this.style.background='rgba(255,255,255,0.55)';this.style.color='#4a6080'"
                                            onmouseout="this.style.background='transparent';this.style.color='#94a3b8'">
                                        <svg style="width:18px;height:18px;" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                        </svg>
                                    </button>

                                    <div x-show="open"
                                         @click.away="open = false"
                                         x-transition
                                         class="position-absolute end-0 mt-2"
                                         style="width:176px;border-radius:var(--radius-md);z-index:1040;
                                                background:rgba(255,255,255,0.72);backdrop-filter:blur(20px);
                                                -webkit-backdrop-filter:blur(20px);
                                                border:1px solid rgba(255,255,255,0.60);
                                                box-shadow:0 8px 28px rgba(31,38,135,0.13);
                                                display:none;">
                                        <a href="/post/edit/<?php echo $post['id']; ?>"
                                           class="d-flex align-items-center gap-2 px-4 py-3 text-sm text-gray-700"
                                           style="border-radius:var(--radius-md) var(--radius-md) 0 0;
                                                  transition:background .15s ease;text-decoration:none;"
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
                                                       cursor:pointer;transition:background .15s ease;
                                                       font-family:var(--font-body);"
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
                                 style="width:100%;max-height:420px;border-radius:var(--radius-md);
                                        object-fit:cover;transition:opacity .2s ease;"
                                 onclick="openLightbox('/uploads/posts/<?php echo htmlspecialchars($post['image']); ?>')"
                                 onmouseover="this.style.opacity='.88'"
                                 onmouseout="this.style.opacity='1'">
                        <?php endif; ?>
                    </div>

                    <!-- Post Stats -->
                    <div class="d-flex align-items-center gap-4 py-3 text-sm text-gray-400"
                         style="border-top:1px solid rgba(255,255,255,0.35);border-bottom:1px solid rgba(255,255,255,0.35);">
                        <span><?php echo $post['reaction_count']; ?> reactions</span>
                        <span><?php echo $post['comment_count']; ?> comments</span>
                    </div>

                    <!-- Post Actions -->
                    <div class="d-flex align-items-center justify-content-around pt-3">

                        <!-- Like Button -->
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

                        <!-- Comment Button -->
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
                         style="border-top:1px solid rgba(255,255,255,0.35);">

                        <!-- Comment Input -->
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

                        <!-- Comments List -->
                        <div id="comment-list-<?php echo $post['id']; ?>" class="d-flex flex-column gap-3">
                            <!-- Loaded via JavaScript -->
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>
</div>

<!-- Image Lightbox Modal -->
<div id="imageLightbox" class="hidden position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
     style="z-index:9999;background:rgba(0,0,0,0.80);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);"
     onclick="closeLightbox()">

    <!-- Close Button -->
    <button onclick="closeLightbox()"
            class="d-flex align-items-center justify-content-center position-absolute"
            style="top:1.25rem;right:1.25rem;z-index:10;width:40px;height:40px;border-radius:50%;
                   background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.26);
                   backdrop-filter:blur(8px);cursor:pointer;transition:background .2s ease;"
            aria-label="Close"
            onmouseover="this.style.background='rgba(255,255,255,0.28)'"
            onmouseout="this.style.background='rgba(255,255,255,0.14)'">
        <svg style="width:18px;height:18px;" fill="none" stroke="white" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Image Container -->
    <div class="d-flex align-items-center justify-content-center w-100 h-100"
         style="padding:2rem;"
         onclick="event.stopPropagation()">
        <img id="lightboxImage" src="" alt="Full size image"
             style="max-width:min(90vw,900px);max-height:85vh;object-fit:contain;
                    border-radius:var(--radius-lg);
                    box-shadow:0 25px 60px rgba(0,0,0,0.60);
                    border:1px solid rgba(255,255,255,0.15);">
    </div>

    <!-- Hint -->
    <p class="position-absolute text-white bottom-0 start-50 translate-middle-x mb-3"
       style="font-size:11px;opacity:.38;pointer-events:none;">
        Click outside or press Esc to close
    </p>
</div>

<script>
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
                postElement.style.transition = 'opacity 0.3s';
                postElement.style.opacity = '0';
                setTimeout(() => postElement.remove(), 300);
            } else {
                alert(data.message || 'Failed to delete post');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to delete post');
        });
    }

    // Image preview for create post — logic preserved
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const img = preview.querySelector('img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        document.querySelector('input[type="file"]').value = '';
        document.getElementById('imagePreview').classList.add('hidden');
    }

    // Lightbox — logic preserved
    function openLightbox(imageSrc) {
        const lightbox   = document.getElementById('imageLightbox');
        const lightboxImg = document.getElementById('lightboxImage');
        lightboxImg.src  = imageSrc;
        lightbox.classList.remove('hidden');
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