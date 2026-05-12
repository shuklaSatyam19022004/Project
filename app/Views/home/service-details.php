<?php
$s    = $service    ?? [];
$cats = $categories ?? [];

// Parse all JSON fields
$includedRaw = !empty($s['included_items']) ? array_filter(array_map('trim', explode("\n", $s['included_items']))) : [];
$half        = (int)ceil(count($includedRaw)/2);
$col1        = array_slice($includedRaw, 0, $half);
$col2        = array_slice($includedRaw, $half);

$whyPoints = !empty($s['why_choose_points']) ? (json_decode($s['why_choose_points'],true) ?: []) : [];
$wpHalf    = (int)ceil(count($whyPoints)/2);
$wpCol1    = array_slice($whyPoints, 0, $wpHalf);
$wpCol2    = array_slice($whyPoints, $wpHalf);

$howSteps  = !empty($s['how_we_work'])  ? (json_decode($s['how_we_work'],true)  ?: []) : [];
$benefits  = !empty($s['benefits'])     ? (json_decode($s['benefits'],true)      ?: []) : [];
$faqItems  = !empty($s['faq_items'])    ? (json_decode($s['faq_items'],true)     ?: []) : [];
?>
<!– Meta –>
<?php if(!empty($s['meta_title'])): ?>
<script>document.title = "<?=esc($s['meta_title'])?>";</script>
<?php endif; ?>

<!-- Banner -->
<div class="section-banner">
    <div class="banner-layout-wrapper">
        <div class="banner-layout">
            <div class="d-flex flex-column text-center align-items-center gspace-2">
                <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">
                    <?=esc($s['title'] ?? 'Service Details')?>
                </h2>
                <nav class="breadcrumb">
                    <a href="<?=base_url()?>" class="gspace-2">Home</a>
                    <span class="separator-link">/</span>
                    <a href="<?=base_url('services')?>" class="gspace-2">Services</a>
                    <span class="separator-link">/</span>
                    <p class="current-page"><?=esc($s['title'] ?? '')?></p>
                </nav>
            </div>
            <div class="spacer"></div>
        </div>
    </div>
</div>

<!-- Hero Image + Title Overlay -->
<div class="section pb-0">
    <div class="hero-container">
        <div class="d-flex flex-column gspace-5">
            <div class="image-container">
                <img src="<?=!empty($s['banner_image']) ? base_url($s['banner_image']) : base_url('assets/home/image/collaborative-process-of-multicultural-skilled-peo-5EHBQRG-1024x683.jpg')?>"
                     alt="<?=esc($s['title']??'')?>" class="single-service-img">
                <div class="single-service-title-layout">
                    <div>
                        <div class="single-service-spacer"></div>
                        <div class="single-service-title-wrapper">
                            <div class="single-service-title">
                                <div class="sub-heading animate-box animated slow animate__animated" data-animate="animate__fadeInRight">
                                    <i class="fa-regular fa-circle-dot"></i>
                                    <span><?=esc($s['category_name'] ?? 'Our Expertise')?></span>
                                </div>
                                <h3 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInRight">
                                    <?=esc($s['title'] ?? '')?>
                                </h3>
                                <p><?=esc($s['short_desc'] ?? '')?></p>
                            </div>
                        </div>
                    </div>
                    <div class="single-service-spacer"></div>
                </div>
            </div>

            <!-- Main Content + Sidebar -->
            <div class="row row-cols-xl-2 row-cols-1 grid-spacer-5">

                <!-- Left -->
                <div class="col col-xl-8">
                    <div class="d-flex flex-column gspace-2">

                        <!-- What's Included -->
                        <?php if(!empty($includedRaw)): ?>
                        <div class="card service-included">
                            <h4>What's Included</h4>
                            <div class="underline-accent-short"></div>
                            <div class="row row-cols-md-2 row-cols-1 grid-spacer-2">
                                <div class="col">
                                    <ul class="check-list">
                                        <?php foreach($col1 as $item): ?><li><?=esc($item)?></li><?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php if(!empty($col2)): ?>
                                <div class="col">
                                    <ul class="check-list">
                                        <?php foreach($col2 as $item): ?><li><?=esc($item)?></li><?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Overview -->
                        <?php if(!empty($s['overview'])): ?>
                        <h4>Overview</h4>
                        <p><?=nl2br(esc($s['overview']))?></p>
                        <?php endif; ?>

                        <!-- Why Choose -->
                        <?php if(!empty($s['why_choose_title'])): ?>
                        <h4><?=esc($s['why_choose_title'])?></h4>
                        <?php if(!empty($s['why_choose_desc'])): ?><p><?=esc($s['why_choose_desc'])?></p><?php endif; ?>
                        <?php endif; ?>

                        <?php if(!empty($whyPoints)): ?>
                        <div class="row row-cols-2">
                            <div class="col">
                                <div class="d-flex flex-column gspace-2">
                                    <?php foreach($wpCol1 as $pt): ?>
                                    <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start gspace-1">
                                        <i class="fa-regular fa-2x fa-circle-check accent-color"></i>
                                        <div class="d-flex flex-column gspace-0">
                                            <h5><?=esc($pt['title']??'')?></h5>
                                            <p><?=esc($pt['desc']??'')?></p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php if(!empty($wpCol2)): ?>
                            <div class="col">
                                <div class="d-flex flex-column gspace-2">
                                    <?php foreach($wpCol2 as $pt): ?>
                                    <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start gspace-1">
                                        <i class="fa-regular fa-2x fa-circle-check accent-color"></i>
                                        <div class="d-flex flex-column gspace-0">
                                            <h5><?=esc($pt['title']??'')?></h5>
                                            <p><?=esc($pt['desc']??'')?></p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="col col-xl-4">
                    <div class="d-flex flex-column flex-md-row flex-xl-column justify-content-between gspace-5">
                        <div class="card service-recent">
                            <h4>Our Services</h4>
                            <div class="underline-accent-short"></div>
                            <?php foreach($cats as $cat): ?>
                                <?php if(empty($cat['services'])) continue; ?>
                                <p class="mb-1 mt-2"><strong><?=esc($cat['name'])?></strong></p>
                                <ul class="single-service-list">
                                    <?php foreach($cat['services'] as $svc): ?>
                                    <li>
                                        <a href="<?=base_url('service-details/'.$svc['slug'])?>"
                                           <?=(!empty($s['slug']) && $s['slug']==$svc['slug'])?'class="active"':''?>>
                                            <?=esc($svc['title'])?>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endforeach; ?>
                        </div>
                        <!-- <div class="cta-service-banner">
                            <div class="spacer"></div>
                            <h3 class="title-heading"><?=esc($s['cta_headline'] ?? 'Transform Your Business with Us!')?></h3>
                            <p><?=esc($s['cta_paragraph'] ?? 'Take your digital marketing to the next level with data-driven strategies.')?></p>
                            <div class="link-wrapper">
                                <a href="<?=base_url('contact')?>"><?=esc($s['cta_button'] ?? 'Get in Touch')?></a>
                                <i class="fa-solid fa-circle-arrow-right"></i>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How We Work -->
<?php if(!empty($howSteps)): ?>
<div class="section-wrapper-digital-process">
    <div class="section digital-process-banner">
        <div class="hero-container">
            <div class="digital-process-content">
                <div class="row row-cols-xl-2 row-cols-1 grid-spacer-5">
                    <div class="col">
                        <div class="d-flex flex-column gspace-2 animate-box animated animate__animated" data-animate="animate__fadeInDown">
                            <div class="sub-heading">
                                <i class="fa-regular fa-circle-dot"></i>
                                <span>How We Work</span>
                            </div>
                            <h2 class="title-heading">Our Process</h2>
                        </div>
                    </div>
                </div>
                <div class="digital-process-steps-wrapper">
                    <div class="digital-process-steps">
                        <div class="row row-cols-xl-3 row-cols-md-2 row-cols-1">
                            <?php foreach($howSteps as $i => $step): ?>
                            <div class="col">
                                <div class="digital-process-step animate-box animated animate__animated" data-animate="animate__fadeInUp">
                                    <div class="d-flex justify-content-between">
                                        <div></div>
                                        <span><?=esc($step['step']??($i+1))?></span>
                                    </div>
                                    <div class="d-flex flex-column gspace-2">
                                        <h5><?=esc($step['title']??'')?></h5>
                                        <p><?=esc($step['desc']??'')?></p>
                                    </div>
                                </div>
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

<!-- Benefits -->
<?php if(!empty($benefits)): ?>
<div class="section">
    <div class="hero-container">
        <div class="d-flex flex-column gspace-2">
            <div class="sub-heading animate-box animated animate__animated" data-animate="animate__fadeInDown">
                <i class="fa-regular fa-circle-dot"></i>
                <span>Benefits / Results</span>
            </div>
            <h2 class="title-heading animate-box animated animate__animated" data-animate="animate__fadeInDown">What You Gain</h2>
            <div class="row row-cols-md-2 row-cols-1 grid-spacer-2 mt-3">
                <?php foreach($benefits as $b): ?>
                <div class="col">
                    <div class="d-flex flex-row align-items-center gspace-2 animate-box animated animate__animated" data-animate="animate__fadeInLeft">
                        <i class="fa-regular fa-circle-check accent-color fa-lg"></i>
                        <p class="mb-0"><?=esc($b)?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- FAQs -->
<?php if(!empty($faqItems)): ?>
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
                <div class="accordion" id="svcFaqAccordion">
                    <?php foreach($faqItems as $i => $fq): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?=$i>0?'collapsed':''?>" type="button"
                                data-bs-toggle="collapse" data-bs-target="#sfaq<?=$i?>"
                                aria-expanded="<?=$i===0?'true':'false'?>">
                                <?=esc($fq['q']??'')?>
                            </button>
                        </h2>
                        <div id="sfaq<?=$i?>" class="accordion-collapse collapse <?=$i===0?'show':''?>"
                             data-bs-parent="#svcFaqAccordion">
                            <div class="accordion-body">
                                <div class="accordion-spacer"></div>
                                <p><?=nl2br(esc($fq['a']??''))?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Final CTA -->
<?php if(!empty($s['cta_headline'])): ?>
<div class="section-guide">
    <div class="guide-banner">
        <div class="hero-container">
            <div class="guide-content animate-box animated animate__animated" data-animate="animate__fadeInUp">
                <div class="d-flex flex-column gspace-2">
                    <h3 class="title-heading"><?=esc($s['cta_headline'])?></h3>
                    <p><?=esc($s['cta_paragraph']??'')?></p>
                    <div class="d-flex flex-md-row flex-column gspace-3 mt-2">
                        <a href="<?=base_url('contact')?>" class="btn btn-accent">
                            <div class="btn-title"><span><?=esc($s['cta_button']??'Get in Touch')?></span></div>
                            <div class="icon-circle"><i class="fa-solid fa-arrow-right"></i></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
