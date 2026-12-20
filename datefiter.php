<?php
// your_php_file.php

// Get the selected date from the AJAX request
$selectedDate = isset($_GET['date']) ? $_GET['date'] : '';

// Database connection (already added above)
$servername = "localhost"; 
$username = "swechha"; 
$password = "Sveltose2007"; 
$dbname = "swechha"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// You might need to convert the selected date format if needed
if ($selectedDate) {
    // SQL query to count records based on different statuses and the selected date
    $query = "SELECT 
                SUM(CASE WHEN if_connected = 'Lead' THEN 1 ELSE 0 END) AS leadCount,
                SUM(CASE WHEN if_connected = 'Call Back' THEN 1 ELSE 0 END) AS callbackCount,
                SUM(CASE WHEN if_connected = 'paid' THEN 1 ELSE 0 END) AS paidCount,
                SUM(CASE WHEN if_connected = 'missed' THEN 1 ELSE 0 END) AS missedCount,
                SUM(CASE WHEN if_connected = 'connected' AND DATE(created_date) = ? THEN 1 ELSE 0 END) AS newCount,
                SUM(CASE WHEN if_connected = 'Dailed' AND DATE(created_date) = ? THEN 1 ELSE 0 END) AS dialedCount
              FROM feedback_report
              WHERE DATE(created_date) = ?";

    // Prepare the statement
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $selectedDate, $selectedDate, $selectedDate);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch the data
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Send the response as JSON
        echo json_encode([
            'newCount' => $row['newCount'],
            'dialedCount' => $row['dialedCount'],
            'leadCount' => $row['leadCount'],
            'callbackCount' => $row['callbackCount'],
            'paidCount' => $row['paidCount'],
            'missedCount' => $row['missedCount'],
        ]);
    } else {
        echo json_encode([
            'newCount' => 0,
            'dialedCount' => 0,
            'leadCount' => 0,
            'callbackCount' => 0,
            'paidCount' => 0,
            'missedCount' => 0,
        ]);
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
