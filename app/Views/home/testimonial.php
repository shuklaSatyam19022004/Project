<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">Testimonials</h2>
                <nav class="breadcrumb">
                    <a href="<?=base_url();?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <p class="current-page">Testimonials</p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

<div class="section">
    <div class="hero-container">
        <div class="d-flex flex-column gspace-5">
            <div class="d-flex flex-column flex-xl-row gspace-5">
                <div class="testimonial-reviewer-container">
                    <div class="testimonial-header-wrapper animate-box animated fast animate__animated" data-animate="animate__fadeInDown">
                        <div class="card card-testimonial-reviewer">
                            <div class="d-flex flex-column flex-md-row flex-xl-column justify-content-between gspace-3">
                                <div class="testimonial-reviewer">
                                    <div class="avatar-container">
                                        <?php if(!empty($testimonials)): ?>
                                            <?php foreach(array_slice($testimonials,0,4) as $t): ?>
                                            <img src="<?=!empty($t['image']) ? base_url($t['image']) : base_url('assets/home/image/Photo-14.jpg')?>" alt="Reviewer" class="avatar">
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <img src="<?=base_url();?>assets/home/image/Photo-14.jpg" alt="Testimonial Reviewer" class="avatar">
                                            <img src="<?=base_url();?>assets/home/image/Photo-1.jpg" alt="Testimonial Reviewer" class="avatar">
                                            <img src="<?=base_url();?>assets/home/image/Photo-2.jpg" alt="Testimonial Reviewer" class="avatar">
                                            <img src="<?=base_url();?>assets/home/image/Photo-6.jpg" alt="Testimonial Reviewer" class="avatar">
                                        <?php endif; ?>
                                    </div>
                                    <div class="detail">
                                        <h6>2.7k Positive</h6>
                                        <h6>Reviews</h6>
                                    </div>
                                </div>
                                <div class="testimonial-rating-container">
                                    <div class="d-flex flex-column justify-content-center align-items-center gspace-1">
                                        <div class="d-flex flex-row align-items-center">
                                            <span class="counter" data-target="90"></span>
                                            <span class="counter-detail">%</span>
                                        </div>
                                        <p>Improved Project</p>
                                    </div>
                                    <div class="underline-vertical"></div>
                                    <div class="d-flex flex-column justify-content-center align-items-center gspace-1">
                                        <div class="d-flex flex-row align-items-center">
                                            <span class="counter" data-target="49"></span>
                                            <span class="counter-detail">%</span>
                                        </div>
                                        <p>New Project</p>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-md-row flex-xl-column justify-content-center gspace-2">
                                <div class="testimonial-header-link-wrapper">
                                    <i class="fa-regular fa-circle-check accent-color"></i>
                                    <a href="#">Social Media Growth</a>
                                </div>
                                <div class="testimonial-header-link-wrapper">
                                    <i class="fa-regular fa-circle-check accent-color"></i>
                                    <a href="#">Performance Marketing</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-title-container">
                    <div class="testimonial-header-wrapper-title animate-box animated animate__animated" data-animate="animate__fadeInRight">
                        <div class="card-testimonial-header-title">
                            <div class="sub-heading">
                                <i class="fa-regular fa-circle-dot"></i>
                                <span>What Our Client Says</span>
                            </div>
                            <h2 class="title-heading">Hear from Our Satisfied Clients, Real Success Stories</h2>
                            <p>Discover how businesses like yours achieved outstanding growth with Marko's expert digital marketing solutions.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-column">
                <div class="overflow-hidden">
                    <div class="swiper swiperTestimonial">
                        <div class="swiper-wrapper">
                            <?php if(!empty($testimonials)): ?>
                                <?php foreach($testimonials as $t): ?>
                                <div class="swiper-slide">
                                    <div class="card card-testimonial">
                                        <div class="stars">
                                            <?php for($s=1;$s<=5;$s++): ?>
                                            <i class="fa-solid fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="d-flex flex-row align-items-center justify-content-between">
                                            <div class="d-flex flex-row gspace-2">
                                                <div class="testimonial-image">
                                                    <img src="<?=!empty($t['image']) ? base_url($t['image']) : base_url('assets/home/image/Photo-13.jpg')?>" alt="Testimonial Image" class="img-fluid">
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="profile-name"><?=esc($t['name'])?></span>
                                                    <p class="profile-info"><?=esc($t['designation']??'')?></p>
                                                </div>
                                            </div>
                                            <i class="fa-solid fa-3x fa-quote-right accent-color"></i>
                                        </div>
                                        <p class="testimonial-description"><?=esc($t['review']??'')?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <!-- fallback static slides -->
                                <div class="swiper-slide">
                                    <div class="card card-testimonial">
                                        <div class="stars">
                                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="d-flex flex-row align-items-center justify-content-between">
                                            <div class="d-flex flex-row gspace-2">
                                                <div class="testimonial-image">
                                                    <img src="<?=base_url();?>assets/home/image/Photo-13.jpg" alt="Testimonial Image" class="img-fluid">
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="profile-name">Emma Richard</span>
                                                    <p class="profile-info">CEO Nexatech</p>
                                                </div>
                                            </div>
                                            <i class="fa-solid fa-3x fa-quote-right accent-color"></i>
                                        </div>
                                        <p class="testimonial-description">"Marko completely transformed our online presence! Their digital marketing strategies helped us double our revenue in just six months."</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
