<?php
require_once "../config/database.php";
$pageTitle = "Employees";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">
<?php include "../includes/navbar.php"; ?>

<div class="page-content">
    <div class="table-container">

        <div class="table-header">
            <h3>Employee List</h3>
            <a href="add.php" class="btn btn-primary">+ Add Employee</a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Salary</th>
                        <th>City</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $sql = "SELECT e.*,
                    GROUP_CONCAT(ep.Phone_No SEPARATOR ', ') AS Phones
                    FROM Employee e
                    LEFT JOIN Employee_Phone ep ON e.E_ID = ep.E_ID
                    GROUP BY e.E_ID
                    ORDER BY e.E_ID DESC";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $row['E_ID']; ?></td>
                        <td><?php echo htmlspecialchars($row['Name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Gender'] ?? 'N/A'); ?></td>
                        <td>৳<?php echo number_format($row['Salary'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['City'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['Phones'] ?? 'N/A'); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a class="view-btn" href="view.php?id=<?php echo $row['E_ID']; ?>">View</a>
                                <a class="edit-btn" href="edit.php?id=<?php echo $row['E_ID']; ?>">Edit</a>
                                <a class="delete-btn" href="delete.php?id=<?php echo $row['E_ID']; ?>"
                                   onclick="return confirm('Delete this employee?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr>
                        <td colspan="7" class="empty-state">No employees found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
</div>