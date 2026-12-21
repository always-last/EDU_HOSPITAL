<?php
require_once "../config/database.php";
$pageTitle = "Doctors";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="table-container">
    <div class="table-header">
        <h3>Doctor List</h3>
        <a href="add.php" class="btn btn-primary">+ Add Doctor</a>
    </div>
    <div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Department</th>
                <th>Qualification</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query(
            "SELECT d.E_ID, e.Name, d.Dept, d.Qualification
             FROM Doctor d JOIN Employee e ON d.E_ID=e.E_ID
             ORDER BY d.E_ID DESC"
        );
        if ($result && $result->num_rows):
            while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?php echo $row['E_ID']; ?></td>
                <td><?php echo htmlspecialchars($row['Name']); ?></td>
                <td><?php echo htmlspecialchars($row['Dept']); ?></td>
                <td><?php echo htmlspecialchars($row['Qualification'] ?? 'N/A'); ?></td>
                <td>
                    <div class="action-buttons">
                        <a class="view-btn" href="view.php?id=<?php echo $row['E_ID']; ?>">View</a>
                        <a class="edit-btn" href="edit.php?id=<?php echo $row['E_ID']; ?>">Edit</a>
                    </div>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="5" class="empty-state">No doctors found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>