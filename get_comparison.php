<?php
header('Content-Type: application/json');
require_once 'config.php';

$conn = getDBConnection();

// Get parameters
$city_ids = isset($_GET['city_ids']) ? $_GET['city_ids'] : '';
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$month = isset($_GET['month']) ? intval($_GET['month']) : date('m');

// Validate inputs
if (empty($city_ids)) {
    echo json_encode(['success' => false, 'error' => 'No city IDs provided']);
    exit;
}

// Parse city IDs
$city_ids_array = explode(',', $city_ids);
$city_ids_array = array_map('intval', $city_ids_array);
$city_ids_safe = implode(',', $city_ids_array);

// Calculate date range for the month
$start_date = date('Y-m-01', strtotime("$year-$month-01"));
$end_date = date('Y-m-t', strtotime("$year-$month-01"));

// Fetch results for all cities in the specified month
$cities_data = [];

foreach ($city_ids_array as $city_id) {
    // Get city info
    $city_query = "SELECT id, city_name FROM cities WHERE id = ? AND is_active = 1";
    $city_stmt = $conn->prepare($city_query);
    $city_stmt->bind_param("i", $city_id);
    $city_stmt->execute();
    $city_result = $city_stmt->get_result();
    
    if ($city_row = $city_result->fetch_assoc()) {
        // Get results for this city
        $results_query = "SELECT result_number, result_date, result_time 
                         FROM results 
                         WHERE city_id = ? 
                         AND result_date BETWEEN ? AND ?
                         ORDER BY result_date ASC";
        
        $results_stmt = $conn->prepare($results_query);
        $results_stmt->bind_param("iss", $city_id, $start_date, $end_date);
        $results_stmt->execute();
        $results_result = $results_stmt->get_result();
        
        $results = [];
        while ($result_row = $results_result->fetch_assoc()) {
            $results[] = [
                'result_number' => $result_row['result_number'],
                'result_date' => $result_row['result_date'],
                'result_time' => $result_row['result_time']
            ];
        }
        
        $cities_data[] = [
            'id' => $city_row['id'],
            'city_name' => $city_row['city_name'],
            'results' => $results
        ];
        
        $results_stmt->close();
    }
    
    $city_stmt->close();
}

echo json_encode([
    'success' => true,
    'cities' => $cities_data,
    'year' => $year,
    'month' => $month
]);

$conn->close();
?>