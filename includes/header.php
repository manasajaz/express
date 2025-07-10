<?php 
    include("config.php");
    include("functions.php"); 
    $site_url = "https://cloudcomrade360.com/expressbookpublishers/";
?>
<!doctype html>
<html lang="en">
<?php include("includes/meta-tags.php"); ?>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png?v=47">
<link rel="stylesheet" type="text/css" href="assets/css/style.css?v=64">
<link rel="stylesheet" type="text/css" href="assets/css/popup.css?v=59">
<link rel="stylesheet" type="text/css" href="assets/css/style-web.css?v=64">
<link rel="stylesheet" type="text/css" href="assets/css/responsive.css?v=58">
<style>
    h1, h2, h3, h4, h5, h6 {
        font-family: "Lora", serif !important;
    }
</style>
<?php include("includes/gtag.php"); ?>
</head>
<body>
    <a href="javascript:;" data-fancybox data-src="#autopopup" id="triggerClick"></a>
    <div class="top">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                </div>
                <div class="col-md-6">
                    <ul class="top-social">
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-envelope-fill" viewBox="0 0 16 16">
                                <path
                                    d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
                            </svg>
                            <a href="mailto:<?php echo contactEmail() ?>"><?php echo contactEmail() ?></a>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-telephone-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                            </svg>
                            <a href="tel:<?php echo phoneNumberLink(); ?>"><?php echo phoneNumberDisplay() ?></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <header>
        <div class="container">
            <div class="row">
                <div class="col-md-2">
                    <a href="<?php echo $site_url; ?>" class="logo">
                        <img src="assets/images/logo.png" alt="<?php echo brandName(); ?> logo">
                    </a>
                </div>
                <div class="col-md-10">
                    <nav class="navbar-expand-md main-menu">
                        <ul class="menu">
                            <li><a href="<?php echo $site_url; ?>">Home</a></li>
                            <li><a href="<?php echo $site_url; ?>about-us">About</a></li>
                            <li class="has-child"><a href="javascript:;">Writing Services</a>
                                <ul class="submenu">
                                    <li>
                                        <a href="<?php echo $site_url; ?>affordable-ghostwriting-services">
                                            <img src="assets/images/header_1.png" alt=""><br>
                                            Ghostwriting </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $site_url; ?>seo-content-writing-services">
                                            <img src="assets/images/header_2.png" alt=""><br>
                                            SEO Writing</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $site_url; ?>article-writing-services">
                                            <img src="assets/images/header_3.png" alt=""><br>
                                            Article Writing</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $site_url; ?>web-copywriting-services">
                                            <img src="assets/images/header_4.png" alt=""><br>
                                            Web Copy Writing</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $site_url; ?>press-release-writing-services">
                                            <img src="assets/images/header_5.png" alt=""><br>
                                            Press Release </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $site_url; ?>script-writing-services">
                                            <img src="assets/images/header_6.png" alt=""><br>
                                            Script Writing</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $site_url; ?>magazine-writing">
                                            <img src="assets/images/header_7.png" alt=""><br>
                                            Magazine Writing</a>
                                    </li>
                                </ul>
                            </li>
                            <li><a href="<?php echo $site_url; ?>genre">Genre</a></li>
                            <li><a href="<?php echo $site_url; ?>ebook-marketing-services">Marketing</a></li>
                            <li><a href="<?php echo $site_url; ?>book-publishing-services">Publication</a></li>
                            <li><a href="<?php echo $site_url; ?>hardcover-book-printing-services">Printing</a></li>
                            <li><a href="<?php echo $site_url; ?>book-cover-design-services">Cover Design</a></li>
                            <li><a href="<?php echo $site_url; ?>professional-book-editing-services">Editing</a></li>
                            <li><a href="<?php echo $site_url; ?>contact-us">Contact Us</a></li>
                        </ul>
                    </nav>
                    <a href="javascript:;" class="menu-bottom">
                        <span></span>
                        <span></span>
                        <span></span>
                    </a>
                </div>
            </div>
        </div>
    </header>