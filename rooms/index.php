<?php
require_once "../config/database.php";

$pageTitle = "Rooms";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
    <div class="table-container">
        <div class="table-header">
            <h3>Room List</h3>
            <a href="add.php" class="btn btn-primary">+ Add Room</a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Room ID</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Availability</th>
                        <th>Nurse</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
         $sql = "SELECT
                     r.R_ID,
                     r.Type,
                    r.Capacity,
                    r.Availability,
                    e.Name AS NurseName
        FROM rooms r
        LEFT JOIN nurse n
            ON r.E_ID = n.E_ID
        LEFT JOIN employee e
            ON n.E_ID = e.E_ID
        ORDER BY r.R_ID DESC";

$result = $conn->query($sql);

                if ($result && $result->num_rows):
                    while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $row['R_ID']; ?></td>
                        <td><?php echo htmlspecialchars($row['Type']); ?></td>
                        <td><?php echo $row['Capacity']; ?></td>
                        <td><?php echo htmlspecialchars($row['Availability']); ?></td>
                        <td><?php echo htmlspecialchars($row['NurseName'] ?? 'Not assigned'); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a class="edit-btn" href="edit.php?id=<?php echo $row['R_ID']; ?>">Edit</a>
                                <a class="delete-btn"
                                   href="delete.php?id=<?php echo $row['R_ID']; ?>"
                                   onclick="return confirm('Delete this room?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr><td colspan="6" class="empty-state">No rooms found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
</div>