<?php
// Fallback defaults
$bannerRow    = !empty($banner)       ? $banner[0]       : [];
$aboutRow     = !empty($about)        ? $about           : [];
$whyItems     = !empty($whyChooseUs)  ? $whyChooseUs     : [];
$serviceItems = !empty($services)     ? $services        : [];
$testimonialItems = !empty($testimonials) ? $testimonials : [];
$processItems = !empty($processSteps) ? $processSteps    : [];
$partnerItems = !empty($partners)     ? $partners        : [];
$blogItems    = !empty($blogs)        ? $blogs           : [];
?>

<!-- Banner Section -->
<div class="section-banner">
    <div class="banner-video-container keep-dark animate-box animated animate__animated" data-animate="animate__fadeInUp">
        <div id="banner-video-background"></div>
        <div class="hero-container position-relative">
            <div class="d-flex flex-column gspace-2">
                <h1 class="title-heading-banner animate-box animated animate__animated" data-animate="animate__fadeInLeft">
                    <?= esc($bannerRow['title'] ?? 'Amplify Your Brand with Cutting-Edge Digital Marketing') ?>
                </h1>
                <div class="banner-heading">
                    <div class="banner-video-content order-xl-1 order-2 animate-box animated animate__animated" data-animate="animate__fadeInUp">
                        <div class="d-flex flex-column flex-xl-row text-xl-start text-center align-items-center gspace-5">
                            <?php if (!empty($bannerRow['video_url'])): ?>
                                <button class="request-loader" data-video="<?= esc($bannerRow['video_url']) ?>">
                                    <i class="fa-solid fa-play"></i>
                                </button>
                            <?php endif; ?>
                            <p><?= esc($bannerRow['subtitle'] ?? 'Watch our video reviews and see how businesses achieve success.') ?></p>
                        </div>
                    </div>
                    <div class="banner-content order-xl-2 order-1 animate-box animated animate__animated" data-animate="animate__fadeInRight">
                        <p><?= esc($bannerRow['description'] ?? '') ?></p>
                        <div class="d-flex flex-md-row flex-column justify-content-center justify-content-xl-start align-self-center align-self-xl-start gspace-3">
                            <?php if (!empty($bannerRow['btn_text'])): ?>
                                <a href="<?= esc($bannerRow['btn_url'] ?? '#') ?>" class="btn btn-accent">
                                    <div class="btn-title"><span><?= esc($bannerRow['btn_text']) ?></span></div>
                                    <div class="icon-circle"><i class="fa-solid fa-arrow-right"></i></div>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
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

<!-- Video Modal -->
<div class="section p-0">
    <div id="modal-overlay" class="modal-overlay">
        <span class="my-close"><i class="fa-solid fa-xmark"></i></span>
        <div class="my-modal">
            <iframe id="my-video-frame" allowfullscreen></iframe>
        </div>
    </div>
</div>

<!-- Partners Section -->
<?php if (!empty($partnerItems)): ?>
    <div class="section-partner">
        <div class="hero-container">
            <div class="card card-partner animate-box animated animate__animated" data-animate="animate__fadeInRight">
                <div class="partner-spacer"></div>
                <div class="swiperPartner-layout">
                    <div class="swiperPartner-overlay">
                        <div class="spacer"></div>
                    </div>
                    <div class="swiperPartner-container">
                        <div class="swiper swiperPartner">
                            <div class="swiper-wrapper">
                                <?php foreach ($partnerItems as $partner): ?>
                                    <div class="swiper-slide">
                                        <a href="<?= esc($partner['url'] ?? '#') ?>">
                                            <div class="partner-slide">
                                                <img src="<?= base_url($partner['logo'] ?? '') ?>" alt="<?= esc($partner['name'] ?? 'Partner') ?>" class="partner-logo img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Why Choose Us Section -->
<?php /*
<?php if (!empty($whyItems)): ?>
<div class="section">
    <div class="hero-container">
        <div class="d-flex flex-column flex-xl-row gspace-5">
            <div class="chooseus-card-container">
                <div class="d-flex flex-column gspace-2">
                    <?php foreach ($whyItems as $item): ?>
                    <div class="card card-chooseus animate-box animated animate__animated" data-animate="animate__fadeInLeft">
                        <div class="chooseus-icon-wrapper">
                            <div class="chooseus-spacer above"></div>
                            <div class="chooseus-icon-layout">
                                <div class="chooseus-icon">
                                    <?php if (!empty($item['icon'])): ?>
                                    <img src="<?= base_url($item['icon']) ?>" alt="Why Choose Us Icon" class="img-fluid">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="chooseus-spacer below"></div>
                        </div>
                        <div class="chooseus-content">
                            <h4 class="chooseus-title"><?= esc($item['title']) ?></h4>
                            <p><?= esc($item['description'] ?? '') ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="chooseus-content-container">
                <div class="d-flex flex-column gspace-5">
                    <div class="d-flex flex-column gspace-2">
                        <div class="sub-heading animate-box animated animate__animated" data-animate="animate__fadeInDown">
                            <i class="fa-regular fa-circle-dot"></i>
                            <span>Why Choose Us</span>
                        </div>
                        <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInDown">Your Success is Our Mission</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php */ ?>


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

<!-- Services Section -->
<?php if (!empty($serviceItems)): ?>
    <div class="section">
        <div class="hero-container">
            <div class="d-flex flex-column justify-content-center text-center gspace-5">
                <div class="d-flex flex-column justify-content-center text-center gspace-2">
                    <div class="sub-heading align-self-center animate-box animated animate__animated" data-animate="animate__fadeInDown">
                        <i class="fa-regular fa-circle-dot"></i>
                        <span>Our Core Services</span>
                    </div>
                    <h2 class="title-heading heading-container heading-container-medium animate-box animated animate__animated" data-animate="animate__fadeInDown">
                        Digital Solutions Engineered for Real Revenue
                    </h2>
                </div>
            <div class="card-service-wrapper">
    <div class="row row-cols-xl-3 row-cols-md-2 row-cols-1 grid-spacer-2">
        
        <?php foreach (array_slice($serviceItems, 0, 3) as $service): ?>
            
            <div class="col">
                <div class="card card-service animate-box animated animate__animated" data-animate="animate__fadeInLeft">
                    
                    <div class="d-flex flex-row justify-content-between gspace-2 gspace-md-3 align-items-center">
                        <div>
                            <div class="service-icon-wrapper">
                                <div class="service-icon">
                                    <?php if (!empty($service['icon'])): ?>
                                        <img src="<?= base_url($service['icon']) ?>" alt="Service Icon" class="img-fluid">
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="service-title">
                            <h4><?= esc($service['title']) ?></h4>
                        </div>
                    </div>

                    <p><?= esc($service['description'] ?? '') ?></p>

                    <a href="<?= base_url('service-details/' . ($service['slug'] ?? '')) ?>" class="btn btn-accent">
                        <div class="btn-title"><span>View Details</span></div>
                        <div class="icon-circle">
                            <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </a>

                </div>
            </div>

        <?php endforeach; ?>

    </div>
</div>
                <div class="d-flex flex-md-row flex-column justify-content-center align-items-center gspace-3">

                    <a href="<?= base_url(); ?>services" class="btn btn-accent">
                        <div class="btn-title"><span>View All Services</span></div>
                        <div class="icon-circle"><i class="fa-solid fa-arrow-right"></i></div>
                    </a>

                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Testimonials Section -->
<?php if (!empty($testimonialItems)): ?>
    <div class="section">
        <div class="hero-container">
            <div class="d-flex flex-column gspace-5">
                <div class="d-flex flex-column flex-xl-row gspace-5">
                    <div class="testimonial-title-container">
                        <div class="testimonial-header-wrapper-title animate-box animated animate__animated" data-animate="animate__fadeInRight">
                            <div class="card-testimonial-header-title">
                                <div class="sub-heading">
                                    <i class="fa-regular fa-circle-dot"></i>
                                    <span>What Our Client Says</span>
                                </div>
                                <h2 class="title-heading">Hear from Our Satisfied Clients</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-column">
                    <div class="overflow-hidden">
                        <div class="swiper swiperTestimonial">
                            <div class="swiper-wrapper">
                                <?php foreach ($testimonialItems as $t): ?>
                                    <div class="swiper-slide">
                                        <div class="card card-testimonial">
                                            <div class="stars">
                                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                                    <i class="fa-solid fa-star<?= $s > ($t['rating'] ?? 5) ? '-half-alt' : '' ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <div class="d-flex flex-row align-items-center justify-content-between">
                                                <div class="d-flex flex-row gspace-2">
                                                    <?php if (!empty($t['image'])): ?>
                                                        <div class="testimonial-image">
                                                            <img src="<?= base_url($t['image']) ?>" alt="Testimonial" class="img-fluid">
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="d-flex flex-column">
                                                        <span class="profile-name"><?= esc($t['name']) ?></span>
                                                        <p class="profile-info"><?= esc($t['designation'] ?? '') ?></p>
                                                    </div>
                                                </div>
                                                <i class="fa-solid fa-3x fa-quote-right accent-color"></i>
                                            </div>
                                            <p class="testimonial-description"><?= esc($t['review'] ?? '') ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Process Steps Section -->
<?php if (!empty($processItems)): ?>
    <div class="section-wrapper-digital-process">
        <div class="section digital-process-banner">
            <div class="hero-container">
                <div class="digital-process-content">
                    <div class="row row-cols-xl-2 row-cols-1 grid-spacer-5">
                        <div class="col">
                            <div class="d-flex flex-column gspace-2 animate-box animated animate__animated" data-animate="animate__fadeInDown">
                                <div class="sub-heading">
                                    <i class="fa-regular fa-circle-dot"></i>
                                    <span>How it Work</span>
                                </div>
                                <h2 class="title-heading">Simple Steps to Digital Success</h2>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex flex-column gspace-2 justify-content-end h-100  animate-box animated fast animate__animated" data-animate="animate__fadeInDown">
                                <p>
                                    A four-step engagement model refined across hundreds of brand launches and growth mandates. No fluff, no surprises — just a clear plan, weekly progress, and outcomes you can actually measure.
                                </p>
                                <div class="link-wrapper">
                                    <a href="<?= base_url('contact') ?>">Get Started Now</a>
                                    <i class="fa-solid fa-arrow-circle-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="digital-process-steps-wrapper">
                        <div class="digital-process-steps">
                            <div class="row row-cols-xl-4 row-cols-md-2 row-cols-1">

                                <?php foreach ($processItems as $index => $step): ?>
                                    <div class="col">

                                        <?php if ($index == 0): ?>
                                            <!-- FIRST STEP -->
                                            <div class="digital-process-step animate-box animated animate__animated"
                                                data-animate="animate__fadeInUp">
                                            <?php else: ?>
                                                <!-- OTHER STEPS -->
                                                <div class="d-flex flex-md-row flex-column gspace-2 animate-box animated animate__animated"
                                                    data-animate="<?= ($index % 2 == 0) ? 'animate__fadeInUp' : 'animate__fadeInDown' ?>">
                                                    <div class="step-spacer"></div>
                                                    <div class="digital-process-step">
                                                    <?php endif; ?>

                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <?php if (!empty($step['icon'])): ?>
                                                                <img src="<?= base_url($step['icon']) ?>" alt="Process Icon" class="process-icon">
                                                            <?php endif; ?>
                                                        </div>
                                                        <span>
                                                            <?= str_pad($step['step_number'] ?? ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                                                        </span>
                                                    </div>

                                                    <div class="d-flex flex-column gspace-2">
                                                        <h5><?= esc($step['title'] ?? '') ?></h5>
                                                        <p><?= esc($step['description'] ?? '') ?></p>
                                                    </div>

                                                    <?php if ($index == 0): ?>
                                                    </div>
                                                <?php else: ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
<?php endif; ?>

<!-- Blog Section -->
<?php if (!empty($blogItems)): ?>
    <div class="section">
        <div class="hero-container">
            <div class="d-flex flex-column gspace-5">
                <div class="row row-cols-xl-2 row-cols-1 grid-spacer-5 m-0">
                    <div class="col col-xl-8 ps-0 pe-0">
                        <div class="d-flex flex-column gspace-2 animate-box animated fast animate__animated" data-animate="animate__fadeInLeft">
                            <div class="sub-heading">
                                <i class="fa-regular fa-circle-dot"></i>
                                <span>Insights & Trends</span>
                            </div>
                            <h2 class="title-heading">Latest Digital Marketing Strategies & Tips</h2>
                        </div>
                    </div>
                    <div class="col col-xl-4 ps-0 pe-0">
                        <div class="d-flex flex-column gspace-2 justify-content-end h-100 animate-box animated animate__animated" data-animate="animate__fadeInRight">
                            <div class="link-wrapper">
                                <a href="<?= base_url('blogs') ?>">View All Articles</a>
                                <i class="fa-solid fa-circle-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-cols-md-2 row-cols-1 grid-spacer-3">
                    <?php foreach ($blogItems as $blog): ?>
                        <div class="col">
                            <div class="card card-blog animate-box animated animate__animated" data-animate="animate__fadeInUp"
                                onclick="window.location.href='<?= base_url('blog-details/' . ($blog['slug'] ?? '')) ?>'">
                                <?php if (!empty($blog['image'])): ?>
                                    <div class="blog-image">
                                        <img src="<?= base_url($blog['image']) ?>" alt="Blog Image">
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <div class="d-flex flex-row gspace-2">
                                        <?php if (!empty($blog['date'])): ?>
                                            <div class="d-flex flex-row gspace-1 align-items-center">
                                                <i class="fa-solid fa-calendar accent-color"></i>
                                                <span class="meta-data"><?= date('F d, Y', strtotime($blog['date'])) ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($blog['category'])): ?>
                                            <div class="d-flex flex-row gspace-1 align-items-center">
                                                <i class="fa-solid fa-folder accent-color"></i>
                                                <span class="meta-data"><?= esc($blog['category']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= base_url('blog-details/' . ($blog['slug'] ?? '')) ?>" class="blog-link">
                                        <?= esc($blog['title']) ?>
                                    </a>
                                    <p><?= esc(mb_strimwidth($blog['description'] ?? '', 0, 120, '…')) ?></p>
                                    <a href="<?= base_url('blog-details/' . ($blog['slug'] ?? '')) ?>" class="read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Newsletter Section -->
<div class="section">
    <div class="hero-container">
        <div class="newsletter-wrapper">
            <div class="newsletter-layout">
                <div class="spacer"></div>
                <div class="d-flex flex-column gspace-5 position-relative z-2">
                    <div class="d-flex flex-column gspace-2 animate-box animated animate__animated animate__fadeInLeft" data-animate="animate__fadeInLeft" style="opacity: 1;">
                        <h3 class="title-heading">Stay Ahead in Digital Marketing</h3>
                        <p>One thoughtful email every fortnight — sharp playbooks, fresh data, and the strategies our clients see first.</p>
                    </div>
                    <form method="POST" action="<?= base_url('newsletter/subscribe') ?>" method="POST" id="newsletterForm" class="needs-validation animate-box animated animate__animated animate__fadeInRight" data-animate="animate__fadeInRight" style="opacity: 1;">
                        <?= csrf_field() ?>
                        <div class="input-container">
                            <input type="email" name="newsletter-email" placeholder="Give your best email" required>
                        </div>
                        <button class="btn btn-accent" type="submit">
                            <span class="btn-title"><span>Subscribe</span></span>
                            <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


            <!-- <div class="hero-container">
                <div class="newsletter-wrapper">
                    <div class="newsletter-layout">
                        <div class="spacer"></div>
                        <div class="d-flex flex-column gspace-5 position-relative z-2">
                            <div class="d-flex flex-column gspace-2 animate-box animated animate__animated animate__fadeInLeft" data-animate="animate__fadeInLeft" style="opacity: 1;">
                                <h3 class="title-heading">Stay Ahead in Digital Marketing</h3>
                                <p>Get exclusive insights, trends, and strategies delivered straight to your inbox. Subscribe now!</p>
                            </div>
                       

                            <form action="https://html.foxcreation.net/php/newsletter_process.php" method="POST" id="newsletterForm" class="needs-validation animate-box animated animate__animated animate__fadeInRight" data-animate="animate__fadeInRight" style="opacity: 1;">
                                <div class="input-container">
                                    <input type="email" name="newsletter-email" id="newsletter-email" placeholder="Give your best email" required="" fdprocessedid="03u2c">
                                    <p class="error-text hidden"></p>
                                </div>
                                <button class="btn btn-accent" type="submit" fdprocessedid="k2khtk">
                                    <span class="btn-title">
                                        <span>Subscribe</span>
                                    </span>
                                    <span class="icon-circle">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>