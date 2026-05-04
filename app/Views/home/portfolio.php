  <div class="section-banner">
            <div class="banner-layout-wrapper">
                <div class="banner-layout">
                    <div class="d-flex flex-column text-center align-items-center gspace-2">
                        <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">Portfolio</h2>
                        <nav class="breadcrumb">
                            <a href="<?=base_url();?>" class="gspace-2">Home</a>
                            <span class="separator-link">/</span>
                            <p class="current-page">Portfolio</p>
                        </nav>    
                    </div>
                    <div class="spacer"></div>
                </div>
            </div>
        </div> 
 
 <!-- Intro -->
        <div class="section">
            <div class="hero-container">
                <div class="d-flex flex-column justify-content-center text-center gspace-2">
                    <div class="sub-heading align-self-center animate-box animated animate__animated" data-animate="animate__fadeInDown">
                        <i class="fa-regular fa-circle-dot"></i>
                        <span>Our Work</span>
                    </div>
                    <h2 class="title-heading heading-container heading-container-medium animate-box animated animate__animated" data-animate="animate__fadeInDown">
                        Creative Work That Speaks for Itself
                    </h2>
                    <p class="animate-box animated animate__animated" data-animate="animate__fadeInUp">
                        From stunning websites to powerful social media campaigns, eye-catching logos to impactful graphic designs — explore our best work across all categories.
                    </p>
                </div>
            </div>
        </div>

        <!-- Portfolio Grid -->
        <div class="section pt-0">
            <div class="hero-container">

                <!-- Filter Buttons -->
                <div class="portfolio-filter animate-box animated animate__animated" data-animate="animate__fadeInUp">
                    <button class="active" data-filter="*">All Work</button>
                    <button data-filter=".web-dev">Website Development</button>
                    <button data-filter=".smo">Social Media (SMO)</button>
                    <button data-filter=".logo">Logo Design</button>
                    <button data-filter=".graphic">Graphic Design</button>
                </div>

                <!-- Grid — NO animate-box on items (breaks Isotope) -->
                <div class="portfolio-grid">

                    <div class="portfolio-grid-item web-dev">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/young-business-team-working-EH8KQ2R-1024x683.jpg" alt="E-Commerce Website">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Website Development</span>
                                <h5>E-Commerce Store Redesign</h5>
                                <p>Full responsive redesign with custom checkout & 3x faster load time.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item smo">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/collaborative-process-of-multicultural-skilled-peo-AN9FZBQ-1024x683.jpg" alt="SMO Campaign">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Social Media (SMO)</span>
                                <h5>Instagram Growth Campaign</h5>
                                <p>5x follower growth in 3 months with targeted content strategy & reels.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item logo">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/business-team-working-in-a-start-up-office-8ENVVX5-1024x683.jpg" alt="Logo Design">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Logo Design</span>
                                <h5>TechStart Brand Identity</h5>
                                <p>Minimal modern logo with full brand guideline — colors, typography & usage.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item graphic">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/collaborative-process-of-multicultural-skilled-peo-LY58K9U-1024x683.jpg" alt="Graphic Design">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Graphic Design</span>
                                <h5>Product Launch Creatives</h5>
                                <p>Complete set of social media banners, flyers & digital ads for product launch.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item web-dev">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/collaborative-process-of-multicultural-skilled-peo-5EHBQRG-1024x683.jpg" alt="Corporate Website">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Website Development</span>
                                <h5>Corporate Business Website</h5>
                                <p>Multi-page corporate site with CMS integration, SEO-ready & mobile-first design.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item smo">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/young-people-working-in-the-grunge-office-V55NNM4-1024x683.jpg" alt="Facebook Ads">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Social Media (SMO)</span>
                                <h5>Facebook Ads Management</h5>
                                <p>Managed ₹2L/month ad budget — 4x ROAS with A/B tested creatives.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item logo">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/working-job-career-casual-showing-SJZWF3N-1024x737.jpg" alt="Restaurant Logo">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Logo Design</span>
                                <h5>Restaurant Brand Logo</h5>
                                <p>Warm, inviting logo with custom typography for a premium dining brand.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item graphic">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/collaborative-process-of-multicultural-skilled-peo-ALTECKG.jpg" alt="Brochure Design">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Graphic Design</span>
                                <h5>Corporate Brochure Design</h5>
                                <p>8-page tri-fold brochure with infographics, icons & print-ready layout.</p>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-grid-item web-dev">
                        <div class="portfolio-item">
                            <img src="<?=base_url();?>assets/home/image/collaborative-process-of-multicultural-skilled-peo-YK9CA3B.jpg" alt="Landing Page">
                            <div class="portfolio-overlay">
                                <span class="category-badge">Website Development</span>
                                <h5>High-Converting Landing Page</h5>
                                <p>Lead generation page with 38% conversion rate — A/B tested layout.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="section-partner">
            <div class="hero-container">
                <div class="card card-partner animate-box animated animate__animated" data-animate="animate__fadeInUp">
                    <div class="portfolio-stats">
                        <div class="portfolio-stat-item">
                            <h3 class="accent-color"><span class="counter" data-target="120"></span>+</h3>
                            <p>Websites Delivered</p>
                        </div>
                        <div class="portfolio-stat-item">
                            <h3 class="accent-color"><span class="counter" data-target="85"></span>+</h3>
                            <p>SMO Campaigns</p>
                        </div>
                        <div class="portfolio-stat-item">
                            <h3 class="accent-color"><span class="counter" data-target="200"></span>+</h3>
                            <p>Logos Designed</p>
                        </div>
                        <div class="portfolio-stat-item">
                            <h3 class="accent-color"><span class="counter" data-target="500"></span>+</h3>
                            <p>Graphic Projects</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="section-guide">
            <div class="guide-banner">
                <div class="hero-container">
                    <div class="guide-content animate-box animated animate__animated" data-animate="animate__fadeInUp">
                        <div class="d-flex flex-column gspace-2">
                            <h3 class="title-heading">Have a Project in Mind?</h3>
                            <p>Let's build something amazing together. From websites to brand identity — we've got you covered.</p>
                            <div class="d-flex flex-md-row flex-column gspace-3 mt-2">
                                <a href="contact.html" class="btn btn-accent">
                                    <div class="btn-title"><span>Start a Project</span></div>
                                    <div class="icon-circle"><i class="fa-solid fa-arrow-right"></i></div>
                                </a>
                                <a href="service.html" class="btn btn-accent">
                                    <div class="btn-title"><span>View Services</span></div>
                                    <div class="icon-circle"><i class="fa-solid fa-arrow-right"></i></div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>