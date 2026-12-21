<?php
require_once "../config/database.php";

$pageTitle = "Billing";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="table-container">
    <div class="table-header">
        <h3>Billing Records</h3>
        <a href="add.php" class="btn btn-primary">+ Create Bill</a>
    </div>

    <div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Bill ID</th>
                <th>Patient ID</th>
                <th>Patient Name</th>
                <th>Amount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT
            b.B_ID,
            b.P_ID,
            p.Name AS PatientName,
            b.Amount
        FROM bills b
        INNER JOIN patient p ON b.P_ID = p.P_ID
        ORDER BY b.B_ID DESC";
		$result = $conn->query($sql);

        if ($result && $result->num_rows):
            while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?php echo $row['B_ID']; ?></td>
                <td><?php echo $row['P_ID']; ?></td>
                <td><?php echo htmlspecialchars($row['PatientName']); ?></td>
                <td>৳<?php echo number_format($row['Amount'], 2); ?></td>
                <td>
                    <div class="action-buttons">
                        <a class="view-btn" href="view.php?id=<?php echo $row['B_ID']; ?>">View</a>
                        <a class="delete-btn"
                           href="delete.php?id=<?php echo $row['B_ID']; ?>"
                           onclick="return confirm('Delete this bill?')">Delete</a>
                    </div>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="5" class="empty-state">No bills found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>
