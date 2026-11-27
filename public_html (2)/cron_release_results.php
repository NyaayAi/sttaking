<?php
/**
 * Auto-Release Results Cron Job
 * 
 * This script should be run every minute via cron job
 * Add to crontab: * * * * * php /path/to/cron_release_results.php
 * 
 * Or in Hostinger: Set up a cron job in control panel to run every minute
 */

require_once 'config.php';

$conn = getDBConnection();
$current_time = date('Y-m-d H:i:s');

// Find results that are scheduled but not released yet
$query = "
    SELECT id, city_id, result_number, scheduled_release_time
    FROM results
    WHERE is_released = 0
    AND scheduled_release_time IS NOT NULL
    AND scheduled_release_time <= ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $current_time);
$stmt->execute();
$results_to_release = $stmt->get_result();

$released_count = 0;

while ($result = $results_to_release->fetch_assoc()) {
    $result_id = $result['id'];
    $result_time = date('H:i:s', strtotime($result['scheduled_release_time']));
    
    // Update result to released
    $update = $conn->prepare("
        UPDATE results 
        SET is_released = 1,
            released_at = ?,
            result_time = ?
        WHERE id = ?
    ");
    $update->bind_param("ssi", $current_time, $result_time, $result_id);
    
    if ($update->execute()) {
        $released_count++;
        echo "Released result ID: $result_id at $current_time\n";
    }
    $update->close();
}

if ($released_count > 0) {
    echo "Total results released: $released_count\n";
} else {
    echo "No results to release at this time.\n";
}

$stmt->close();
$conn->close();

// Log the execution
$log_file = __DIR__ . '/logs/cron_release.log';
$log_dir = dirname($log_file);
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}
file_put_contents($log_file, date('Y-m-d H:i:s') . " - Released: $released_count\n", FILE_APPEND);
?>