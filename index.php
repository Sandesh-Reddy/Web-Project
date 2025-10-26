<?php include 'includes/header.php'; ?>
<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "crm_system");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<h2>Dashboard</h2>

<div class="dashboard-cards">
    <?php
    // Get counts for dashboard
    $customerCount = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
    $leadCount = $conn->query("SELECT COUNT(*) as count FROM leads")->fetch_assoc()['count'];
    $newLeads = $conn->query("SELECT COUNT(*) as count FROM leads WHERE status='New'")->fetch_assoc()['count'];
    ?>
    
    <div class="card">
        <h3>Total Customers</h3>
        <div class="number"><?php echo $customerCount; ?></div>
    </div>
    
    <div class="card">
        <h3>Total Leads</h3>
        <div class="number"><?php echo $leadCount; ?></div>
    </div>
    
    <div class="card">
        <h3>New Leads</h3>
        <div class="number"><?php echo $newLeads; ?></div>
    </div>
</div>

<h3>Recent Activities</h3>
<table class="table">
    <thead>
        <tr>
            <th>Customer</th>
            <th>Activity</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query(
            "SELECT c.name, com.type, com.subject, com.communication_date 
             FROM communications com 
             JOIN customers c ON com.customer_id = c.id 
             ORDER BY com.communication_date DESC LIMIT 5"
        );
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['type']}: {$row['subject']}</td>
                        <td>{$row['communication_date']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No activities found</td></tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>