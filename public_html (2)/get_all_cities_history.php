<?php
require_once 'config.php';

header('Content-Type: application/json');

$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$month = isset($_GET['month']) ? intval($_GET['month']) : date('m');

$conn = getDBConnection();

// Get all active cities
$cities_query = $conn->query("SELECT id, city_name FROM cities WHERE is_active = 1 ORDER BY display_order ASC");
$cities = [];
while ($city = $cities_query->fetch_assoc()) {
    $cities[] = $city;
}

// Get results for all cities for the specified month/year
$results_query = $conn->prepare("
    SELECT 
        city_id,
        DAY(result_date) as day,
        result_number
    FROM results 
    WHERE YEAR(result_date) = ? 
    AND MONTH(result_date) = ?
    ORDER BY result_date ASC
");
$results_query->bind_param("ii", $year, $month);
$results_query->execute();
$results_result = $results_query->get_result();

// Organize results by day and city
$results_by_day = [];
while ($row = $results_result->fetch_assoc()) {
    $day = $row['day'];
    $city_id = $row['city_id'];
    
    if (!isset($results_by_day[$day])) {
        $results_by_day[$day] = [];
    }
    
    $results_by_day[$day][$city_id] = $row['result_number'];
}

// Get number of days in the month
$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);

echo json_encode([
    'success' => true,
    'year' => $year,
    'month' => $month,
    'days_in_month' => $days_in_month,
    'cities' => $cities,
    'results' => $results_by_day
]);

$results_query->close();
$conn->close();
?>