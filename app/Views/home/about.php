<?php $aboutRow = $about ?? []; $whyItems = $whyChooseUs ?? []; $serviceItems = $services ?? []; ?>

<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">About Us</h2>
                <nav class="breadcrumb">
                    <a href="<?= base_url() ?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <p class="current-page">About Us</p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

<!-- About Section -->
<?php if (!empty($aboutRow)): ?>
    <div class="section">
        <div class="hero-container">
            <div class="d-flex flex-column flex-xl-row gspace-5">
                <div class="about-img-layout">
                    <div class="image-container about-img">
                        <?php if (!empty($aboutRow['image'])): ?>
                            <img src="<?= base_url($aboutRow['image']) ?>" alt="About Us Image" class="img-fluid animate-box animated animate__animated" data-animate="animate__fadeInUp">
                        <?php endif; ?>
                        <div class="about-layout">
                            <div class="d-flex flex-column">
                                <div class="card-about-wrapper">
                                    <div class="card card-about animate-box animated animate__animated" data-animate="animate__fadeInDown">
                                        <div class="d-flex flex-row align-items-center">
                                            <span class="counter" data-target="<?= (int)($aboutRow['experience'] ?? 0) ?>"></span>
                                            <span class="counter-detail">+</span>
                                        </div>
                                        <h6>Years of Experience on Digital Marketing Services</h6>
                                    </div>
                                </div>
                                <div class="about-spacer"></div>
                            </div>
                            <div class="about-spacer"></div>
                        </div>
                    </div>
                </div>
                <div class="about-title">
                    <div class="d-flex flex-column gspace-2">
                        <div class="sub-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">
                            <i class="fa-regular fa-circle-dot"></i>
                            <span>About Us</span>
                        </div>
                        <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">
                            <?= esc($aboutRow['title'] ?? '') ?>
                        </h2>
                        <p><?= nl2br(esc($aboutRow['description'] ?? '')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($whyItems)): ?>

<div class="section">
    <div class="hero-container">
        <div class="d-flex flex-column flex-xl-row gspace-5">
            <div class="chooseus-card-container">
                <div class="d-flex flex-column gspace-2">
                    <div class="card card-chooseus animate-box animated fast animate__animated" data-animate="animate__fadeInLeft">
                        <div class="chooseus-icon-wrapper">
                            <div class="chooseus-spacer above"></div>
                            <div class="chooseus-icon-layout">
                                <div class="chooseus-icon">
                                    <img src="<?= base_url(); ?>assets/home/image/Icon-2.png" alt="Why Choose Us Icon" class="img-fluid">
                                </div>
                            </div>
                            <div class="chooseus-spacer below"></div>
                        </div>
                        <div class="chooseus-content">
                            <h4 class="chooseus-title">Data-Driven Approach</h4>
                            <p>Every move is backed by live performance data — so your spend goes where the returns are highest, not where the dashboard looks busiest.</p>
                            <div class="link-wrapper">
                                <a href="#">Read More</a>
                                <i class="fa-solid fa-arrow-circle-right accent-color"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card card-chooseus  animate-box animated animate__animated" data-animate="animate__fadeInLeft">
                        <div class="chooseus-icon-wrapper">
                            <div class="chooseus-spacer above"></div>
                            <div class="chooseus-icon-layout">
                                <div class="chooseus-icon">
                                    <img src="<?= base_url(); ?>assets/home/image/icon-1.png" alt="Why Choose Us Icon" class="img-fluid">
                                </div>
                            </div>
                            <div class="chooseus-spacer below"></div>
                        </div>
                        <div class="chooseus-content">
                            <h4 class="chooseus-title">Creative & Innovative</h4>
                            <p>Sharp, original creative built to stop the scroll in a crowded feed — and brand recall that lasts long after the campaign ends.</p>
                            <div class="link-wrapper">
                                <a href="#">Read More</a>
                                <i class="fa-solid fa-arrow-circle-right accent-color"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card card-chooseus  animate-box animated slow animate__animated" data-animate="animate__fadeInLeft">
                        <div class="chooseus-icon-wrapper">
                            <div class="chooseus-spacer above"></div>
                            <div class="chooseus-icon-layout">
                                <div class="chooseus-icon">
                                    <img src="<?= base_url(); ?>assets/home/image/Icon-3.png" alt="Why Choose Us Icon" class="img-fluid">
                                </div>
                            </div>
                            <div class="chooseus-spacer below"></div>
                        </div>
                        <div class="chooseus-content">
                            <h4 class="chooseus-title">Transparent Reporting</h4>
                            <p>Clear weekly reporting in plain English. You'll see exactly what's working, what we're testing next, and the ROI behind every rupee.</p>
                            <div class="link-wrapper">
                                <a href="#">Read More</a>
                                <i class="fa-solid fa-arrow-circle-right accent-color"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="chooseus-content-container">
                <div class="d-flex flex-column gspace-5">
                    <div class="d-flex flex-column gspace-2">
                        <div class="sub-heading  animate-box animated animate__animated" data-animate="animate__fadeInDown">
                            <i class="fa-regular fa-circle-dot"></i>
                            <span>Why Choose Marko</span>
                        </div>
                        <h2 class="title-heading  animate-box animated animate__animated" data-animate="animate__fadeInDown">Your Success is Our Mission</h2>
                        <p class="mb-0 animate-box animated animate__animated" data-animate="animate__fadeInDown">In a market that rewrites itself every quarter, the right marketing partner becomes a compounding advantage. At Brandoxis, we don't push campaigns — we build growth systems that earn their cost back in revenue.</p>
                    </div>
                    <div class="image-container">
                        <img src="<?= base_url(); ?>assets/home/image/collaborative-process-of-multicultural-skilled-peo-5EHBQRG-1024x683.jpg" alt="Why Choose Us Image" class="chooseus-img">
                        <div class="card-chooseus-cta-layout">
                            <div class="chooseus-cta-spacer"></div>
                            <div class="d-flex flex-column align-items-end">
                                <div class="chooseus-cta-spacer"></div>
                                <div class="card-chooseus-cta-wrapper">
                                    <div class="card card-chooseus-cta animate-box animated animate__animated" data-animate="animate__fadeInUp">
                                        <h5>Partner with Brandoxis and turn marketing into your unfair advantage.</h5>
                                        <div class="link-wrapper">
                                            <a href="<?= base_url('contact') ?>">Let's Talk Strategy</a>
                                            <i class="fa-solid fa-circle-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
