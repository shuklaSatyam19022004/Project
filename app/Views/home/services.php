<?php $cats = $categories ?? []; ?>

<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">Our Services</h2>
                <nav class="breadcrumb">
                    <a href="<?=base_url();?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <p class="current-page">Our Services</p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

<?php if(!empty($cats)): ?>
    <?php foreach($cats as $cat): ?>
        <?php if(empty($cat['services'])) continue; ?>
        <div class="section">
            <div class="hero-container">
                <div class="d-flex flex-column justify-content-center text-center gspace-5">
                    <div class="d-flex flex-column justify-content-center text-center gspace-2">
                        <div class="sub-heading align-self-center animate-box animated animate__animated" data-animate="animate__fadeInDown">
                            <i class="fa-regular fa-circle-dot"></i>
                            <span><?=esc($cat['name'])?></span>
                        </div>
                        <h2 class="title-heading heading-container heading-container-medium animate-box animated animate__animated" data-animate="animate__fadeInDown">
                            <?=esc($cat['name'])?> Services
                        </h2>
                    </div>
                    <div class="card-service-wrapper">
                        <div class="row row-cols-xl-3 row-cols-md-2 row-cols-1 grid-spacer-2">
                            <?php foreach($cat['services'] as $service): ?>
                            <div class="col">
                                <div class="card card-service animate-box animated animate__animated" data-animate="animate__fadeInLeft">
                                    <div class="d-flex flex-row justify-content-between gspace-2 gspace-md-3 align-items-center">
                                        <div>
                                            <div class="service-icon-wrapper">
                                                <div class="service-icon">
                                                    <?php if(!empty($service['icon'])): ?>
                                                    <img src="<?=base_url($service['icon'])?>" alt="Service Icon" class="img-fluid">
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="service-title">
                                            <h4><?=esc($service['title'])?></h4>
                                        </div>
                                    </div>
                                    <p><?=esc($service['short_desc'] ?? '')?></p>
                                    <a href="<?=base_url('service-details/'.$service['slug'])?>" class="btn btn-accent">
                                        <div class="btn-title"><span>View Details</span></div>
                                        <div class="icon-circle"><i class="fa-solid fa-arrow-right"></i></div>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
<div class="section">
    <div class="hero-container">
        <p class="text-muted text-center">No services available at the moment.</p>
    </div>
</div>
<?php endif; ?>
