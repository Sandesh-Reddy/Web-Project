<?php include '../../includes/header.php'; ?>
<?php
$conn = new mysqli("localhost", "root", "", "crm_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<h2>Sales Reports</h2>

<div class="dashboard-cards">
    <?php
    // Lead status report
    $result = $conn->query(
        "SELECT status, COUNT(*) as count FROM leads GROUP BY status"
    );
    
    $totalLeads = 0;
    $leadData = [];
    while($row = $result->fetch_assoc()) {
        $leadData[] = $row;
        $totalLeads += $row['count'];
    }
    
    foreach($leadData as $lead) {
        $percentage = $totalLeads > 0 ? round(($lead['count'] / $totalLeads) * 100, 1) : 0;
        echo "<div class='card'>
                <h3>{$lead['status']} Leads</h3>
                <div class='number'>{$lead['count']}</div>
                <small>{$percentage}% of total</small>
              </div>";
    }
    ?>
</div>

<h3>Lead Status Distribution</h3>
<table class="table">
    <thead>
        <tr>
            <th>Status</th>
            <th>Count</th>
            <th>Percentage</th>
            <th>Progress</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach($leadData as $lead) {
            $percentage = $totalLeads > 0 ? round(($lead['count'] / $totalLeads) * 100, 1) : 0;
            echo "<tr>
                    <td>{$lead['status']}</td>
                    <td>{$lead['count']}</td>
                    <td>{$percentage}%</td>
                    <td>
                        <div style='background: #ecf0f1; border-radius: 10px; height: 20px; width: 100%;'>
                            <div style='background: #3498db; height: 100%; border-radius: 10px; width: {$percentage}%;'></div>
                        </div>
                    </td>
                  </tr>";
        }
        ?>
    </tbody>
</table>

<h3>Recent Customer Activities</h3>
<table class="table">
    <thead>
        <tr>
            <th>Customer</th>
            <th>Last Contact</th>
            <th>Type</th>
            <th>Subject</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query(
            "SELECT c.name, com.type, com.subject, com.communication_date 
             FROM communications com 
             JOIN customers c ON com.customer_id = c.id 
             ORDER BY com.communication_date DESC LIMIT 10"
        );
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['communication_date']}</td>
                        <td>{$row['type']}</td>
                        <td>{$row['subject']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No recent activities</td></tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>

<?php include '../../includes/footer.php'; ?>