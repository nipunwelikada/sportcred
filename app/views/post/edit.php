<?php
// Edit Post Page

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div style="max-width:48rem;margin:0 auto;">

    <!-- Page Header -->
    <div class="mb-4">
        <a href="/home"
           class="d-inline-flex align-items-center gap-1 text-sm mb-2"
           style="color:var(--primary);transition:color .2s ease;text-decoration:none;"
           onmouseover="this.style.color='var(--primary-dark)'"
           onmouseout="this.style.color='var(--primary)'">
            ← Back to Feed
        </a>
        <h1 style="font-family:var(--font-display);font-size:1.9rem;font-weight:800;color:#1e2a3a;margin-bottom:0;">
            Edit Post
        </h1>
    </div>

    <!-- Edit Post Form Card -->
    <div class="glass-card p-4 p-md-5 fade-in">
        <form method="POST" action="/post/update" enctype="multipart/form-data">

            <!-- Hidden Post ID — preserved -->
            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">

            <!-- Post Content -->
            <div class="mb-4">
                <label for="content" class="form-label text-sm font-medium text-gray-700">
                    Post Content
                </label>
                <textarea
                    name="content"
                    id="content"
                    rows="6"
                    required
                    class="glass-input w-full"
                    style="width:100%;padding:.7rem 1rem;resize:none;"
                    placeholder="What's on your mind?"
                ><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>

            <!-- Current Image -->
            <?php if (!empty($post['image'])): ?>
                <div class="mb-4">
                    <label class="form-label text-sm font-medium text-gray-700">Current Image</label>
                    <div class="d-inline-block">
                        <img
                            src="/uploads/posts/<?php echo htmlspecialchars($post['image']); ?>"
                            alt="Current post image"
                            style="max-height:192px;border-radius:var(--radius-md);
                                   border:2px solid rgba(255,255,255,0.60);">
                        <label class="d-flex align-items-center gap-2 mt-3 text-sm text-gray-600 cursor-pointer select-none"
                               style="cursor:pointer;">
                            <input
                                type="checkbox"
                                name="remove_image"
                                value="1"
                                style="width:15px;height:15px;border-radius:4px;cursor:pointer;">
                            Remove this image
                        </label>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Upload New Image -->
            <div class="mb-4">
                <label class="form-label text-sm font-medium text-gray-700">
                    <?php echo !empty($post['image']) ? 'Replace Image' : 'Add Image'; ?>
                </label>
                <div class="d-flex align-items-center gap-4 flex-wrap">
                    <label class="d-flex align-items-center gap-2 text-sm font-medium cursor-pointer"
                           style="color:#64748b;transition:color .2s ease;cursor:pointer;"
                           onmouseover="this.style.color='var(--primary)'"
                           onmouseout="this.style.color='#64748b'">
                        <svg style="width:22px;height:22px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Choose New Image
                        <input type="file" name="image" accept="image/*"
                               class="hidden" onchange="previewNewImage(this)">
                    </label>

                    <!-- New Image Preview -->
                    <div id="newImagePreview" class="hidden">
                        <img src="" alt="Preview"
                             class="object-cover"
                             style="width:80px;height:80px;border-radius:var(--radius-sm);
                                    border:2px solid rgba(255,255,255,0.60);">
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);"></div>

            <!-- Action Buttons -->
            <div class="d-flex align-items-center justify-content-end gap-3">
                <a href="/home"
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
                    Update Post
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    // Image preview — logic preserved
    function previewNewImage(input) {
        const preview = document.getElementById('newImagePreview');
        const img     = preview.querySelector('img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>