<?php
require_once "../config/database.php";
$pageTitle = "Receptionists";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="table-container">
    <div class="table-header"><h3>Receptionist List</h3><a href="add.php" class="btn btn-primary">+ Add Receptionist</a></div>
    <div class="table-responsive">
    <table class="data-table">
        <thead><tr><th>ID</th><th>Name</th><th>Gender</th><th>Salary</th><th>Actions</th></tr></thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT e.* FROM Receptionist r JOIN Employee e ON r.E_ID=e.E_ID ORDER BY e.E_ID DESC");
        if ($result && $result->num_rows):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['E_ID']; ?></td>
            <td><?php echo htmlspecialchars($row['Name']); ?></td>
            <td><?php echo htmlspecialchars($row['Gender'] ?? 'N/A'); ?></td>
            <td>৳<?php echo number_format($row['Salary'],2); ?></td>
            <td><div class="action-buttons">
                <a class="view-btn" href="view.php?id=<?php echo $row['E_ID']; ?>">View</a>
                <a class="edit-btn" href="edit.php?id=<?php echo $row['E_ID']; ?>">Edit</a>
            </div></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="5" class="empty-state">No receptionists found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>