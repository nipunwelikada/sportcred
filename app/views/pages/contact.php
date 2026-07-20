<?php
// Contact Page

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div style="max-width:52rem;margin:0 auto;">

    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:#1e2a3a;margin-bottom:.5rem;">
            Contact Us
        </h1>
        <p class="text-gray-500" style="font-size:1.1rem;">We'd love to hear from you</p>
    </div>

    <div class="row g-4 fade-in">

        <!-- Contact Form -->
        <div class="col-12 col-md-7">
            <div class="glass-card p-4 p-md-5 h-100">
                <h2 style="font-family:var(--font-display);font-size:1.35rem;font-weight:700;
                           color:#1e2a3a;margin-bottom:1.25rem;">
                    Send us a Message
                </h2>

                <form action="/contact/submit" method="POST">
                    <div class="mb-4">
                        <label for="name" class="form-label text-sm font-medium text-gray-700">Your Name</label>
                        <input type="text" id="name" name="name" required
                               class="glass-input w-full" style="width:100%;padding:.7rem 1rem;"
                               placeholder="Enter your name">
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" id="email" name="email" required
                               class="glass-input w-full" style="width:100%;padding:.7rem 1rem;"
                               placeholder="Enter your email">
                    </div>
                    <div class="mb-4">
                        <label for="subject" class="form-label text-sm font-medium text-gray-700">Subject</label>
                        <input type="text" id="subject" name="subject" required
                               class="glass-input w-full" style="width:100%;padding:.7rem 1rem;"
                               placeholder="What is this about?">
                    </div>
                    <div class="mb-4">
                        <label for="message" class="form-label text-sm font-medium text-gray-700">Message</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="glass-input w-full"
                                  style="width:100%;padding:.7rem 1rem;resize:none;"
                                  placeholder="Your message..."></textarea>
                    </div>
                    <button type="submit" class="glass-btn-primary"
                            style="width:100%;padding:.7rem 1rem;font-size:.9rem;">
                        Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-12 col-md-5 d-flex flex-column gap-3">

            <!-- Email -->
            <div class="glass-card p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px;height:46px;border-radius:50%;
                                background:rgba(59,130,246,0.12);border:1px solid rgba(59,130,246,0.20);">
                        <svg style="width:22px;height:22px;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-0" style="font-size:.9rem;">Email</h3>
                        <p class="text-gray-500 text-sm mb-0">support@sportcred.example.com</p>
                    </div>
                </div>
            </div>

            <!-- Location -->
            <div class="glass-card p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px;height:46px;border-radius:50%;
                                background:rgba(59,130,246,0.12);border:1px solid rgba(59,130,246,0.20);">
                        <svg style="width:22px;height:22px;" fill="none" stroke="#2563EB" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-0" style="font-size:.9rem;">Location</h3>
                        <p class="text-gray-500 text-sm mb-0">Nova Scotia, Canada</p>
                    </div>
                </div>
            </div>

            <!-- Response Time -->
            <div class="glass-card p-4"
                 style="background:rgba(219,234,254,0.55);border:1px solid rgba(147,197,253,0.40);">
                <h3 class="font-semibold text-gray-800 mb-2" style="font-size:.9rem;">Response Time</h3>
                <p class="text-gray-600 text-sm mb-0">
                    We typically respond within 24–48 hours on business days. For urgent matters, mark your subject line with "URGENT".
                </p>
            </div>

            <!-- FAQ link -->
            <div class="glass-card p-4 text-center">
                <h3 class="font-semibold text-gray-800 mb-1" style="font-size:.9rem;">Have a Question?</h3>
                <p class="text-gray-500 text-sm mb-3">Check our about page for more info</p>
                <a href="/about"
                   style="color:var(--primary);font-weight:600;font-size:.875rem;
                          text-decoration:none;transition:color .2s ease;"
                   onmouseover="this.style.color='var(--primary-dark)'"
                   onmouseout="this.style.color='var(--primary)'">
                    Learn More About SportCred →
                </a>
            </div>

        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>