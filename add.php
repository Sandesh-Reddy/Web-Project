<?php include '../../includes/header.php'; ?>
<?php
$conn = new mysqli("localhost", "root", "", "crm_system");
$customers = $conn->query("SELECT id, name FROM customers WHERE status='Active'");
?>

<h2>Add New Lead</h2>

<form action="save.php" method="post">
    <div class="form-group">
        <label for="customer_id">Customer:</label>
        <select id="customer_id" name="customer_id">
            <option value="">-- Select Customer --</option>
            <?php while($customer = $customers->fetch_assoc()): ?>
                <option value="<?php echo $customer['id']; ?>"><?php echo $customer['name']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="title">Title: *</label>
        <input type="text" id="title" name="title" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4"></textarea>
    </div>
    
    <div class="form-group">
        <label for="source">Source:</label>
        <input type="text" id="source" name="source">
    </div>
    
    <div class="form-group">
        <label for="value">Value ($):</label>
        <input type="number" id="value" name="value" step="0.01" min="0">
    </div>
    
    <div class="form-group">
        <label for="status">Status:</label>
        <select id="status" name="status">
            <option value="New">New</option>
            <option value="Contacted">Contacted</option>
            <option value="Qualified">Qualified</option>
            <option value="Lost">Lost</option>
        </select>
    </div>
    
    <input type="submit" value="Save Lead" class="btn">
    <a href="list.php" class="btn btn-danger">Cancel</a>
</form>

<?php 
$conn->close();
include '../../includes/footer.php'; 
?>