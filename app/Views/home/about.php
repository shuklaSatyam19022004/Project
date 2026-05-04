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

<?php if (!empty($aboutRow)): ?>
<div class="section">
    <div class="hero-container">
        <div class="d-flex flex-column flex-xl-row gspace-5">
            <div class="about-img-layout">
                <div class="image-container about-img">
                    <?php if (!empty($aboutRow['image'])): ?>
                    <img src="<?= base_url($aboutRow['image']) ?>" alt="About Us" class="img-fluid animate-box animated animate__animated" data-animate="animate__fadeInUp">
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
                    <?php if (!empty($serviceItems)): ?>
                    <div class="d-flex flex-column flex-md-row gspace-1 gspace-md-5">
                        <?php $chunks = array_chunk($serviceItems, (int)ceil(count($serviceItems) / 2)); ?>
                        <?php foreach ($chunks as $chunk): ?>
                        <div class="about-list">
                            <ul class="check-list">
                                <?php foreach ($chunk as $svc): ?>
                                <li><a href="<?= base_url('service-details/' . ($svc['slug'] ?? '')) ?>"><?= esc($svc['title']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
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
                    <?php foreach ($whyItems as $item): ?>
                    <div class="card card-chooseus animate-box animated animate__animated" data-animate="animate__fadeInLeft">
                        <div class="chooseus-icon-wrapper">
                            <div class="chooseus-spacer above"></div>
                            <div class="chooseus-icon-layout">
                                <div class="chooseus-icon">
                                    <?php if (!empty($item['icon'])): ?>
                                    <img src="<?= base_url($item['icon']) ?>" alt="Icon" class="img-fluid">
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
<?php endif; ?>
