<?php
require_once 'config.php';
$conn = getDBConnection();
$cityRes = $conn->query("SELECT id, city_name, result_time FROM cities WHERE city_name LIKE '%Rahu%' LIMIT 1");
$marketData = $cityRes->fetch_assoc();
$cityId = $marketData['id'] ?? 0;
$resultTime = $marketData['result_time'] ?? '2:15 PM';
$conn->close();

$pageTitle = "Rahu Satta Peak Result | Official Rahu Satta King Charts";
$pageDescription = "Experience the flagship Rahu Satta result live. The ultimate destination for Rahu Satta King enthusiasts and chart analysts.";
$extraStyles = "
    .market-header { background: #111827; padding: 40px 20px; text-align: center; border-bottom: 2px solid #00ff88; }
    .market-header h2 { color: #00ff88; font-size: 2.5em; text-transform: uppercase; margin-bottom: 10px; }
    .result-box { background: #1a1f3a; border: 2px solid #00ff88; padding: 20px; border-radius: 12px; max-width: 300px; margin: 20px auto; text-align: center; box-shadow: 0 0 20px rgba(0, 255, 136, 0.2); }
    .result-number { font-size: 4em; font-weight: 800; color: #fff; margin: 10px 0; }
    .result-label { font-size: 0.9em; text-transform: uppercase; color: #00ff88; font-weight: bold; letter-spacing: 1px; }
    .related-markets { margin-top: 40px; padding: 20px; background: #0d1123; border-radius: 8px; border: 1px solid #1e293b; }
    .market-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 20px; }
    .market-link { background: #1a1f3a; padding: 10px; color: #00ff88; text-decoration: none; border-radius: 5px; text-align: center; font-weight: bold; border: 1px solid transparent; transition: all 0.3s; }
    .market-link:hover { border-color: #00ff88; color: #fff; background: #00ff8822; }
";
include 'includes/header.php';
?>

<div class="market-header">
    <h2>Rahu Satta (Main)</h2>
    <p>Official Live Draw Timing: <?php echo $resultTime; ?> Daily</p>
</div>

<div class="result-box">
    <div class="result-label">Latest Result</div>
    <div class="result-number" id="market-result">--</div>
    <div id="result-status" style="font-size: 0.8em; opacity: 0.8;">Fetching...</div>
</div>

<script>
    async function fetchMarketResult() {
        const cityId = <?php echo $cityId; ?>;
        if (!cityId) return;
        try {
            const response = await fetch(`get_history.php?city_id=${cityId}&limit=1`);
            const data = await response.json();
            if (data.success && data.results.length > 0) {
                document.getElementById('market-result').innerText = data.results[0].result_number;
                document.getElementById('result-status').innerText = 'Last Updated: ' + data.results[0].result_date;
            } else {
                document.getElementById('market-result').innerText = 'WAIT';
                document.getElementById('result-status').innerText = 'Awaiting result...';
            }
        } catch (e) {
            console.error('Error:', e);
        }
    }
    fetchMarketResult();
    setInterval(fetchMarketResult, 60000);
</script>

<div class="content-section">
    <h2>Rahu Satta Official Flagship Draw</h2>
    <p>Welcome to the core of our platform—the official <strong>Rahu Satta</strong> market. As our namesake market, we provide the absolute best data, fastest results, and most detailed charts for Rahu Satta. This is the heart of the Satta King experience.</p>
    
    <div class="alert">
        <strong>Peak Draw Time:</strong> The Rahu Satta main result is announced daily. We are the official source for this draw.
    </div>

    <h3>Why Rahu Satta King?</h3>
    <p>The <strong>Rahu Satta King</strong> market offers incredible stability and transparency. Our historical records for Rahu Satta are used by thousands to build winning predictive models. Track your success only on rahusatta.com.</p>
</div>

<div class="content-section related-markets">
    <h3>Explore Other Popular Markets</h3>
    <div class="market-grid">
        <a href="/nabab-satta" class="market-link">Nabab Satta</a>
        <a href="/sikandar-satta" class="market-link">Sikandar Satta</a>
        <a href="/kohinoor-satta" class="market-link">Kohinoor Satta</a>
        <a href="/shri-ram-satta" class="market-link">Shri Ram Satta</a>
        <a href="/neelam-satta" class="market-link">Neelam Satta</a>
        <a href="/ketu-satta" class="market-link">Ketu Satta</a>
        <a href="/sani-maharaj-satta" class="market-link">Sani Maharaj</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
