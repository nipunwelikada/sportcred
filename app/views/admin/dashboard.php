<?php
// Admin Dashboard - Approve/Reject Professional Accounts

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div style="max-width:72rem;margin:0 auto;">

    <!-- Dashboard Header -->
    <div class="mb-4 mb-md-5">
        <h1 style="font-family:var(--font-display);font-size:1.9rem;font-weight:800;color:#1e2a3a;margin-bottom:.3rem;">
            Admin Dashboard
        </h1>
        <p class="text-gray-500 text-sm">Manage professional account approvals</p>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 g-md-4 mb-4 mb-md-5">

        <!-- Pending Approvals -->
        <div class="col-12 col-md-4">
            <div class="glass-card p-4 h-100 fade-in">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Pending Approvals</p>
                        <p style="font-family:var(--font-display);font-size:2.4rem;font-weight:800;color:#1e2a3a;line-height:1;">
                            <?php echo count($pendingProfessionals); ?>
                        </p>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-full"
                         style="width:56px;height:56px;background:rgba(234,179,8,0.14);border:1px solid rgba(234,179,8,0.28);flex-shrink:0;">
                        <svg style="width:26px;height:26px;" fill="none" stroke="#ca8a04" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-12 col-md-4">
            <div class="glass-card p-4 h-100 fade-in" style="animation-delay:.08s;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Quick Actions</p>
                        <p class="text-sm text-gray-400">Manage platform</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-full"
                         style="width:56px;height:56px;background:rgba(59,130,246,0.12);border:1px solid rgba(59,130,246,0.25);flex-shrink:0;">
                        <svg style="width:26px;height:26px;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Platform Status -->
        <div class="col-12 col-md-4">
            <div class="glass-card p-4 h-100 fade-in" style="animation-delay:.16s;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Platform Status</p>
                        <p class="text-sm font-semibold" style="color:#16a34a;">All Systems Online</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-full"
                         style="width:56px;height:56px;background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.25);flex-shrink:0;">
                        <svg style="width:26px;height:26px;" fill="none" stroke="#16a34a" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Pending Professionals Section -->
    <div class="glass-card overflow-hidden fade-in" style="animation-delay:.22s;">

        <!-- Card Header -->
        <div class="px-4 px-md-5 py-4" style="border-bottom:1px solid rgba(255,255,255,0.35);">
            <h2 style="font-family:var(--font-display);font-size:1.15rem;font-weight:700;color:#1e2a3a;margin-bottom:.2rem;">
                Pending Professional Accounts
            </h2>
            <p class="text-sm text-gray-500 mb-0">Review and approve professional account requests</p>
        </div>

        <div class="p-4 p-md-5">
            <?php if (empty($pendingProfessionals)): ?>

                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:72px;height:72px;border-radius:50%;
                                background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.25);">
                        <svg style="width:32px;height:32px;" fill="none" stroke="#16a34a" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;color:#3d5168;margin-bottom:.4rem;">
                        All Caught Up!
                    </h3>
                    <p class="text-gray-500 text-sm mb-0">No pending professional accounts to review</p>
                </div>

            <?php else: ?>

                <!-- Pending Accounts List -->
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($pendingProfessionals as $professional): ?>

                        <div class="rounded-xl p-4 p-md-4"
                             style="background:rgba(255,255,255,0.46);border:1px solid rgba(255,255,255,0.55);
                                    border-radius:var(--radius-md);transition:box-shadow .2s ease;"
                             onmouseover="this.style.boxShadow='0 6px 24px rgba(31,38,135,0.10)'"
                             onmouseout="this.style.boxShadow='none'">

                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-4">

                                <!-- Professional Info -->
                                <div class="d-flex align-items-start gap-3 flex-grow-1">
                                    <img
                                        src="/uploads/profiles/<?php echo htmlspecialchars($professional['profile_image']); ?>"
                                        alt="<?php echo htmlspecialchars($professional['username']); ?>"
                                        class="rounded-full object-cover profile-image-border flex-shrink-0"
                                        style="width:60px;height:60px;"
                                        onerror="this.src='/uploads/profiles/default.png'"
                                    >
                                    <div class="flex-grow-1 min-w-0">
                                        <h3 style="font-family:var(--font-display);font-size:1.05rem;font-weight:700;
                                                   color:#1e2a3a;margin-bottom:.15rem;">
                                            <?php echo htmlspecialchars($professional['full_name']); ?>
                                        </h3>
                                        <p class="text-sm text-gray-500 mb-1">
                                            @<?php echo htmlspecialchars($professional['username']); ?>
                                        </p>
                                        <p class="text-sm text-gray-500 mb-0">
                                            <span class="font-medium text-gray-600">Email:</span>
                                            <?php echo htmlspecialchars($professional['email']); ?>
                                        </p>

                                        <?php if (!empty($professional['bio'])): ?>
                                            <div class="mt-3">
                                                <p class="text-sm font-medium text-gray-600 mb-1">Bio:</p>
                                                <p class="text-sm text-gray-600 mb-0"
                                                   style="background:rgba(241,245,249,0.65);border-radius:var(--radius-sm);
                                                          padding:.6rem .85rem;">
                                                    <?php echo nl2br(htmlspecialchars($professional['bio'])); ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>

                                        <p class="text-xs text-gray-400 mt-2 mb-0">
                                            Registered: <?php echo date('F j, Y g:i A', strtotime($professional['created_at'])); ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex flex-row flex-md-column gap-2" style="flex-shrink:0;">

                                    <!-- Approve -->
                                    <form method="POST" action="/admin/approve"
                                          onsubmit="return confirm('Approve this professional account?');"
                                          class="m-0">
                                        <input type="hidden" name="user_id" value="<?php echo $professional['id']; ?>">
                                        <button type="submit"
                                                class="d-flex align-items-center justify-content-center gap-2 text-white font-semibold"
                                                style="width:130px;padding:.55rem 1rem;border-radius:var(--radius-sm);
                                                       border:1px solid rgba(34,197,94,0.38);cursor:pointer;
                                                       background:rgba(34,197,94,0.82);font-family:var(--font-body);
                                                       font-size:13.5px;font-weight:600;
                                                       box-shadow:0 3px 10px rgba(34,197,94,0.22);
                                                       transition:all .2s ease;"
                                                onmouseover="this.style.background='rgba(22,163,74,0.92)';this.style.transform='translateY(-1px)'"
                                                onmouseout="this.style.background='rgba(34,197,94,0.82)';this.style.transform='translateY(0)'">
                                            <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Approve
                                        </button>
                                    </form>

                                    <!-- Reject -->
                                    <form method="POST" action="/admin/reject"
                                          onsubmit="return confirm('Reject and delete this professional account? This action cannot be undone.');"
                                          class="m-0">
                                        <input type="hidden" name="user_id" value="<?php echo $professional['id']; ?>">
                                        <button type="submit"
                                                class="d-flex align-items-center justify-content-center gap-2 text-white font-semibold"
                                                style="width:130px;padding:.55rem 1rem;border-radius:var(--radius-sm);
                                                       border:1px solid rgba(239,68,68,0.35);cursor:pointer;
                                                       background:rgba(239,68,68,0.80);font-family:var(--font-body);
                                                       font-size:13.5px;font-weight:600;
                                                       box-shadow:0 3px 10px rgba(239,68,68,0.18);
                                                       transition:all .2s ease;"
                                                onmouseover="this.style.background='rgba(220,38,38,0.92)';this.style.transform='translateY(-1px)'"
                                                onmouseout="this.style.background='rgba(239,68,68,0.80)';this.style.transform='translateY(0)'">
                                            <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Reject
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>

                <!-- Summary footer -->
                <div class="mt-4 pt-4" style="border-top:1px solid rgba(255,255,255,0.35);">
                    <p class="text-sm text-gray-500 mb-0">
                        <span class="font-semibold text-gray-700"><?php echo count($pendingProfessionals); ?></span>
                        professional account<?php echo count($pendingProfessionals) != 1 ? 's' : ''; ?>
                        pending approval
                    </p>
                </div>

            <?php endif; ?>
        </div>
    </div>

</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>