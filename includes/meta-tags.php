<?php 
    $requestUri = $_SERVER['REQUEST_URI'];
    if (strpos($requestUri, '/about-us') !== false) {
        $title = "All About Our Company | " . brandName();
        $metaDescription = "";
    } elseif (strpos($requestUri, '/contact-us') !== false) {
        $title = "Stay Connected | " . brandName();
        $metaDescription = "";
    }else{
        $title = "#1 Book Publishing Company | " . brandName();
        $metaDescription = "#1 Book Publishing Company";
    }
?>

    <title><?php echo $title;?></title>
    <meta name="description" content="<?php echo $metaDescription; ?>">
    <meta name="keywords" content="<?php echo $metaKeywords; ?>">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo $title; ?>">
    <meta property="og:description" content="<?php echo $metaDescription; ?>">
    <meta property="og:url" content="<?php $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');$host = $_SERVER['HTTP_HOST'];$uri = $_SERVER['REQUEST_URI'];$fullUrl = ($isHttps ? 'https://' : 'http://') . $host . $uri;echo $fullUrl; ?>">
    <meta property="og:image" content="assets/images/logo.webp">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="<?php echo brandName(); ?>">
    
    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="assets/images/logo.webp">
    <meta name="twitter:title" content="<?php echo $title; ?>">
    <meta name="twitter:description" content="<?php echo $metaDescription; ?>">
    <meta name="twitter:url" content="<?php $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');$host = $_SERVER['HTTP_HOST'];$uri = $_SERVER['REQUEST_URI'];$fullUrl = ($isHttps ? 'https://' : 'http://') . $host . $uri;echo $fullUrl; ?>">
    <meta name="twitter:image" content="assets/images/logo.webp">