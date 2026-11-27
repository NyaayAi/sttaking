<?php
// Global Header for Rahu Satta
$currentYear = date('Y');

// Page Speed Optimization: Output Buffering & Minification
function minify_html($buffer) {
    $search = array(
        '/\?>\s+<\\?php/s', // remove whitespace between PHP tags
        '/\s+/S',          // shorten multiple whitespace sequences
        '/<!--(.*?)-->/s'  // remove HTML comments
    );
    $replace = array(
        '?><?php',
        ' ',
        ''
    );
    $buffer = preg_replace($search, $replace, $buffer);
    return $buffer;
}

// Start buffering with compression and minification
if (!isset($_GET['no_optimize']) && !ob_start("ob_gzhandler")) ob_start("minify_html");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Primary SEO Meta Tags -->
    <title><?php echo $pageTitle ?? "Rahu Satta | Live Results Today | Fastest Satta Matka $currentYear"; ?></title>
    <meta name="description" content="<?php echo $pageDescription ?? "Rahu Satta: Fastest live results for Satta King & Satta Matka. Check accurate daily numbers for Rahu Satta, Gali, Desawar & Faridabad on rahusatta.com."; ?>">
    <meta name="keywords" content="<?php echo $metaKeywords ?? "rahu satta, rahu satta result, rahu satta king, rahu satta chart, delhi satta king, desawar satta, gali satta, faridabad satta, gaziyabad satta, satta matka"; ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://rahusatta.com<?php echo $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo $pageTitle ?? "Rahu Satta | Live Results"; ?>">
    <meta property="og:description" content="<?php echo $pageDescription ?? "Get fastest live satta king results, satta chart for Rahu Satta, and all major satta markets in India."; ?>">
    <meta property="og:image" content="https://rahusatta.com/rahusatta.svg">
    <meta property="og:site_name" content="Rahu Satta">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle ?? "Rahu Satta | Live Results"; ?>">
    <meta name="twitter:description" content="<?php echo $pageDescription ?? "Get fastest live satta king results for Rahu Satta and more on rahusatta.com"; ?>">
    <meta name="twitter:image" content="https://rahusatta.com/rahusatta.svg">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo $canonicalUrl ?? "https://rahusatta.com" . $_SERVER['REQUEST_URI']; ?>">
    
    <!-- GEO Targeting (hreflang) -->
    <link rel="alternate" hreflang="en-in" href="https://rahusatta.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <link rel="alternate" hreflang="hi-in" href="https://rahusatta.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <link rel="alternate" hreflang="x-default" href="https://rahusatta.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    
    <!-- Favicon & PWA -->
    <link rel="icon" type="image/svg+xml" href="/rahusatta.svg">
    <link rel="apple-touch-icon" sizes="180x180" href="/rahusatta.svg">
    <link rel="manifest" href="/manifest.json">
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    [
      {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Rahu Satta",
        "alternateName": ["rahusatta", "rahusatta.com", "Rahu Satta Official"],
        "url": "https://rahusatta.com",
        "logo": "https://rahusatta.com/rahusatta.svg",
        "description": "Rahu Satta is the official and fastest portal for Satta King results, satta charts, and daily matka updates in India.",
        "areaServed": "IN",
        "sameAs": [
          "https://rahusatta.com"
        ]
      },
      {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Rahu Satta Official",
        "url": "https://rahusatta.com",
        "potentialAction": {
          "@type": "SearchAction",
          "target": "https://rahusatta.com/?s={search_term_string}",
          "query-input": "required name=search_term_string"
        }
      }
    ]
    </script>
    <meta name="theme-color" content="#f5576c">
    <meta name="msapplication-TileColor" content="#f5576c">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="format-detection" content="telephone=no">
    
    <link rel="stylesheet" href="/style.css?v=<?php echo time(); ?>">
    
    <style>
        <?php if(isset($extraStyles)) echo $extraStyles; ?>
        
        /* Flashing LIVE Indicator for Premium Design */
        .live-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(0, 255, 0, 0.1);
            color: #00ff00;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 900;
            letter-spacing: 1px;
            border: 1px solid #00ff00;
            margin-left: 15px;
            vertical-align: middle;
            animation: pulse-glow 2s infinite;
        }
        
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 0 0 rgba(0, 255, 0, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(0, 255, 0, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 255, 0, 0); }
        }
    </style>
</head>
<body>
    <div class="marquee-container">
        <div class="marquee">🎯 Rahu Satta | Satta King | Satta Matka | Live Results Today | सबसे तेज़ राहु सट्टा | Fastest Satta Chart <?php echo $currentYear; ?> 🎯</div>
    </div>

    <header>
        <div class="header-logo-container">
            <img src="/rahusatta.svg" alt="Rahu Satta Logo" style="height: 60px; margin-bottom: 10px;">
        </div>
        <h1>🏆 SATTA KING 555 🏆</h1>
        <p>Sikandar Satta | Fast Satta | Desi Satta Hub | Live Results <?php echo $currentYear; ?></p>
    </header>
    
    <nav class="internal-nav">
        <a href="/">Home</a>
        <a href="/about-us">About Us</a>
        <a href="/how-to-play">How to Play</a>
        <a href="/satta-tips">Satta Tips</a>
        <a href="/blog">Blog</a>
        <a href="/faq">FAQ</a>
    </nav>
