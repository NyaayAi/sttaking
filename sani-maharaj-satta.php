<?php
require_once 'config.php';
$conn = getDBConnection();
$cityRes = $conn->query("SELECT id, city_name, result_time FROM cities WHERE city_name LIKE '%Sani%' LIMIT 1");
$marketData = $cityRes->fetch_assoc();
$cityId = $marketData['id'] ?? 0;
$resultTime = $marketData['result_time'] ?? '8:15 PM';
$conn->close();

$pageTitle = "Sani Maharaj Satta Result Today | Sani Maharaj King Chart";
$pageDescription = "Check Sani Maharaj Satta live results at 8:15 PM. View the official Sani Maharaj Satta chart and daily records on Rahu Satta.";
$extraStyles = "
    .market-header { background: #111827; padding: 40px 20px; text-align: center; border-bottom: 2px solid #6c5ce7; }
    .market-header h2 { color: #6c5ce7; font-size: 2.5em; text-transform: uppercase; margin-bottom: 10px; }
    .result-box { background: #1a1f3a; border: 2px solid #6c5ce7; padding: 20px; border-radius: 12px; max-width: 300px; margin: 20px auto; text-align: center; box-shadow: 0 0 20px rgba(108, 92, 231, 0.2); }
    .result-number { font-size: 4em; font-weight: 800; color: #fff; margin: 10px 0; }
    .result-label { font-size: 0.9em; text-transform: uppercase; color: #6c5ce7; font-weight: bold; letter-spacing: 1px; }
    .related-markets { margin-top: 40px; padding: 20px; background: #0d1123; border-radius: 8px; border: 1px solid #1e293b; }
    .market-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 20px; }
    .market-link { background: #1a1f3a; padding: 10px; color: #00ff88; text-decoration: none; border-radius: 5px; text-align: center; font-weight: bold; border: 1px solid transparent; transition: all 0.3s; }
    .market-link:hover { border-color: #00ff88; color: #fff; background: #00ff8822; }
";
include 'includes/header.php';
?>

<div class="market-header">
    <h2>Sani Maharaj Satta</h2>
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
    <h2>Sani Maharaj Satta Live Records</h2>
    <p>Welcome to the <strong>Sani Maharaj Satta</strong> results portal. Released at 8:15 PM, Sani Maharaj Satta is a cornerstone market with a loyal following. We provide the most accurate and verified data for this draw.</p>
    
    <div class="alert">
        <strong>Nightly Schedule:</strong> The Sani Maharaj Satta winning number is revealed at 8:15 PM. Our systems update the live table instantly.
    </div>

    <h3>Sani Maharaj Satta Chart Analysis</h3>
    <p>Tracking the <strong>Sani Maharaj Satta King</strong> results over time is essential for uncovering "Jodi" patterns. Our master chart includes all historical Sani Maharaj data, presented in a clean, easy-to-read format for all analysts.</p>
</div>

<div class="content-section related-markets">
    <h3>Explore Other Popular Markets</h3>
    <div class="market-grid">
        <a href="/nabab-satta" class="market-link">Nabab Satta</a>
        <a href="/sikandar-satta" class="market-link">Sikandar Satta</a>
        <a href="/kohinoor-satta" class="market-link">Kohinoor Satta</a>
        <a href="/shri-ram-satta" class="market-link">Shri Ram Satta</a>
        <a href="/neelam-satta" class="market-link">Neelam Satta</a>
        <a href="/rahu-satta" class="market-link">Rahu Satta</a>
        <a href="/ketu-satta" class="market-link">Ketu Satta</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
