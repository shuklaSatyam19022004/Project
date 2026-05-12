<?php $p = $page ?? []; ?>

<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">
                    <?=esc($p['title'] ?? 'Legal')?>
                </h2>
                <nav class="breadcrumb">
                    <a href="<?=base_url()?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <p class="current-page"><?=esc($p['title'] ?? '')?></p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

<div class="section">
    <div class="hero-container">
        <div class="d-flex flex-column gspace-2">
            <h2 class="title-heading"><?=esc($p['title'] ?? '')?></h2>
            <div class="underline-accent-short"></div>
            <div class="legal-content mt-3">
                <?= $p['content'] ?? '<p>Content coming soon.</p>' ?>
            </div>
        </div>
    </div>
</div>
