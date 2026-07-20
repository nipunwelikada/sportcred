<?php
// About Page

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div style="max-width:52rem;margin:0 auto;">

    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:#1e2a3a;margin-bottom:.5rem;">
            About SportCred
        </h1>
        <p class="text-gray-500" style="font-size:1.1rem;">Connecting Sports Professionals and Fans</p>
    </div>

    <!-- Main Card -->
    <div class="glass-card p-4 p-md-5 mb-4 fade-in">

        <!-- Mission -->
        <div class="mb-4">
            <h2 style="font-family:var(--font-display);font-size:1.35rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Our Mission
            </h2>
            <p class="text-gray-700 mb-3" style="line-height:1.75;">
                SportCred is a social media platform designed exclusively for the sports community. We bridge the gap between professional athletes and their fans, creating a dedicated space for sports-related content, discussions, and connections.
            </p>
            <p class="text-gray-700 mb-0" style="line-height:1.75;">
                Our mission is to provide an authentic platform where sports professionals can share their journey, insights, and experiences directly with fans who are passionate about sports.
            </p>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);"></div>

        <!-- Features -->
        <div class="mb-4">
            <h2 style="font-family:var(--font-display);font-size:1.35rem;font-weight:700;color:#1e2a3a;margin-bottom:1rem;">
                What We Offer
            </h2>
            <div class="row g-3">
                <?php
                $features = [
                    ['Professional Accounts',  'Verified accounts for athletes and sports professionals'],
                    ['Direct Engagement',       'Fans can follow, react, and comment on posts'],
                    ['Curated Feed',            'Personalized content from followed professionals'],
                    ['Sports-Focused',          'A dedicated platform for sports content only'],
                ];
                foreach ($features as [$title, $desc]):
                ?>
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-start gap-3 p-3 h-100"
                         style="background:rgba(255,255,255,0.40);border:1px solid rgba(255,255,255,0.55);
                                border-radius:var(--radius-md);">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:34px;height:34px;border-radius:var(--radius-sm);margin-top:.1rem;
                                    background:rgba(59,130,246,0.12);border:1px solid rgba(59,130,246,0.20);">
                            <svg style="width:16px;height:16px;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1" style="font-size:.9rem;"><?php echo $title; ?></h3>
                            <p class="text-gray-500 text-sm mb-0"><?php echo $desc; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mb-4" style="border-top:1px solid rgba(255,255,255,0.40);"></div>

        <!-- Platform -->
        <div class="mb-4">
            <h2 style="font-family:var(--font-display);font-size:1.35rem;font-weight:700;color:#1e2a3a;margin-bottom:.75rem;">
                Our Platform
            </h2>
            <p class="text-gray-700 mb-0" style="line-height:1.75;">
                SportCred is built with cutting-edge technology to ensure a fast, secure, and enjoyable experience for all users. We prioritize user privacy, data security, and authentic connections within the sports community.
            </p>
        </div>

        <!-- Contact CTA -->
        <div class="text-center p-4"
             style="background:rgba(219,234,254,0.55);border:1px solid rgba(147,197,253,0.40);
                    border-radius:var(--radius-md);">
            <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;color:#1e2a3a;margin-bottom:.4rem;">
                Have Questions?
            </h3>
            <p class="text-gray-500 text-sm mb-3">We'd love to hear from you!</p>
            <a href="/contact" class="glass-btn-primary" style="text-decoration:none;">
                Contact Us
            </a>
        </div>

    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>