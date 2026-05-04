<?php $blogRow = $blog ?? []; $recentItems = $recentBlogs ?? []; ?>

<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">
                    <?= esc($blogRow['title'] ?? 'Blog Details') ?>
                </h2>
                <nav class="breadcrumb">
                    <a href="<?= base_url() ?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <a href="<?= base_url('blogs') ?>" class="gspace-2">Blogs</a>
                    <span class="separator-link">/</span>
                    <p class="current-page">Blog Details</p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

<div class="section">
    <div class="hero-container">
        <div class="row row-cols-xl-2 row-cols-1 grid-spacer-5">
            <!-- Sidebar -->
            <div class="col col-xl-4 order-2 order-xl-1">
                <div class="d-flex flex-column flex-md-row flex-xl-column gspace-5">
                    <?php if (!empty($recentItems)): ?>
                    <div class="card recent-post">
                        <h4>Recent Blogs</h4>
                        <?php foreach ($recentItems as $recent): ?>
                        <div class="d-flex flex-row w-100 gspace-1">
                            <?php if (!empty($recent['image'])): ?>
                            <div class="image-container">
                                <img src="<?= base_url($recent['image']) ?>" alt="Recent Post" class="img-fluid">
                            </div>
                            <?php endif; ?>
                            <div class="d-grid">
                                <?php if (!empty($recent['date'])): ?>
                                <div class="d-flex flex-row gspace-1 align-items-center">
                                    <i class="fa-solid fa-calendar accent-color"></i>
                                    <span class="meta-data-post"><?= date('F d, Y', strtotime($recent['date'])) ?></span>
                                </div>
                                <?php endif; ?>
                                <a href="<?= base_url('blog-details/' . ($recent['slug'] ?? '')) ?>" class="blog-link-post">
                                    <?= esc($recent['title']) ?>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <div class="cta-service-banner">
                        <div class="spacer"></div>
                        <h3 class="title-heading">Transform Your Business with Us!</h3>
                        <p>Take your digital marketing to the next level with data-driven strategies.</p>
                        <div class="link-wrapper">
                            <a href="<?= base_url('contact') ?>">Get in Touch</a>
                            <i class="fa-solid fa-circle-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col col-xl-8 order-1 order-xl-2">
                <?php if (!empty($blogRow)): ?>
                <div class="d-flex flex-column gspace-2">
                    <?php if (!empty($blogRow['image'])): ?>
                    <div class="post-image">
                        <img src="<?= base_url($blogRow['image']) ?>" alt="Blog Image" class="img-fluid">
                    </div>
                    <?php endif; ?>
                    <h3><?= esc($blogRow['title']) ?></h3>
                    <div class="underline-muted-full"></div>
                    <div class="d-flex flex-row align-items-center gspace-2">
                        <?php if (!empty($blogRow['date'])): ?>
                        <div class="d-flex flex-row gspace-1 align-items-center">
                            <i class="fa-solid fa-calendar accent-color"></i>
                            <span class="meta-data-post"><?= date('F d, Y', strtotime($blogRow['date'])) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($blogRow['category'])): ?>
                        <div class="d-flex flex-row gspace-1 align-items-center">
                            <i class="fa-solid fa-folder accent-color"></i>
                            <span class="meta-data-post"><?= esc($blogRow['category']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div><?= nl2br(esc($blogRow['description'] ?? '')) ?></div>
                </div>
                <?php else: ?>
                <p class="text-muted">Blog post not found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
