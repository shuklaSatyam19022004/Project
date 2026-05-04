<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Digital Marketing Agency</title>
    <link rel="stylesheet" href="<?= base_url('assets/home/css/style.css') ?>">
    <link rel="icon" href="<?= base_url('assets/home/image/favicon.ico') ?>" type="image/x-icon">
</head>
<body>
    <base href="<?=base_url();?>" id="siteUrl">
    <script src="<?=base_url();?>assets/home/js/vendor/jquery.min.js"></script>
     <!-- Header Section Start  -->

         <!-- Section Header -->
    <header>
      <div class="navbar-wrapper">
    <nav class="navbar navbar-expand-xl">
        <div class="navbar-container">
            <div class="logo-container">
                <a class="navbar-brand" href="<?=base_url();?>"><img src="<?= base_url('assets/home/image/brand-logo.png') ?>" class="site-logo img-fluid"></a>
            </div>
            <button class="navbar-toggler nav-btn" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars "></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?=base_url();?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?=base_url();?>about">About</a>
                    </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                    href="<?=base_url();?>services"
                    id="servicesDropdown"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                        Services <i class="fa-solid fa-angle-down accent-color"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(!empty($headerServices)): ?>
                            <?php foreach($headerServices as $svc): ?>
                            <li><a class="dropdown-item" href="<?=base_url('service-details/'.$svc['slug'])?>"><?=esc($svc['title'])?></a></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="<?=base_url('services')?>">Our Services</a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Pages <i class="fa-solid fa-angle-down accent-color"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="case_studies.html">Case Studies</a></li>
                            <li><a class="dropdown-item" href="team.html">Our Team</a></li>
                            <li><a class="dropdown-item" href="partnership.html">Partnership</a></li>
                            <li><a class="dropdown-item" href="pricing.html">Princing Plan</a></li>
                            <li><a class="dropdown-item" href="testimonial.html">Testimonial</a></li>
                            <li><a class="dropdown-item" href="faq.html">FAQs</a></li>
                            <li><a class="dropdown-item" href="404_page.html">Error 404</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Archive <i class="fa-solid fa-angle-down accent-color"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="blog.html">Blog</a></li>
                            <li><a class="dropdown-item" href="single_post.html">Single Post</a></li>
                        </ul>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?=base_url();?>portfolio">Portfolio</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?=base_url();?>faqs">Faqs</a>
</li>
                     <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?=base_url();?>blogs">Blogs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=base_url();?>contact">Contact</a>
                    </li>
                </ul>
            </div>
            <div class="navbar-action-container">
                <div class="navbar-action-button">
                    <button id="themeSwitch" class="themeswitch" aria-label="Toggle Theme">
                        <i id="themeIcon" class="fas fa-moon"></i>
                    </button>                      
                </div>
                <div class="navbar-icon-wrapper">
                    <div class="icon-circle">
                        <i class="fa-solid fa-phone-volume"></i>
                    </div>
                    <h6>+1 (62) 987 7543</h6>
                </div>
            </div>
        </div>
    </nav>
</div>
    </header>
    <!-- Header Section End  -->
<script>
document.getElementById('servicesDropdown').addEventListener('click', function(e) {
    window.location.href = this.href;
});
</script>
