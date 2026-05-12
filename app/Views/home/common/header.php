<?php 
$getContact = getContact();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Digital Marketing Agency</title>
    <link rel="stylesheet" href="<?= base_url('assets/home/css/style.css') ?>">
    <link rel="icon" href="<?= base_url('assets/home/image/brand-logo.png') ?>" type="image/x-icon">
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
                    <a class="nav-link dropdown-toggle" href="<?=base_url('services')?>" id="servicesDropdown" role="button" aria-expanded="false">
                        Services <i class="fa-solid fa-angle-down accent-color"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(!empty($headerServices)): ?>
                            <?php foreach($headerServices as $cat): ?>
                                <?php if(empty($cat['services'])) continue; ?>
                               <li class="dropdown-submenu position-relative">
    <a class="dropdown-item submenu-toggle" href="javascript:void(0)">
        <?=esc($cat['name'])?>
        <i class="fa-solid fa-angle-right ms-auto"></i>
    </a>

    <ul class="dropdown-menu submenu">
                                        <?php foreach($cat['services'] as $svc): ?>
                                        <li><a class="dropdown-item" href="<?=base_url('service-details/'.$svc['slug'])?>"><?=esc($svc['title'])?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="<?=base_url('services')?>">Our Services</a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                  
                    <!-- <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?=base_url();?>portfolio">Portfolio</a>
                    </li> -->
                     <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?=base_url();?>faqs">Faqs</a>
</li>
                     <!-- <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="</?=base_url();?>blogs">Blogs</a>
                    </li> -->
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
                    <h6><?=esc($getContact['phone']) ?></h6>
                </div>
            </div>
        </div>
    </nav>
</div>
    </header>
    <!-- Header Section End  -->
<style>
/* Level 1: show dropdown on hover */
.navbar .nav-item.dropdown:hover > .dropdown-menu { display: block; }
.navbar .nav-item.dropdown > .dropdown-menu { margin-top: 0; }

/* Level 2: submenu positioning & hover */
.dropdown-submenu { position: relative; }
.dropdown-submenu > .dropdown-submenu-menu {
    display: none;
    position: absolute;
    top: 0;
    left: 100%;
    min-width: 200px;
    z-index: 9999;
}
.dropdown-submenu:hover > .dropdown-submenu-menu { display: block; }
.dropdown-submenu > a .fa-angle-right { float: right; margin-top: 3px; }

/* Main dropdown open on hover */
.nav-item.dropdown:hover > .dropdown-menu {
    display: block;
}

/* Main dropdown */
.dropdown-menu {
    background: #111;
    border: none;
    border-radius: 14px;
    padding: 10px 0;
    min-width: 230px;
}

/* Items */
.dropdown-item {
    color: #fff;
    padding: 12px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.dropdown-item:hover {
    background: #1f1f1f;
    color: red;
}

/* Submenu parent */
.dropdown-submenu {
    position: relative;
}

/* Submenu hidden */
.dropdown-submenu .submenu {
    display: none;
    position: absolute;
    top: 0;
    left: 100%;
    margin-left: 6px;
    background: #111;
    border-radius: 14px;
    min-width: 220px;
    padding: 10px 0;
    z-index: 99999;
}

/* SHOW submenu */
.dropdown-submenu:hover > .submenu {
    display: block;
}

/* IMPORTANT FIX */
.navbar,
.navbar-collapse,
.navbar-container,
.dropdown-menu {
    overflow: visible !important;
}
</style>

