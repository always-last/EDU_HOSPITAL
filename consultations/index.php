<?php
require_once "../config/database.php";
$pageTitle = "Consultations";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="table-container">
    <div class="table-header"><h3>Consultation List</h3><a href="add.php" class="btn btn-primary">+ Add Consultation</a></div>
    <div class="table-responsive">
    <table class="data-table">
        <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php
        $sql = "SELECT c.*, p.Name AS PatientName, e.Name AS DoctorName
                FROM Consultation c
                JOIN Patient p ON c.P_ID=p.P_ID
                JOIN Employee e ON c.E_ID=e.E_ID
                ORDER BY c.Consult_Date DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['PatientName']); ?></td>
            <td><?php echo htmlspecialchars($row['DoctorName']); ?></td>
            <td><?php echo htmlspecialchars($row['Consult_Date']); ?></td>
            <td><div class="action-buttons">
                <a class="view-btn" href="view.php?p_id=<?php echo $row['P_ID']; ?>&e_id=<?php echo $row['E_ID']; ?>&date=<?php echo urlencode($row['Consult_Date']); ?>">View</a>
                <a class="delete-btn" href="delete.php?p_id=<?php echo $row['P_ID']; ?>&e_id=<?php echo $row['E_ID']; ?>&date=<?php echo urlencode($row['Consult_Date']); ?>" onclick="return confirm('Delete this consultation?')">Delete</a>
            </div></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="4" class="empty-state">No consultations found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>