<?php
// delete.php

// Function to sanitize input
function sanitizeInput($input) {
    // You can add your own sanitation logic here
    return $input;
}

include("db.php");

if (isset($_GET['table']) && isset($_GET['id'])) {
    $table = sanitizeInput($_GET['table']);
    $id = sanitizeInput($_GET['id']);

    // Remove the last 's' from the table name
    $singularTableName = rtrim($table, 's');

    // Constructing the actual field name
    if ($table === 'login_tb') {
        $idField = 'user_id'; // Field name for login_tb
    } elseif ($table === 'selected_items') {
        $idField = 'selected_items_id'; // Field name for selected_items
    } else {
        $idField = $singularTableName . "_id"; // Standard pattern for other tables
    }

    $sql = "DELETE FROM $table WHERE $idField = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid parameters";
}

// Close connection
$conn->close();
?>
