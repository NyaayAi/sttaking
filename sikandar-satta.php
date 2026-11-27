<?php
require_once 'config.php';
$conn = getDBConnection();
$cityRes = $conn->query("SELECT id, city_name, result_time FROM cities WHERE city_name LIKE '%Sikandar%' LIMIT 1");
$marketData = $cityRes->fetch_assoc();
$cityId = $marketData['id'] ?? 0;
$resultTime = $marketData['result_time'] ?? '6:30 PM';
$conn->close();

$pageTitle = "Sikandar Satta Result | Sikandar Satta King Live Chart";
$pageDescription = "Check Sikandar Satta live results today at 6:30 PM. View historical Sikandar Satta charts and daily winning numbers on Rahu Satta.";
$extraStyles = "
    .market-header { background: #111827; padding: 40px 20px; text-align: center; border-bottom: 2px solid #00d4ff; }
    .market-header h2 { color: #00d4ff; font-size: 2.5em; text-transform: uppercase; margin-bottom: 10px; }
    .result-box { background: #1a1f3a; border: 2px solid #00d4ff; padding: 20px; border-radius: 12px; max-width: 300px; margin: 20px auto; text-align: center; box-shadow: 0 0 20px rgba(0, 212, 255, 0.2); }
    .result-number { font-size: 4em; font-weight: 800; color: #fff; margin: 10px 0; }
    .result-label { font-size: 0.9em; text-transform: uppercase; color: #00d4ff; font-weight: bold; letter-spacing: 1px; }
    .related-markets { margin-top: 40px; padding: 20px; background: #0d1123; border-radius: 8px; border: 1px solid #1e293b; }
    .market-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 20px; }
    .market-link { background: #1a1f3a; padding: 10px; color: #00ff88; text-decoration: none; border-radius: 5px; text-align: center; font-weight: bold; border: 1px solid transparent; transition: all 0.3s; }
    .market-link:hover { border-color: #00ff88; color: #fff; background: #00ff8822; }
";
include 'includes/header.php';
?>

<div class="market-header">
    <h2>Sikandar Satta</h2>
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
    <h2>Sikandar Satta Official Updates</h2>
    <p>Get the most accurate <strong>Sikandar Satta</strong> results right here. Sikandar Satta is legendary for its twilight draw, attracting thousands of daily enthusiasts who rely on its precise timing. Our platform provides the fastest Sikandar result updates in the industry.</p>
    
    <div class="alert">
        <strong>Daily Schedule:</strong> The Sikandar Satta result is released at exactly 6:30 PM. Our servers synchronize directly with market authorities to give you the winning number without lag.
    </div>

    <h3>Why Follow Sikandar Satta?</h3>
    <p>The <strong>Sikandar Satta King</strong> market is known for its high-reward Jodi draws. Many players use our Sikandar charts to find "cutting" numbers and predictive Haruf patterns. We maintain a full year's archive for your analytical needs.</p>
</div>

<div class="content-section related-markets">
    <h3>Explore Other Popular Markets</h3>
    <div class="market-grid">
        <a href="/nabab-satta" class="market-link">Nabab Satta</a>
        <a href="/kohinoor-satta" class="market-link">Kohinoor Satta</a>
        <a href="/shri-ram-satta" class="market-link">Shri Ram Satta</a>
        <a href="/neelam-satta" class="market-link">Neelam Satta</a>
        <a href="/rahu-satta" class="market-link">Rahu Satta</a>
        <a href="/ketu-satta" class="market-link">Ketu Satta</a>
        <a href="/sani-maharaj-satta" class="market-link">Sani Maharaj</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
