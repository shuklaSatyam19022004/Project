<?php $blogItems = $blogs ?? []; ?>

<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">Blogs</h2>
                <nav class="breadcrumb">
                    <a href="<?= base_url() ?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <p class="current-page">Blogs</p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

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
                        <p>Explore our latest blog articles covering industry trends, expert insights, and actionable strategies.</p>
                    </div>
                </div>
            </div>

            <?php if (!empty($blogItems)): ?>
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
            <?php else: ?>
            <p class="text-muted text-center">No blog posts available yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
