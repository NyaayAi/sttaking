<?php
require_once 'config.php';
header('Content-Type: application/json');

// Check if city_id is provided
if (!isset($_GET['city_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'City ID is required',
        'error' => 'Missing city_id parameter'
    ]);
    exit;
}

$city_id = intval($_GET['city_id']);
$year = isset($_GET['year']) ? intval($_GET['year']) : null;
$month = isset($_GET['month']) ? intval($_GET['month']) : null;

// Validate city_id
if ($city_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid City ID',
        'error' => 'City ID must be a positive integer'
    ]);
    exit;
}

try {
    $conn = getDBConnection();
    
    // Verify city exists and get city details including result_time
    $cityCheckQuery = "SELECT id, city_name, result_time FROM cities WHERE id = ?";
    $cityStmt = $conn->prepare($cityCheckQuery);
    if (!$cityStmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $cityStmt->bind_param("i", $city_id);
    if (!$cityStmt->execute()) {
        throw new Exception("Execute failed: " . $cityStmt->error);
    }
    
    $cityResult = $cityStmt->get_result();
    $cityData = $cityResult->fetch_assoc();
    $cityStmt->close();
    
    if (!$cityData) {
        echo json_encode([
            'success' => false,
            'message' => 'City not found',
            'error' => 'The specified city does not exist',
            'city_id' => $city_id
        ]);
        exit;
    }
    
    // Build the query based on filters
    if ($year && $month) {
        // Validate year and month
        if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
            throw new Exception("Invalid year or month values");
        }
        
        // Get results for specific month and year
        $query = "SELECT 
                    id,
                    city_id,
                    result_number,
                    result_date,
                    result_time,
                    created_at
                  FROM results 
                  WHERE city_id = ? 
                  AND YEAR(result_date) = ? 
                  AND MONTH(result_date) = ?
                  ORDER BY result_date DESC, result_time DESC";
        
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        if (!$stmt->bind_param("iii", $city_id, $year, $month)) {
            throw new Exception("Bind param failed: " . $stmt->error);
        }
    } else {
        // Get last 30 days results (default)
        $query = "SELECT 
                    id,
                    city_id,
                    result_number,
                    result_date,
                    result_time,
                    created_at
                  FROM results 
                  WHERE city_id = ? 
                  ORDER BY result_date DESC, result_time DESC 
                  LIMIT 30";
        
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        if (!$stmt->bind_param("i", $city_id)) {
            throw new Exception("Bind param failed: " . $stmt->error);
        }
    }
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $results = [];
    
    while ($row = $result->fetch_assoc()) {
        $results[] = [
            'id' => intval($row['id']),
            'city_id' => intval($row['city_id']),
            'result_number' => $row['result_number'],
            'result_date' => $row['result_date'],
            'result_time' => $row['result_time'],
            'created_at' => $row['created_at']
        ];
    }
    
    $stmt->close();
    
    // Return successful response with city result_time
    echo json_encode([
        'success' => true,
        'message' => 'Results fetched successfully',
        'city' => [
            'id' => intval($cityData['id']),
            'name' => $cityData['city_name'],
            'result_time' => $cityData['result_time']  // Include city's scheduled result time
        ],
        'results' => $results,
        'count' => count($results),
        'filter' => [
            'year' => $year,
            'month' => $month
        ],
        'total_days_in_month' => $year && $month ? cal_days_in_month(CAL_GREGORIAN, $month, $year) : null
    ]);
    
    $conn->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching results',
        'error' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}
?>
