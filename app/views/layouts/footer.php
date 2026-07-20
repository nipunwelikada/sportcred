<?php
// Common Footer Layout with Scripts
?>

    </main>

    <!-- Footer — Glassmorphism -->
    <footer class="glass-footer mt-5">
        <div class="max-w-7xl px-3 px-sm-4 px-lg-5 py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div style="color:#6b8299;font-size:13.5px;font-family:var(--font-body);">
                    &copy; <?php echo date('Y'); ?> SportCred. All rights reserved.
                    <span style="margin:0 .5rem;color:#b0c4d8;">|</span>
                    Developed by
                    <span style="color:var(--primary);font-weight:600;">
                        Nipun Welikada
                    </span>
                </div>
                <div class="d-flex gap-4" style="font-size:13.5px;font-family:var(--font-body);color:#6b8299;">
                    <a href="/about"   style="color:inherit;transition:color .2s ease;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color=''">About</a>
                    <a href="/privacy" style="color:inherit;transition:color .2s ease;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color=''">Privacy</a>
                    <a href="/terms"   style="color:inherit;transition:color .2s ease;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color=''">Terms</a>
                    <a href="/contact" style="color:inherit;transition:color .2s ease;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color=''">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Notification Script -->
    <?php if (Session::isLoggedIn()): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadNotifications();
            setInterval(loadNotifications, 30000);
        });

        function toggleNotifications() {
            const menu = document.getElementById('notificationMenu');
            menu.classList.toggle('hidden');
            if (!menu.classList.contains('hidden')) {
                loadNotifications();
            }
        }

        function loadNotifications() {
            fetch('/notifications', {
                method: 'GET',
                headers: { 'Content-Type': 'application/json' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayNotifications(data.notifications);
                    updateNotificationBadge(data.unread_count);
                }
            })
            .catch(error => console.error('Error loading notifications:', error));
        }

        function displayNotifications(notifications) {
            const list = document.getElementById('notificationList');

            if (notifications.length === 0) {
                list.innerHTML = '<div class="p-6 text-center text-gray-400 text-sm" style="padding:1.5rem;">No notifications yet</div>';
                return;
            }

            list.innerHTML = notifications.map(notif => `
                <div class="p-4 cursor-pointer transition-colors ${notif.is_read ? 'opacity-60' : ''}"
                     style="padding:1rem;cursor:pointer;transition:background .15s ease;
                            ${!notif.is_read ? 'background:rgba(219,234,254,0.35);' : ''}"
                     onmouseover="this.style.background='rgba(255,255,255,0.40)'"
                     onmouseout="this.style.background='${!notif.is_read ? 'rgba(219,234,254,0.35)' : 'transparent'}'"
                     onclick="markNotificationRead(${notif.id}, ${notif.post_id})">
                    <div class="flex items-start space-x-3">
                        <img src="/uploads/profiles/${notif.profile_image || 'default.png'}"
                             alt="${notif.username}"
                             class="rounded-full object-cover"
                             style="width:36px;height:36px;flex-shrink:0;box-shadow:0 0 0 2px rgba(255,255,255,0.65);"
                             onerror="this.src='/uploads/profiles/default.png'">
                        <div class="flex-1 min-w-0" style="flex:1;min-width:0;">
                            <p class="text-sm text-gray-800" style="margin-bottom:.2rem;">
                                <span class="font-semibold">${notif.username}</span>
                                ${notif.content}
                            </p>
                            <p class="text-xs text-gray-400">${timeAgo(notif.created_at)}</p>
                        </div>
                        ${!notif.is_read ? '<div style="width:8px;height:8px;background:var(--primary);border-radius:50%;margin-top:4px;flex-shrink:0;"></div>' : ''}
                    </div>
                </div>
            `).join('');
        }

        function updateNotificationBadge(count) {
            const badge = document.getElementById('notificationBadge');
            if (count > 0) {
                badge.textContent = count > 9 ? '9+' : count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        function markNotificationRead(notificationId, postId) {
            fetch('/notifications/read', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `notification_id=${notificationId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadNotifications();
                    if (postId) window.location.href = '/home#post-' + postId;
                }
            });
        }

        function markAllRead() {
            fetch('/notifications/read-all', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            })
            .then(response => response.json())
            .then(data => { if (data.success) loadNotifications(); });
        }

        function timeAgo(timestamp) {
            const now  = new Date();
            const past = new Date(timestamp);
            const seconds = Math.floor((now - past) / 1000);
            if (seconds < 60)     return 'Just now';
            if (seconds < 3600)   return Math.floor(seconds / 60)   + ' minutes ago';
            if (seconds < 86400)  return Math.floor(seconds / 3600) + ' hours ago';
            if (seconds < 604800) return Math.floor(seconds / 86400)+ ' days ago';
            return past.toLocaleDateString();
        }

        // Close notification dropdown on outside click
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notificationDropdown');
            const menu     = document.getElementById('notificationMenu');
            if (dropdown && !dropdown.contains(event.target) && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
            }
        });
    </script>
    <?php endif; ?>

</body>
</html>