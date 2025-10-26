<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $customer_id = $_POST['customer_id'] ?: NULL;
    $title = $_POST['title'];
    $description = $_POST['description'];
    $source = $_POST['source'];
    $value = $_POST['value'] ?: 0;
    $status = $_POST['status'];

    // Database connection
    $conn = new mysqli("localhost", "root", "", "crm_system");

    // Insert into database
    $stmt = $conn->prepare(
        "INSERT INTO leads (customer_id, title, description, source, value, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssds", $customer_id, $title, $description, $source, $value, $status);
    
    if ($stmt->execute()) {
        header("Location: list.php?success=1");
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: add.php");
}
exit();
?>