 <?php 
 $getContact = getContact();
 ?>
 
 <!-- Section Footer -->
    <footer>
        <div class="section-footer">
    <div class="bg-footer-wrapper">
        <div class="bg-footer">
            <div class="hero-container position-relative z-2">
                <div class="d-flex flex-column gspace-2">
                    <div class="row row-cols-xl-4 row-cols-md-2 row-cols-1 grid-spacer-5">
                        <div class="col col-xl-4">
                            <div class="footer-logo-container">
                                <div class="logo-container-footer">
                                    <img src="<?=base_url('assets/home/image/marko-logo.png')?>" alt="Logo" class="site-logo img-fluid">
                                </div>
                                <h4>Where Bold Strategy Meets Smart Innovation.</h4>
                                <p>
                                    <?=$getContact['description'] ?? 'Default description'?>
                                </p>
                            </div>
                        </div>
                        <div class="col col-xl-2">
                            <div class="footer-quick-links">
                                <h5>Quick Links</h5>
                                <ul class="footer-list">
                                    <li><a href="<?=base_url('about')?>">About Us</a></li>
                                    <li><a href="<?=base_url('service')?>">Service</a></li>
                                    <!-- <li><a href="</?=base_url('portfolio')?>">Portfolio</a></li>
                                    <li><a href="</?=base_url('blogs')?>">Blog</a></li> -->
                                    <li><a href="<?=base_url('blogs')?>">Faqs</a></li>
                                    <li><a href="<?=base_url('testimonials')?>">Testimonials</a></li>
                                    <li><a href="<?=base_url('contact')?>">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col col-xl-3">
                            <div class="footer-services-container">
                                <h5>Services</h5>
                                <ul class="footer-list">
                                    <?php
                                    $db = \Config\Database::connect();
                                    $footerCats = $db->table('service_categories')->where('status',1)->orderBy('sort_order','ASC')->get()->getResultArray();
                                    foreach($footerCats as $fc):
                                    ?>
                                    <li><a href="<?=base_url('services/'.$fc['slug'])?>"><?=esc($fc['name'])?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="col col-xl-3">
                            <div class="footer-contact-container">
                                <h5>Contact Info</h5>
                                <ul class="contact-list">
                                    <li><?=$getContact['email']?></li>
                                    <li><?=$getContact['phone']?></li>
                                    <li><?=$getContact['address']?></li>
                                </ul>
                                <div class="d-flex flex-column gspace-1">
                                    <h5>Social Media</h5>
                                    <div class="social-container">
                                        <div class="social-item-wrapper">
                                            <a href="https://facebook.com/" class="social-item">
                                                <i class="fa-brands fa-facebook"></i>
                                            </a>
                                        </div>
                                        <div class="social-item-wrapper">
                                            <a href="https://youtube.com/" class="social-item">
                                                <i class="fa-brands fa-youtube"></i>
                                            </a>
                                        </div>
                                        <div class="social-item-wrapper">    
                                            <a href="https://instagram.com/" class="social-item">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </div>
                                        <div class="social-item-wrapper">
                                            <a href="https://linkedin.com/" class="social-item">
                                                <i class="fa-brands fa-linkedin"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="footer-content-spacer"></div>
                </div>
                <div class="copyright-container">
                  <span class="copyright">
                        © 2025  All Rights Reserved. Designed and Developed by Brandoxis.
                    </span>
                    <div class="d-flex flex-row gspace-2">
                    <a href="<?=base_url('terms-conditions')?>" class="legal-link">Terms & Conditions</a>
                    <a href="<?=base_url('privacy-policy')?>" class="legal-link">Privacy Policy</a>
                </div>
                </div>
                <div class="footer-spacer"></div>
            </div>
        </div>
    </div>
</div>
    </footer>

    <script src="<?= base_url('assets/home/js/vendor/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/home/js/vendor/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/home/js/vendor/swiper-bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/home/js/script.js') ?>"></script>
    <script src="<?= base_url('assets/home/js/swiper-script.js') ?>"></script>
    <script src="<?= base_url('assets/home/js/submit-form.js') ?>"></script>
    <script src="<?= base_url('assets/home/js/vendor/isotope.pkgd.min.js') ?>"></script>
    <script src="<?= base_url('assets/home/js/video_embedded.js') ?>"></script>
</body>

</html>