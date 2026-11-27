<?php
require_once 'config.php';
header('Content-Type: text/html; charset=utf-8');
$conn = getDBConnection();

// Fetch all active cities with their result times
$citiesQuery = "SELECT id, city_name, result_time FROM cities WHERE is_active = 1 ORDER BY display_order ASC";
$citiesResult = $conn->query($citiesQuery);
$cities = [];
while($row = $citiesResult->fetch_assoc()) {
    $cities[] = $row;
}
$conn->close();

// SEO Variables
$currentYear = date('Y');
$currentMonth = date('F');
$currentDate = date('F j, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Primary SEO Meta Tags -->
    <title>Satta King 555 | Live Results Today | Sikandar Satta | Fast Satta | Desi Satta Hub <?php echo $currentYear; ?></title>
    <meta name="title" content="Satta King 555 | Sikandar Satta | Fast Satta | Maharaja Satta | Live Results <?php echo $currentYear; ?>">
    <meta name="description" content="Satta King 555 - Get fastest live results for Sikandar Satta, Fast Satta, Desi Satta Hub, Maharaja Satta, Nabab Satta, Shri Ram Satta, Night King Satta, Kohinoor Satta. Check Desawar, Gali, Faridabad, Gaziyabad results today on sattaking555.com">
    <meta name="keywords" content="satta king 555, sattaking555, sikandar satta, fast satta, desi satta hub, maharaja satta, nabab satta, shri ram satta, night king satta, kohinoor satta, satta king, satta result, satta king chart, desawar satta king, gali satta, faridabad satta, gaziyabad satta, satta king online, satta king live, satta king today, satta king <?php echo $currentYear; ?>, satta chart, delhi satta king, satta king up, black satta king, gali result, desawar result, satta number, satta king gali, satta king desawar, satta king record, satta king result today, satta matka">
    <meta name="author" content="Satta King 555">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="1 hour">
    <meta name="distribution" content="global">
    <meta name="rating" content="general">
    
    <!-- Open Graph / Facebook Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://sattaking555.com/">
    <meta property="og:title" content="Satta King 555 | Sikandar Satta | Fast Satta | Live Results <?php echo $currentYear; ?>">
    <meta property="og:description" content="Get fastest live satta king results, satta chart for Sikandar Satta, Fast Satta, Desi Satta Hub, Maharaja Satta, Nabab Satta, Shri Ram Satta, Night King Satta, Kohinoor Satta">
    <meta property="og:image" content="https://sattaking555.com/images/satta-king-555-og.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Satta King 555">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://sattaking555.com/">
    <meta name="twitter:title" content="Satta King 555 | Sikandar Satta | Fast Satta | Live Results">
    <meta name="twitter:description" content="Get fastest live satta king results for Sikandar Satta, Fast Satta, Desi Satta Hub, Maharaja Satta on sattaking555.com">
    <meta name="twitter:image" content="https://sattaking555.com/images/satta-king-555-twitter.jpg">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="https://sattaking555.com/">
    
    <!-- Alternate Language Pages -->
    <link rel="alternate" hreflang="en" href="https://sattaking555.com/">
    <link rel="alternate" hreflang="hi" href="https://sattaking555.com/hi/">
    
    <!-- Structured Data / Schema.org -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Satta King 555",
      "alternateName": ["Sikandar Satta", "Fast Satta", "Desi Satta Hub", "Maharaja Satta", "Nabab Satta", "Shri Ram Satta", "Night King Satta", "Kohinoor Satta"],
      "url": "https://sattaking555.com/",
      "description": "Fastest live satta king results, satta chart, and historical records for all major satta games",
      "publisher": {
        "@type": "Organization",
        "name": "Satta King 555",
        "logo": {
          "@type": "ImageObject",
          "url": "https://sattaking555.com/images/logo.png"
        }
      },
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://sattaking555.com/search?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Satta King 555",
      "url": "https://sattaking555.com/",
      "logo": "https://sattaking555.com/images/logo.png",
      "sameAs": [
        "https://www.facebook.com/sattaking555",
        "https://twitter.com/sattaking555",
        "https://www.instagram.com/sattaking555"
      ],
      "contactPoint": {
        "@type": "ContactPoint",
        "contactType": "Customer Service",
        "availableLanguage": ["English", "Hindi"]
      }
    }
    </script>
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "https://sattaking555.com/"
      },{
        "@type": "ListItem",
        "position": 2,
        "name": "Live Results",
        "item": "https://sattaking555.com/#live-results"
      },{
        "@type": "ListItem",
        "position": 3,
        "name": "Satta Chart",
        "item": "https://sattaking555.com/#satta-chart"
      }]
    }
    </script>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    
    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0e27;
            color: #e0e0e0;
            padding: 0;
            margin: 0;
            overflow-x: hidden;
        }

        /* Marquee */
        .marquee-container {
            background: linear-gradient(90deg, #ff4757 0%, #ff6348 100%);
            color: white;
            padding: 12px 0;
            overflow: hidden;
            width: 100%;
            position: relative;
        }

        .marquee {
            display: inline-block;
            white-space: nowrap;
            animation: marquee 25s linear infinite;
            font-weight: 600;
            font-size: 15px;
            padding-left: 100%;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #1a1f3a 0%, #16213e 100%);
            color: white;
            padding: 25px 15px;
            text-align: center;
            width: 100%;
            border-bottom: 3px solid #00d4ff;
        }

        header h1 {
            font-size: clamp(1.8em, 5vw, 2.8em);
            margin-bottom: 5px;
            text-shadow: 2px 2px 8px rgba(0, 212, 255, 0.3);
            letter-spacing: 2px;
        }

        header p {
            font-size: clamp(0.9em, 3vw, 1.1em);
            opacity: 0.9;
            color: #00d4ff;
        }

        .container {
            width: 100%;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Filter Container */
        .filter-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            padding: 15px 10px;
            background: #111827;
            flex-wrap: wrap;
            width: 100%;
            border-bottom: 2px solid #1e293b;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-weight: 600;
            color: #00d4ff;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-select {
            padding: 10px 12px;
            border: 2px solid #1e293b;
            border-radius: 6px;
            font-size: 13px;
            background: #1e293b;
            color: #e0e0e0;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 140px;
        }

        .filter-select:hover {
            border-color: #00d4ff;
            background: #263449;
        }

        .filter-select:focus {
            outline: none;
            border-color: #00d4ff;
            box-shadow: 0 0 8px rgba(0, 212, 255, 0.3);
        }

        .filter-btn {
            padding: 10px 25px;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #0a0e27;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            align-self: flex-end;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.2);
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 212, 255, 0.4);
        }

        .filter-btn:active {
            transform: translateY(0);
        }

        /* Loading Indicator */
        .loading {
            text-align: center;
            padding: 30px 15px;
            color: #00d4ff;
            display: none;
            width: 100%;
        }

        .loading.active {
            display: block;
        }

        .spinner {
            border: 3px solid rgba(0, 212, 255, 0.2);
            border-radius: 50%;
            border-top: 3px solid #00d4ff;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Today's Results Section */
        .todays-results {
            background: #111827;
            padding: 15px 10px;
            width: 100%;
            border-bottom: 2px solid #1e293b;
        }

        .todays-results h2 {
            color: #00d4ff;
            font-size: clamp(1.3em, 4vw, 1.6em);
            margin-bottom: 15px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .todays-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
            width: 100%;
        }

        .today-card {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2942 100%);
            color: white;
            padding: 15px 12px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 212, 255, 0.1);
            border: 1px solid #1e293b;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .today-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #00d4ff, #0099cc);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .today-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.2);
            border-color: #00d4ff;
        }

        .today-card:hover::before {
            opacity: 1;
        }

        .today-city-name {
            font-size: clamp(0.9em, 2.5vw, 1.1em);
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #00d4ff;
        }

        .today-result-number {
            font-size: clamp(2em, 6vw, 2.5em);
            font-weight: 900;
            margin: 10px 0;
            font-family: 'Arial Black', sans-serif;
            text-shadow: 0 2px 8px rgba(0, 212, 255, 0.3);
            color: #00ff88;
        }

        .today-result-number.pending {
            font-size: clamp(1.2em, 4vw, 1.5em);
            color: #ff9f43;
        }

        .today-time {
            font-size: clamp(0.8em, 2vw, 0.95em);
            margin-top: 8px;
            opacity: 0.85;
            border-top: 1px solid rgba(0, 212, 255, 0.2);
            padding-top: 8px;
        }

        .result-status {
            font-size: clamp(0.75em, 1.5vw, 0.85em);
            font-weight: 700;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-released {
            color: #00ff88;
        }

        .status-pending {
            color: #ff9f43;
        }

        /* Calendar Section */
        .calendar-wrapper {
            background: #111827;
            padding: 15px 10px;
            width: 100%;
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .calendar-header {
            text-align: center;
            margin-bottom: 15px;
        }

        .calendar-header h2 {
            color: #00d4ff;
            font-size: clamp(1.3em, 4vw, 1.6em);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .month-year-title {
            font-size: clamp(1em, 3vw, 1.3em);
            color: #00ff88;
            font-weight: 700;
        }

        /* Calendar Table */
        .calendar-table-wrapper {
            overflow-x: auto;
            overflow-y: auto;
            flex: 1;
            border-radius: 8px;
            border: 1px solid #1e293b;
        }

        .calendar-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 100%;
        }

        .calendar-table thead {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2942 100%);
            color: #00d4ff;
            position: sticky;
            top: 0;
            z-index: 20;
            border-bottom: 2px solid #00d4ff;
        }

        .calendar-table th {
            padding: 12px 8px;
            text-align: center;
            font-weight: 700;
            font-size: clamp(0.7em, 2vw, 0.95em);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-right: 1px solid #1e293b;
        }

        .calendar-table th:last-child {
            border-right: none;
        }

        .calendar-table td {
            padding: 10px 8px;
            text-align: center;
            border: 1px solid #1e293b;
            min-height: 45px;
            vertical-align: middle;
            background: #0a0e27;
            transition: all 0.2s ease;
        }

        .calendar-table tbody tr:hover td {
            background: #1a1f3a;
        }

        .date-cell {
            font-weight: 700;
            color: #00d4ff;
            font-size: clamp(0.75em, 2vw, 0.9em);
            width: 40px;
            background: #0f2942;
            position: sticky;
            left: 0;
            z-index: 10;
            border-right: 2px solid #00d4ff;
        }

        .result-value {
            font-size: clamp(1.1em, 3vw, 1.4em);
            font-weight: 900;
            color: #00ff88;
            font-family: 'Arial Black', sans-serif;
            text-shadow: 0 2px 6px rgba(0, 255, 136, 0.2);
        }

        .no-result {
            color: #555555;
            font-size: clamp(1.1em, 3vw, 1.4em);
            opacity: 0.6;
        }

        /* SEO Content Section */
        .seo-content {
            background: #111827;
            padding: 25px 15px;
            border-top: 2px solid #1e293b;
        }

        .seo-content h2, .seo-content h3 {
            color: #00d4ff;
            margin: 20px 0 10px 0;
        }

        .seo-content h2 {
            font-size: clamp(1.3em, 4vw, 1.8em);
        }

        .seo-content h3 {
            font-size: clamp(1.1em, 3vw, 1.4em);
            color: #00ff88;
        }

        .seo-content p {
            line-height: 1.8;
            margin-bottom: 15px;
            color: #e0e0e0;
        }

        .seo-content ul {
            margin: 15px 0 15px 25px;
            line-height: 1.8;
        }

        .seo-content li {
            margin-bottom: 10px;
            color: #e0e0e0;
        }

        .seo-content strong {
            color: #00d4ff;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #888;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #1a1f3a 0%, #16213e 100%);
            color: #e0e0e0;
            text-align: center;
            padding: 15px 10px;
            width: 100%;
            border-top: 2px solid #00d4ff;
        }

        footer p {
            margin: 3px 0;
            font-size: clamp(0.8em, 2vw, 0.95em);
        }

        .disclaimer {
            font-size: clamp(0.7em, 1.5vw, 0.85em);
            opacity: 0.7;
            margin-top: 5px;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .todays-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }

            .filter-container {
                gap: 8px;
            }

            .filter-select {
                min-width: 120px;
            }
        }

        @media (max-width: 768px) {
            .todays-grid {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
                gap: 8px;
            }

            header {
                padding: 20px 10px;
            }

            header h1 {
                font-size: 1.6em;
            }

            .filter-container {
                padding: 12px 8px;
                gap: 6px;
            }

            .filter-group {
                flex: 1;
                min-width: 100px;
            }

            .filter-select {
                width: 100%;
                min-width: auto;
                font-size: 12px;
                padding: 8px 10px;
            }

            .filter-btn {
                width: 100%;
                padding: 8px 15px;
                font-size: 12px;
                align-self: stretch;
            }

            .today-card {
                padding: 12px 10px;
            }

            .calendar-table th {
                padding: 10px 5px;
                font-size: 0.75em;
            }

            .calendar-table td {
                padding: 8px 5px;
                min-height: 40px;
            }

            .result-value {
                font-size: 1.1em;
            }

            .date-cell {
                width: 35px;
                font-size: 0.75em;
                padding: 8px 4px;
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 15px 8px;
            }

            header h1 {
                font-size: 1.4em;
                letter-spacing: 1px;
            }

            .marquee {
                font-size: 12px;
            }

            .filter-container {
                padding: 10px 8px;
                gap: 5px;
            }

            .filter-group {
                min-width: 90px;
            }

            .filter-select {
                font-size: 11px;
                padding: 7px 8px;
            }

            .filter-btn {
                font-size: 11px;
                padding: 7px 12px;
            }

            .todays-results h2,
            .calendar-header h2 {
                font-size: 1.2em;
                margin-bottom: 10px;
            }

            .todays-grid {
                grid-template-columns: repeat(auto-fit, minmax(85px, 1fr));
                gap: 6px;
            }

            .today-card {
                padding: 10px 8px;
            }

            .today-city-name {
                font-size: 0.8em;
                margin-bottom: 5px;
            }

            .today-result-number {
                font-size: 1.8em;
                margin: 5px 0;
            }

            .today-time {
                font-size: 0.7em;
            }

            .calendar-table {
                font-size: 12px;
            }

            .calendar-table th {
                padding: 8px 3px;
                font-size: 0.65em;
            }

            .calendar-table td {
                padding: 6px 3px;
                min-height: 35px;
                font-size: 11px;
            }

            .result-value {
                font-size: 0.95em;
            }

            .date-cell {
                width: 30px;
                font-size: 0.7em;
                padding: 6px 2px;
            }

            .no-result {
                font-size: 0.95em;
            }

            footer {
                padding: 10px 8px;
            }

            footer p {
                font-size: 0.75em;
                margin: 2px 0;
            }
        }

        /* Ultra Small Devices */
        @media (max-width: 360px) {
            header h1 {
                font-size: 1.2em;
            }

            .todays-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .calendar-table th {
                font-size: 0.6em;
            }

            .today-result-number {
                font-size: 1.5em;
            }
        }

        /* Scrollbar Styling */
        .calendar-table-wrapper::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }

        .calendar-table-wrapper::-webkit-scrollbar-track {
            background: #0a0e27;
        }

        .calendar-table-wrapper::-webkit-scrollbar-thumb {
            background: #00d4ff;
            border-radius: 3px;
        }

        .calendar-table-wrapper::-webkit-scrollbar-thumb:hover {
            background: #00ff88;
        }
    </style>
</head>
<body>
    <div class="marquee-container">
        <div class="marquee">
            🎯 Satta King 555 | Sikandar Satta | Fast Satta | Desi Satta Hub | Maharaja Satta | Nabab Satta | Shri Ram Satta | Night King Satta | Kohinoor Satta | Live Results Today | सट्टा किंग 555 | Fastest Satta Chart <?php echo $currentYear; ?> 🎯
        </div>
    </div>

    <div class="container">
        <header>
            <h1>🏆 SATTA KING 555 🏆</h1>
            <p>Sikandar Satta | Fast Satta | Desi Satta Hub | Live Results <?php echo $currentYear; ?></p>
        </header>

        <div class="filter-container">
            <div class="filter-group">
                <label for="yearFilter">Year</label>
                <select id="yearFilter" class="filter-select" aria-label="Select Year">
                    <?php
                    for($y = $currentYear; $y >= $currentYear - 5; $y--) {
                        echo "<option value='$y' " . ($y == $currentYear ? 'selected' : '') . ">$y</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="monthFilter">Month</label>
                <select id="monthFilter" class="filter-select" aria-label="Select Month">
                    <?php
                    $currentMonthNum = date('m');
                    $months = ['January', 'February', 'March', 'April', 'May', 'June', 
                               'July', 'August', 'September', 'October', 'November', 'December'];
                    foreach($months as $index => $monthName) {
                        $monthNum = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                        echo "<option value='$monthNum' " . ($monthNum == $currentMonthNum ? 'selected' : '') . ">$monthName</option>";
                    }
                    ?>
                </select>
            </div>
            
            <button class="filter-btn" onclick="loadCalendarData()" aria-label="Load Satta Chart">📊 Load</button>
        </div>

        <div class="loading" id="loadingIndicator" role="status" aria-live="polite">
            <div class="spinner"></div>
            <p>Loading calendar data...</p>
        </div>

        <!-- Today's Results Section -->
        <section class="todays-results" id="live-results">
            <h2>📊 Today's Live Satta King Results - <?php echo $currentDate; ?></h2>
            <div class="todays-grid" id="todaysGrid"></div>
        </section>

        <!-- Calendar Section -->
        <section class="calendar-wrapper" id="satta-chart">
            <div class="calendar-header">
                <h2>📅 Satta King Calendar Chart <?php echo $currentYear; ?></h2>
                <div class="month-year-title" id="monthYearTitle"></div>
            </div>
            <div class="calendar-table-wrapper">
                <div id="calendarContainer"></div>
            </div>
        </section>

        <!-- SEO Content Section -->
        <section class="seo-content">
            <article>
                <h2>Satta King 555 - Sikandar Satta | Fast Satta | Desi Satta Hub</h2>
                <p>Welcome to <strong>Satta King 555 (sattaking555.com)</strong>, your most trusted and fastest source for live satta king results. We provide real-time updates for <strong>Sikandar Satta</strong>, <strong>Fast Satta</strong>, <strong>Desi Satta Hub</strong>, <strong>Maharaja Satta</strong>, <strong>Nabab Satta</strong>, <strong>Shri Ram Satta</strong>, <strong>Night King Satta</strong>, and <strong>Kohinoor Satta</strong>. Get instant access to Desawar, Gali, Faridabad, Gaziyabad, and Delhi Darbar results.</p>

                <h3>Live Satta King Results Today - <?php echo $currentDate; ?></h3>
                <p>Check today's live <strong>satta king result</strong> for all major satta games. Our platform updates results in real-time, ensuring you get the fastest and most accurate satta numbers. Whether you're looking for <strong>Desawar satta king</strong>, <strong>Gali satta result</strong>, <strong>Faridabad satta</strong>, or <strong>Gaziyabad satta king</strong>, Satta King 555 has you covered.</p>

                <h3>About Satta King 555 - sattaking555.com</h3>
                <p><strong>Satta King 555</strong> is the premier destination for all satta king enthusiasts. We are also known as:</p>
                <ul>
                    <li><strong>Sikandar Satta</strong> - Royal and reliable satta king results</li>
                    <li><strong>Fast Satta</strong> - Lightning-fast result updates</li>
                    <li><strong>Desi Satta Hub</strong> - Your authentic satta king hub</li>
                    <li><strong>Maharaja Satta</strong> - Premium satta king services</li>
                    <li><strong>Nabab Satta</strong> - Elite satta result platform</li>
                    <li><strong>Shri Ram Satta</strong> - Blessed with accurate results</li>
                    <li><strong>Night King Satta</strong> - Evening and night results specialist</li>
                    <li><strong>Kohinoor Satta</strong> - The diamond of satta king websites</li>
                </ul>

                <h3>Complete Satta King Chart <?php echo $currentYear; ?></h3>
                <p>View comprehensive <strong>satta king chart</strong> with monthly calendar view. Our unique chart displays all satta king games side-by-side, making it easy to analyze patterns and historical data. The <strong>satta chart</strong> includes complete records for:</p>
                <ul>
                    <li><strong>Desawar Satta King</strong> - Morning results at 5:00 AM</li>
                    <li><strong>Gali Satta King</strong> - Evening results at 8:00 PM</li>
                    <li><strong>Faridabad Satta King</strong> - Results at 6:30 PM</li>
                    <li><strong>Gaziyabad Satta King</strong> - Results at 7:00 PM</li>
                    <li><strong>Delhi Darbar Satta</strong> - Night results at 9:00 PM</li>
                </ul>

                <h3>How to Check Satta King Result on sattaking555.com?</h3>
                <p>Checking <strong>satta king result today</strong> on Satta King 555 is simple:</p>
                <ul>
                    <li>Visit <strong>sattaking555.com</strong></li>
                    <li>View live results section for today's numbers</li>
                    <li>Select your preferred game (Sikandar Satta, Fast Satta, etc.)</li>
                    <li>Check the calendar chart for historical satta king record</li>
                    <li>Use filters to view specific month and year data</li>
                </ul>

                <h3>Why Choose Satta King 555 (sattaking555.com)?</h3>
                <ul>
                    <li>✅ <strong>Fastest Results</strong> - Real-time satta king live updates</li>
                    <li>✅ <strong>Multiple Names</strong> - Known as Sikandar Satta, Fast Satta, Desi Satta Hub</li>
                    <li>✅ <strong>Accurate Data</strong> - 100% verified satta result</li>
                    <li>✅ <strong>Calendar Chart</strong> - Easy-to-read monthly satta king chart</li>
                    <li>✅ <strong>Mobile Responsive</strong> - Works on all devices</li>
                    <li>✅ <strong>Historical Records</strong> - Complete satta king record archive</li>
                    <li>✅ <strong>All Games</strong> - Desawar, Gali, Faridabad, Gaziyabad, Delhi</li>
                    <li>✅ <strong>Free Access</strong> - No registration required</li>
                </ul>

                <h3>Satta King Games Available on sattaking555.com</h3>
                <p>We provide live results and charts for all popular satta king games:</p>
                <ul>
                    <li><strong>Satta King UP</strong> - Uttar Pradesh satta results</li>
                    <li><strong>Delhi Satta King</strong> - Delhi region results</li>
                    <li><strong>Black Satta King</strong> - Premium satta game</li>
                    <li><strong>Gali Result</strong> - Evening Gali satta numbers</li>
                    <li><strong>Desawar Result</strong> - Morning Desawar satta</li>
                    <li><strong>Satta Matka</strong> - Traditional matka results</li>
                </ul>

                <h3>Satta King 555 - Trusted Since Years</h3>
                <p>Satta King 555, also known as <strong>Sikandar Satta</strong>, <strong>Fast Satta</strong>, <strong>Desi Satta Hub</strong>, <strong>Maharaja Satta</strong>, <strong>Nabab Satta</strong>, <strong>Shri Ram Satta</strong>, <strong>Night King Satta</strong>, and <strong>Kohinoor Satta</strong>, has been serving the satta community with dedication. Our domain <strong>sattaking555.com</strong> is recognized as one of the most reliable sources for:</p>
                <ul>
                    <li>Live <strong>satta king result</strong> updates</li>
                    <li>Comprehensive <strong>satta king chart</strong> database</li>
                    <li>Historical <strong>satta king record</strong></li>
                    <li><strong>Satta result today</strong> for all games</li>
                    <li>Monthly and yearly <strong>satta chart</strong> analysis</li>
                </ul>

                <h3>Popular Satta King Searches</h3>
                <p>Satta King 555 ranks for all major satta king related searches including: satta king, satta king 555, sattaking555, satta result, satta king chart, satta king live, satta king today, desawar satta king, gali satta king, faridabad satta king, gaziyabad satta king, satta king up, delhi satta king, black satta king, satta king online, satta king <?php echo $currentYear; ?>, satta chart, satta matka, gali result, desawar result, satta number, satta king gali, satta king desawar, satta king record, satta king result today, sikandar satta, fast satta, desi satta hub, maharaja satta, nabab satta, shri ram satta, night king satta, kohinoor satta.</p>

                <h3>Important Notice</h3>
                <p>Satta King 555 (sattaking555.com) provides satta king results for informational and entertainment purposes only. We display historical data and current results but do not promote or encourage gambling activities. Please check your local laws regarding satta matka and gambling before participating.</p>

                <h3>Contact Satta King 555</h3>
                <p>For the latest <strong>satta king result</strong>, <strong>satta king chart</strong>, and <strong>satta king record</strong>, bookmark <strong>sattaking555.com</strong>. We update results multiple times daily to ensure you never miss the latest satta numbers. Whether you know us as Satta King 555, Sikandar Satta, Fast Satta, Desi Satta Hub, Maharaja Satta, Nabab Satta, Shri Ram Satta, Night King Satta, or Kohinoor Satta - we are your one-stop destination for all satta king needs.</p>
            </article>
        </section>

        <footer>
            <div>
                <p>&copy; <?php echo $currentYear; ?> Satta King 555 (sattaking555.com). All Rights Reserved.</p>
                <p><strong>Also Known As:</strong> Sikandar Satta | Fast Satta | Desi Satta Hub | Maharaja Satta | Nabab Satta | Shri Ram Satta | Night King Satta | Kohinoor Satta</p>
                <p class="disclaimer">Disclaimer: For entertainment purposes only. Gambling may be illegal in your jurisdiction. We do not encourage illegal activities. Satta King 555 is an information portal only.</p>
                <p style="margin-top: 8px; font-size: 0.85em;">Keywords: satta king 555, sattaking555, sikandar satta, fast satta, desi satta hub, maharaja satta, nabab satta, shri ram satta, night king satta, kohinoor satta, satta king, satta result, satta chart, desawar, gali, faridabad</p>
            </div>
        </footer>
    </div>

    <script>
        // Store cities with their result times from PHP
        const cities = <?php echo json_encode($cities); ?>;
        const cityResultTimes = {}; // Store city result times from database

        // Initialize city result times from PHP data
        cities.forEach(city => {
            if(city.result_time) {
                cityResultTimes[city.id] = city.result_time;
            }
        });

        function getMonthName(monthNum) {
            const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                          'July', 'August', 'September', 'October', 'November', 'December'];
            return months[parseInt(monthNum) - 1];
        }

        function getMonthAbbr(monthNum) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                          'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            return months[parseInt(monthNum) - 1];
        }

        function getDaysInMonth(year, month) {
            return new Date(year, month, 0).getDate();
        }

        function formatTime12Hour(timeString) {
            if(!timeString) return '';
            const [hours, minutes] = timeString.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour % 12 || 12;
            return `${displayHour}:${minutes} ${ampm}`;
        }

        function isTimePassed(timeString) {
            if(!timeString) return false;
            
            const now = new Date();
            const [hours, minutes] = timeString.split(':');
            const releaseTime = new Date();
            releaseTime.setHours(parseInt(hours), parseInt(minutes), 0, 0);
            
            return now >= releaseTime;
        }

        async function loadTodaysResults() {
            try {
                const todaysGrid = document.getElementById('todaysGrid');
                let html = '';
                const today = new Date().toISOString().split('T')[0];
                const currentYear = new Date().getFullYear();
                const currentMonth = String(new Date().getMonth() + 1).padStart(2, '0');

                for(let city of cities) {
                    try {
                        const response = await fetch(`get_history.php?city_id=${city.id}&year=${currentYear}&month=${currentMonth}`);
                        const data = await response.json();

                        let cardHtml = `
                            <div class="today-card">
                                <div class="today-city-name">${city.city_name}</div>
                        `;

                        // Get city result time from stored data or API response
                        let cityResultTime = cityResultTimes[city.id] || city.result_time || '--:--';
                        
                        // Update from API if available
                        if(data.success && data.city && data.city.result_time) {
                            cityResultTimes[city.id] = data.city.result_time;
                            cityResultTime = data.city.result_time;
                        }

                        if(data.success && data.results && data.results.length > 0) {
                            const todayResult = data.results.find(r => r.result_date === today);

                            // Check if result exists AND if current time has passed the release time
                            if(todayResult && todayResult.result_number && isTimePassed(todayResult.result_time || cityResultTime)) {
                                // Result is released AND time has passed - show result
                                const actualResultTime = todayResult.result_time || cityResultTime;
                                cardHtml += `
                                    <div class="result-status status-released">✓ LIVE</div>
                                    <div class="today-result-number">${todayResult.result_number}</div>
                                    <div class="today-time">${formatTime12Hour(actualResultTime)}</div>
                                `;
                            } else {
                                // Result is pending or time hasn't passed - show wait
                                cardHtml += `
                                    <div class="result-status status-pending">⏳ WAIT</div>
                                    <div class="today-result-number pending">--</div>
                                    <div class="today-time">${formatTime12Hour(cityResultTime)}</div>
                                `;
                            }
                        } else {
                            // No data - show expected result time from cities table
                            cardHtml += `
                                <div class="result-status status-pending">⏳ WAIT</div>
                                <div class="today-result-number pending">--</div>
                                <div class="today-time">${formatTime12Hour(cityResultTime)}</div>
                            `;
                        }

                        cardHtml += `</div>`;
                        html += cardHtml;
                    } catch(error) {
                        console.error(`Error loading today's result for city ${city.id}:`, error);
                        // Use stored result time or default from city object
                        const fallbackTime = cityResultTimes[city.id] || city.result_time || '--:--';
                        html += `
                            <div class="today-card">
                                <div class="today-city-name">${city.city_name}</div>
                                <div class="result-status status-pending">⚠ ERROR</div>
                                <div class="today-result-number pending">--</div>
                                <div class="today-time">${formatTime12Hour(fallbackTime)}</div>
                            </div>
                        `;
                    }
                }

                todaysGrid.innerHTML = html;

            } catch(error) {
                console.error('Error loading today\'s results:', error);
            }
        }

        async function loadCalendarData() {
            const year = document.getElementById('yearFilter').value;
            const month = document.getElementById('monthFilter').value;
            
            const loadingIndicator = document.getElementById('loadingIndicator');
            loadingIndicator.classList.add('active');

            try {
                const allResults = {};
                
                for(let city of cities) {
                    try {
                        const response = await fetch(`get_history.php?city_id=${city.id}&year=${year}&month=${month}`);
                        const data = await response.json();
                        
                        if(data.success && data.results) {
                            allResults[city.id] = data.results;
                            
                            // Store city result time if not already stored
                            if(data.city && data.city.result_time && !cityResultTimes[city.id]) {
                                cityResultTimes[city.id] = data.city.result_time;
                            }
                        } else {
                            allResults[city.id] = [];
                        }
                    } catch(error) {
                        console.error(`Error fetching data for city ${city.id}:`, error);
                        allResults[city.id] = [];
                    }
                }

                displayCalendar(year, month, allResults);
            } finally {
                loadingIndicator.classList.remove('active');
            }
        }

        function shouldShowResult(resultDate, resultTime, cityResultTime) {
            // Always show results from past dates
            const today = new Date().toISOString().split('T')[0];
            if(resultDate < today) {
                return true;
            }
            
            // For today's date, check if time has passed
            if(resultDate === today) {
                const timeToCheck = resultTime || cityResultTime;
                return isTimePassed(timeToCheck);
            }
            
            // Don't show results from future dates
            return false;
        }

        function displayCalendar(year, month, allResults) {
            const monthAbbr = getMonthAbbr(month);
            const daysInMonth = getDaysInMonth(year, month);

            document.getElementById('monthYearTitle').textContent = `${monthAbbr} ${year}`;

            const resultsMap = {};
            const resultsDataMap = {}; // Store full result data including time
            
            for(let cityId in allResults) {
                resultsMap[cityId] = {};
                resultsDataMap[cityId] = {};
                allResults[cityId].forEach(result => {
                    const date = new Date(result.result_date);
                    const day = date.getDate();
                    resultsMap[cityId][day] = result.result_number;
                    resultsDataMap[cityId][day] = {
                        number: result.result_number,
                        time: result.result_time,
                        date: result.result_date
                    };
                });
            }

            let html = '<table class="calendar-table"><thead><tr><th>Date</th>';
            cities.forEach(city => {
                html += `<th>${city.city_name}</th>`;
            });
            html += '</tr></thead><tbody>';

            for(let day = 1; day <= daysInMonth; day++) {
                html += `<tr><td class="date-cell">${day}</td>`;
                
                // Construct the date for this day
                const dateStr = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                
                cities.forEach(city => {
                    const resultData = resultsDataMap[city.id]?.[day];
                    const cityResultTime = cityResultTimes[city.id] || city.result_time;
                    
                    if(resultData && shouldShowResult(resultData.date, resultData.time, cityResultTime)) {
                        // Show result only if conditions are met
                        html += `<td><span class="result-value">${resultData.number}</span></td>`;
                    } else {
                        // Hide result if time hasn't passed or no result exists
                        html += `<td><span class="no-result">--</span></td>`;
                    }
                });
                
                html += '</tr>';
            }

            html += '</tbody></table>';
            document.getElementById('calendarContainer').innerHTML = html;
        }

        window.addEventListener('DOMContentLoaded', function() {
            loadTodaysResults();
            loadCalendarData();
            
            // Auto-refresh every 2 minutes
            setInterval(function() {
                loadTodaysResults();
            }, 120000);
        });
    </script>
</body>
</html>
