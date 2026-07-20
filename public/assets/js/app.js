// Main JavaScript File for SportCred

// ==================== TOAST NOTIFICATIONS ====================

function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = `
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: .6rem;
            pointer-events: none;
        `;
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const isSuccess = type === 'success';
    const isError   = type === 'error';

    toast.style.cssText = `
        display: flex;
        align-items: center;
        gap: .65rem;
        padding: .75rem 1.1rem;
        border-radius: 12px;
        font-family: var(--font-body, 'DM Sans', sans-serif);
        font-size: .875rem;
        font-weight: 500;
        color: ${isError ? '#b91c1c' : isSuccess ? '#166534' : '#1e3a5f'};
        background: ${isError ? 'rgba(254,226,226,0.96)' : isSuccess ? 'rgba(220,252,231,0.96)' : 'rgba(219,234,254,0.96)'};
        border: 1px solid ${isError ? 'rgba(252,165,165,0.60)' : isSuccess ? 'rgba(134,239,172,0.60)' : 'rgba(147,197,253,0.60)'};
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.10);
        pointer-events: all;
        max-width: 320px;
        opacity: 0;
        transform: translateY(12px) scale(0.97);
        transition: opacity .25s ease, transform .25s ease;
    `;

    const icon = isError
        ? `<svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>`
        : isSuccess
        ? `<svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`
        : `<svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;

    toast.innerHTML = icon + `<span>${escapeHtml(message)}</span>`;
    container.appendChild(toast);

    // Animate in
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            toast.style.opacity  = '1';
            toast.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Animate out and remove
    setTimeout(() => {
        toast.style.opacity   = '0';
        toast.style.transform = 'translateY(8px) scale(0.97)';
        setTimeout(() => toast.remove(), 280);
    }, 3500);
}

// ==================== UTILITY FUNCTIONS ====================

function timeAgo(timestamp) {
    const now     = new Date();
    const past    = new Date(timestamp);
    const seconds = Math.floor((now - past) / 1000);

    if (seconds < 60)     return 'Just now';
    if (seconds < 3600)   return Math.floor(seconds / 60)   + 'm ago';
    if (seconds < 86400)  return Math.floor(seconds / 3600) + 'h ago';
    if (seconds < 604800) return Math.floor(seconds / 86400)+ 'd ago';
    return past.toLocaleDateString();
}

function escapeHtml(text) {
    if (typeof text !== 'string') text = String(text ?? '');
    return text.replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));
}

// ==================== POST INTERACTIONS ====================

// Toggle reaction — optimistic update
function toggleReaction(postId, button) {
    const svg          = button.querySelector('svg');
    const isReacted    = button.classList.contains('text-primary');
    const postEl       = document.getElementById('post-' + postId);
    const statsEl      = postEl ? postEl.querySelector('[data-reactions]') : null;
    const currentCount = statsEl ? parseInt(statsEl.dataset.reactions, 10) : 0;

    // Optimistic UI
    if (isReacted) {
        button.classList.remove('text-primary');
        svg.setAttribute('fill', 'none');
        if (statsEl) {
            const next = Math.max(0, currentCount - 1);
            statsEl.textContent  = next + ' reactions';
            statsEl.dataset.reactions = next;
        }
    } else {
        button.classList.add('text-primary');
        svg.setAttribute('fill', 'currentColor');
        if (statsEl) {
            const next = currentCount + 1;
            statsEl.textContent  = next + ' reactions';
            statsEl.dataset.reactions = next;
        }
    }

    fetch('/post/react', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `post_id=${postId}`
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) {
            // Revert optimistic update
            if (isReacted) {
                button.classList.add('text-primary');
                svg.setAttribute('fill', 'currentColor');
            } else {
                button.classList.remove('text-primary');
                svg.setAttribute('fill', 'none');
            }
            if (statsEl) {
                statsEl.textContent       = currentCount + ' reactions';
                statsEl.dataset.reactions = currentCount;
            }
            showToast(data.message || 'Failed to toggle reaction', 'error');
        } else {
            // Sync server count
            if (statsEl) {
                statsEl.textContent       = data.reaction_count + ' reactions';
                statsEl.dataset.reactions = data.reaction_count;
            }
        }
    })
    .catch(() => {
        // Revert on network error
        if (isReacted) {
            button.classList.add('text-primary');
            svg.setAttribute('fill', 'currentColor');
        } else {
            button.classList.remove('text-primary');
            svg.setAttribute('fill', 'none');
        }
        if (statsEl) {
            statsEl.textContent       = currentCount + ' reactions';
            statsEl.dataset.reactions = currentCount;
        }
        showToast('Network error. Please try again.', 'error');
    });
}

// Toggle comments section
function toggleComments(postId) {
    const section     = document.getElementById('comments-' + postId);
    const commentList = document.getElementById('comment-list-' + postId);

    if (section.classList.contains('hidden')) {
        section.classList.remove('hidden');
        if (commentList.children.length === 0) {
            loadComments(postId);
        }
    } else {
        section.classList.add('hidden');
    }
}

// Skeleton loader for comments
function showCommentSkeleton(postId) {
    const commentList = document.getElementById('comment-list-' + postId);
    commentList.innerHTML = [1,2,3].map(() => `
        <div class="d-flex gap-3 align-items-start">
            <div style="width:32px;height:32px;border-radius:50%;flex-shrink:0;
                        background:rgba(203,213,225,0.45);animation:pulse 1.4s ease infinite;"></div>
            <div style="flex:1;">
                <div style="height:14px;border-radius:6px;margin-bottom:6px;width:35%;
                            background:rgba(203,213,225,0.45);animation:pulse 1.4s ease infinite;"></div>
                <div style="height:12px;border-radius:6px;width:80%;
                            background:rgba(203,213,225,0.35);animation:pulse 1.4s ease infinite;"></div>
            </div>
        </div>
    `).join('');
}

// Load comments
function loadComments(postId) {
    showCommentSkeleton(postId);

    fetch(`/post/comments?post_id=${postId}`)
    .then(r => r.json())
    .then(data => {
        if (data.success) displayComments(postId, data.comments);
    })
    .catch(() => {
        document.getElementById('comment-list-' + postId).innerHTML =
            '<p class="text-sm text-gray-500 text-center py-3">Failed to load comments</p>';
    });
}

// Display comments
function displayComments(postId, comments) {
    const commentList = document.getElementById('comment-list-' + postId);

    if (!comments || comments.length === 0) {
        commentList.innerHTML = '<p class="text-sm text-gray-500 text-center py-3">No comments yet. Be the first!</p>';
        return;
    }

    commentList.innerHTML = comments.map(c => `
        <div class="d-flex gap-3 align-items-start">
            <a href="/profile/${c.user_id}" class="flex-shrink-0">
                <img src="/uploads/profiles/${escapeHtml(c.profile_image || 'default.png')}"
                     alt="${escapeHtml(c.username)}"
                     style="width:32px;height:32px;border-radius:50%;object-fit:cover;
                            border:2px solid rgba(255,255,255,0.55);"
                     onerror="this.src='/uploads/profiles/default.png'">
            </a>
            <div style="flex:1;">
                <div style="background:rgba(255,255,255,0.52);border:1px solid rgba(255,255,255,0.60);
                            border-radius:var(--radius-md,10px);padding:.55rem .85rem;">
                    <a href="/profile/${c.user_id}"
                       style="font-family:var(--font-display,'Outfit',sans-serif);font-size:.825rem;
                              font-weight:700;color:#1e2a3a;text-decoration:none;transition:color .2s ease;"
                       onmouseover="this.style.color='var(--primary,#2563EB)'"
                       onmouseout="this.style.color='#1e2a3a'">
                        ${escapeHtml(c.full_name)}
                    </a>
                    <p style="font-size:.85rem;color:#374151;margin:.2rem 0 0;line-height:1.55;">
                        ${escapeHtml(c.content)}
                    </p>
                </div>
                <p style="font-size:.72rem;color:#94a3b8;margin:.3rem 0 0 .5rem;">${timeAgo(c.created_at)}</p>
            </div>
        </div>
    `).join('');
}

// Add comment
function addComment(event, postId) {
    event.preventDefault();

    const form    = event.target;
    const input   = form.querySelector('input[type="text"]');
    const content = input.value.trim();
    if (!content) return;

    const submitBtn = form.querySelector('button[type="submit"]');
    input.disabled  = true;
    if (submitBtn) submitBtn.disabled = true;

    // Optimistic: append comment immediately
    const commentList = document.getElementById('comment-list-' + postId);
    const tempId      = 'temp-comment-' + Date.now();
    const tempEl      = document.createElement('div');
    tempEl.id         = tempId;
    tempEl.style.opacity = '0.6';
    tempEl.innerHTML  = `
        <div class="d-flex gap-3 align-items-start">
            <div style="width:32px;height:32px;border-radius:50%;flex-shrink:0;
                        background:rgba(203,213,225,0.45);animation:pulse 1.4s ease infinite;"></div>
            <div style="flex:1;">
                <div style="background:rgba(255,255,255,0.52);border:1px solid rgba(255,255,255,0.60);
                            border-radius:var(--radius-md,10px);padding:.55rem .85rem;">
                    <p style="font-size:.85rem;color:#374151;margin:0;line-height:1.55;">${escapeHtml(content)}</p>
                </div>
            </div>
        </div>
    `;

    // Remove "no comments" placeholder if present
    const placeholder = commentList.querySelector('p');
    if (placeholder) placeholder.remove();
    commentList.appendChild(tempEl);

    fetch('/post/comment', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `post_id=${postId}&content=${encodeURIComponent(content)}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            displayComments(postId, data.comments);

            // Update comment count stat
            const postEl      = document.getElementById('post-' + postId);
            const countEl     = postEl ? postEl.querySelector('[data-comments]') : null;
            if (countEl) {
                countEl.textContent  = data.comment_count + ' comments';
                countEl.dataset.comments = data.comment_count;
            }
        } else {
            tempEl.remove();
            showToast(data.message || 'Failed to add comment', 'error');
        }
    })
    .catch(() => {
        tempEl.remove();
        showToast('Network error. Please try again.', 'error');
    })
    .finally(() => {
        input.disabled  = false;
        if (submitBtn) submitBtn.disabled = false;
        input.focus();
    });
}

// ==================== USER INTERACTIONS ====================

// Follow user (used from feed suggested professionals)
function followUser(userId, button) {
    const originalText = button.textContent.trim();
    button.disabled    = true;
    button.innerHTML   = '<div class="spinner" style="width:16px;height:16px;margin:0 auto;"></div>';

    fetch('/user/follow', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `user_id=${userId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            button.textContent = 'Following';
            button.className   = button.className.replace('glass-btn-primary', '') + ' follow-btn-following';
            button.onclick     = function() { unfollowUser(userId, this); };
            showToast('You are now following this professional!');
        } else {
            button.textContent = originalText;
            showToast(data.message || 'Failed to follow user', 'error');
        }
        button.disabled = false;
    })
    .catch(() => {
        button.textContent = originalText;
        button.disabled    = false;
        showToast('Network error. Please try again.', 'error');
    });
}

// Unfollow user
function unfollowUser(userId, button) {
    const originalText = button.textContent.trim();
    button.disabled    = true;
    button.innerHTML   = '<div class="spinner" style="width:16px;height:16px;margin:0 auto;"></div>';

    fetch('/user/unfollow', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `user_id=${userId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            button.textContent = 'Follow';
            button.className   = button.className.replace('follow-btn-following', '') + ' glass-btn-primary';
            button.onclick     = function() { followUser(userId, this); };
            showToast('Unfollowed successfully.', 'info');
        } else {
            button.textContent = originalText;
            showToast(data.message || 'Failed to unfollow user', 'error');
        }
        button.disabled = false;
    })
    .catch(() => {
        button.textContent = originalText;
        button.disabled    = false;
        showToast('Network error. Please try again.', 'error');
    });
}

// ==================== IMAGE PREVIEW ====================

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const img     = preview ? preview.querySelector('img') : null;

    if (input.files && input.files[0] && img) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    const fileInput = document.querySelector('input[type="file"][name="image"]');
    if (fileInput) fileInput.value = '';
    const preview = document.getElementById('imagePreview');
    if (preview) preview.classList.add('hidden');
}

// ==================== CHARACTER COUNTER ====================

function initCharCounter() {
    const textarea = document.querySelector('textarea[name="content"]');
    if (!textarea) return;

    const MAX     = 500;
    const counter = document.createElement('p');
    counter.style.cssText = 'font-size:.72rem;text-align:right;margin:.3rem 0 0;transition:color .2s ease;';
    counter.style.color   = '#94a3b8';
    counter.textContent   = `${MAX} remaining`;
    textarea.parentNode.insertBefore(counter, textarea.nextSibling);

    textarea.addEventListener('input', function() {
        const remaining = MAX - this.value.length;
        counter.textContent = remaining >= 0
            ? `${remaining} remaining`
            : `${Math.abs(remaining)} over limit`;
        counter.style.color = remaining < 0 ? '#ef4444' : remaining < 50 ? '#f59e0b' : '#94a3b8';

        // Disable submit if over limit
        const submitBtn = textarea.closest('form')?.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = remaining < 0;
    });
}

// ==================== AUTO-HIDE FLASH MESSAGES ====================

function initFlashMessages() {
    const alerts = document.querySelectorAll('[role="alert"]');
    alerts.forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity .5s ease, transform .5s ease';
            el.style.opacity    = '0';
            el.style.transform  = 'translateY(-8px)';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });
}

// ==================== SEARCH FUNCTIONALITY ====================

function initSearch() {
    const searchInput       = document.getElementById('searchInput');
    const searchSuggestions = document.getElementById('searchSuggestions');
    if (!searchInput || !searchSuggestions) return;

    let searchTimeout;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            searchSuggestions.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`/search/suggestions?q=${encodeURIComponent(query)}`)
            .then(r => r.json())
            .then(data => {
                if (data.success && data.suggestions.length > 0) {
                    displaySearchSuggestions(data.suggestions, searchSuggestions);
                } else {
                    searchSuggestions.classList.add('hidden');
                }
            })
            .catch(() => searchSuggestions.classList.add('hidden'));
        }, 300);
    });

    document.addEventListener('click', e => {
        if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
            searchSuggestions.classList.add('hidden');
        }
    });
}

function displaySearchSuggestions(suggestions, container) {
    container.innerHTML = suggestions.map(u => `
        <a href="/profile/${u.id}"
           style="display:flex;align-items:center;gap:.75rem;padding:.65rem 1rem;
                  text-decoration:none;transition:background .15s ease;"
           onmouseover="this.style.background='rgba(255,255,255,0.55)'"
           onmouseout="this.style.background='transparent'">
            <img src="/uploads/profiles/${escapeHtml(u.profile_image || 'default.png')}"
                 alt="${escapeHtml(u.username)}"
                 style="width:38px;height:38px;border-radius:50%;object-fit:cover;
                        border:2px solid rgba(255,255,255,0.55);flex-shrink:0;"
                 onerror="this.src='/uploads/profiles/default.png'">
            <div style="min-width:0;">
                <p style="font-family:var(--font-display,'Outfit',sans-serif);font-size:.875rem;
                           font-weight:700;color:#1e2a3a;margin:0;
                           white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    ${escapeHtml(u.full_name)}
                </p>
                <p style="font-size:.775rem;color:#64748b;margin:0;">
                    @${escapeHtml(u.username)}
                    <span style="color:${u.user_type === 'professional' ? '#2563EB' : '#9ca3af'};">
                        · ${u.user_type === 'professional' ? 'Professional' : 'Fan'}
                    </span>
                </p>
            </div>
        </a>
    `).join('');

    container.classList.remove('hidden');
}

// ==================== SCROLL TO TOP ====================

function initScrollToTop() {
    const btn = document.getElementById('scrollToTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.classList.toggle('hidden', window.pageYOffset <= 300);
    });
}

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ==================== FORM VALIDATION HELPERS ====================

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePassword(password) {
    return password.length >= 6;
}

// ==================== BOOT ====================

document.addEventListener('DOMContentLoaded', () => {
    initFlashMessages();
    initSearch();
    initCharCounter();
    initScrollToTop();
});