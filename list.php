<?php include '../../includes/header.php'; ?>
<?php
$conn = new mysqli("localhost", "root", "", "crm_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<h2>Sales Leads</h2>
<a href="add.php" class="btn">Add New Lead</a>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Title</th>
            <th>Value</th>
            <th>Status</th>
            <th>Created Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query(
            "SELECT l.*, c.name as customer_name FROM leads l 
             LEFT JOIN customers c ON l.customer_id = c.id 
             ORDER BY l.created_date DESC"
        );
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $status_color = [
                    'New' => '#3498db',
                    'Contacted' => '#f39c12',
                    'Qualified' => '#27ae60',
                    'Lost' => '#e74c3c'
                ];
                
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>" . ($row['customer_name'] ?: 'N/A') . "</td>
                        <td>{$row['title']}</td>
                        <td>$" . number_format($row['value'], 2) . "</td>
                        <td><span style='color: {$status_color[$row['status']]}'>{$row['status']}</span></td>
                        <td>{$row['created_date']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}' class='btn'>Edit</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No leads found. <a href='add.php'>Add your first lead</a></td></tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>

<?php include '../../includes/footer.php'; ?>