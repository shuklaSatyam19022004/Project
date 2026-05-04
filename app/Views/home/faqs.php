<?php $faqItems = $faqs ?? []; ?>

<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">FAQs</h2>
                <nav class="breadcrumb">
                    <a href="<?= base_url() ?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <p class="current-page">FAQs</p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

<div class="section">
    <div class="hero-container">
        <div class="row row-cols-xl-2 row-cols-1 grid-spacer-5">
            <div class="col col-xl-5">
                <div class="faq-title-container">
                    <div class="sub-heading">
                        <i class="fa-regular fa-circle-dot"></i>
                        <span>Frequently Asked Questions</span>
                    </div>
                    <h2 class="title-heading">Got Questions? We've Got Answers.</h2>
                </div>
            </div>
            <div class="col col-xl-7">
                <div class="d-flex flex-column">
                    <?php if (!empty($faqItems)): ?>
                    <div class="accordion" id="faqAccordion">
                        <?php foreach ($faqItems as $i => $faq): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"
                                    aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                                    <?= esc($faq['question'] ?? $faq['title'] ?? '') ?>
                                </button>
                            </h2>
                            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <div class="accordion-spacer"></div>
                                    <p><?= nl2br(esc($faq['answer'] ?? $faq['description'] ?? '')) ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">No FAQs available at the moment.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
