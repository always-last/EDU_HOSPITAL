
<?php
session_start();

if (!isset($_SESSION['hospital_user'])) {
    header("Location: index.php");
    exit;
}

require_once "config/database.php";

function getCount($conn, $table) {
    $allowed = [
        "patient", "employee", "doctor", "nurse",
        "receptionist", "consultation", "rooms",
        "room_assignment", "test_report", "records", "bills"
    ];

    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    try {
        $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");
        return (int)$result->fetch_assoc()['total'];
    } catch (Throwable $e) {
        return 0;
    }
}

/* STATISTICS */

$patients = getCount($conn, "patient");
$doctors = getCount($conn, "doctor");
$nurses = getCount($conn, "nurse");
$receptionists = getCount($conn, "receptionist");

$totalRooms = getCount($conn, "rooms");
$consultations = getCount($conn, "consultation");
$reports = getCount($conn, "test_report");
$bills = getCount($conn, "bills");

/* ROOM AVAILABILITY */

$occupiedRooms = 0;
$availableRooms = 0;

try {
    $roomResult = $conn->query("
        SELECT
            COUNT(*) AS total,
            COALESCE(SUM(
                CASE WHEN occupied_count > 0 THEN 1 ELSE 0 END
            ), 0) AS occupied
        FROM (
            SELECT
                r.R_ID,
                COUNT(ra.P_ID) AS occupied_count
            FROM rooms r
            LEFT JOIN room_assignment ra
                ON r.R_ID = ra.R_ID
            GROUP BY r.R_ID
        ) AS room_status
    ");

    if ($roomResult) {
        $roomData = $roomResult->fetch_assoc();

        $totalRooms = (int)$roomData['total'];
        $occupiedRooms = (int)$roomData['occupied'];
        $availableRooms = max(0, $totalRooms - $occupiedRooms);
    }

} catch (Throwable $e) {
    $occupiedRooms = 0;
    $availableRooms = 0;
}

$roomPercentage = $totalRooms > 0
    ? round(($occupiedRooms / $totalRooms) * 100)
    : 0;

/* RECENT PATIENTS */

$recentPatients = [];

try {
    $patientResult = $conn->query("
        SELECT P_ID, Name, DOB, Gender
        FROM patient
        ORDER BY P_ID DESC
        LIMIT 5
    ");

    if ($patientResult) {
        while ($row = $patientResult->fetch_assoc()) {
            $recentPatients[] = $row;
        }
    }

} catch (Throwable $e) {
    $recentPatients = [];
}

/* RECENT CONSULTATIONS */

$recentConsultations = [];

try {
    $consultationResult = $conn->query("
        SELECT
            c.P_ID,
            c.E_ID,
            c.Consult_Date,
            p.Name AS PatientName,
            e.Name AS DoctorName
        FROM consultation c
        LEFT JOIN patient p ON c.P_ID = p.P_ID
        LEFT JOIN employee e ON c.E_ID = e.E_ID
        ORDER BY c.Consult_Date DESC
        LIMIT 5
    ");

    if ($consultationResult) {
        while ($row = $consultationResult->fetch_assoc()) {
            $recentConsultations[] = $row;
        }
    }

} catch (Throwable $e) {
    $recentConsultations = [];
}

$pageTitle = "Dashboard";

include "includes/header.php";
include "includes/sidebar.php";
?>

<div class="main-content">

    <?php include "includes/navbar.php"; ?>

    <div class="page-content">

        <!-- WELCOME SECTION -->

        <div class="welcome-section">

            <div class="welcome-text">
                <span class="welcome-label">HOSPITAL ADMINISTRATION</span>

                <h1>Welcome to EDU Hospital </h1>

                <p>
                    Manage patients, doctors and more efficiently.
                </p>
            </div>

            <div class="date-display">
                <span>📅</span>
                <?php echo date("l, d F Y"); ?>
            </div>

        </div>

        <!-- STATISTICS -->

        <div class="stats-grid">

            <div class="stat-card patients-card">

                <div class="stat-icon">♙</div>

                <div class="stat-info">
                    <p>Total Patients</p>
                    <h2><?php echo $patients; ?></h2>
                </div>

                <span class="card-arrow">→</span>

            </div>

            <div class="stat-card doctors-card">

                <div class="stat-icon">⚕</div>

                <div class="stat-info">
                    <p>Total Doctors</p>
                    <h2><?php echo $doctors; ?></h2>
                </div>

                <span class="card-arrow">→</span>

            </div>

            <div class="stat-card nurses-card">

                <div class="stat-icon">✚</div>

                <div class="stat-info">
                    <p>Total Nurses</p>
                    <h2><?php echo $nurses; ?></h2>
                </div>

                <span class="card-arrow">→</span>

            </div>

            <div class="stat-card receptionists-card">

                <div class="stat-icon">♟</div>

                <div class="stat-info">
                    <p>Receptionists</p>
                    <h2><?php echo $receptionists; ?></h2>
                </div>

                <span class="card-arrow">→</span>

            </div>

        </div>

        <!-- ROOM AND CONSULTATION SECTION -->

        <div class="dashboard-grid">

            <!-- ROOM AVAILABILITY -->

            <div class="dashboard-panel room-panel">

                <div class="panel-header">
                    <h3>▥ Room Availability</h3>
                    <a href="rooms/index.php">View All →</a>
                </div>

                <div class="room-chart-area">

                    <div class="donut-chart"
                         style="--occupied: <?php echo $roomPercentage; ?>%;">

                        <div class="donut-inner">

                            <h2><?php echo $totalRooms; ?></h2>

                            <span>Total Rooms</span>

                        </div>

                    </div>

                    <div class="room-legend">

                        <div class="legend-item">

                            <span class="legend-dot available-dot"></span>

                            <div>
                                <span>Available</span>
                                <strong><?php echo $availableRooms; ?></strong>
                            </div>

                        </div>

                        <div class="legend-item">

                            <span class="legend-dot occupied-dot"></span>

                            <div>
                                <span>Occupied</span>
                                <strong><?php echo $occupiedRooms; ?></strong>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CONSULTATION SUMMARY -->

            <div class="dashboard-panel overview-panel">

                <div class="panel-header">
                    <h3>Hospital Overview</h3>
                    <span class="overview-icon">↗</span>
                </div>

                <div class="overview-items">

                    <div class="overview-item">
                        <div class="overview-symbol blue-bg">☷</div>
                        <div>
                            <span>Total Consultations</span>
                            <h2><?php echo $consultations; ?></h2>
                        </div>
                    </div>

                    <div class="overview-item">
                        <div class="overview-symbol purple-bg">⚕</div>
                        <div>
                            <span>Test Reports</span>
                            <h2><?php echo $reports; ?></h2>
                        </div>
                    </div>

                    <div class="overview-item">
                        <div class="overview-symbol orange-bg">৳</div>
                        <div>
                            <span>Total Bills</span>
                            <h2><?php echo $bills; ?></h2>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- RECENT PATIENTS -->

        <div class="dashboard-panel patients-panel">

            <div class="panel-header colored-header blue-header">

                <h3>♙ Recent Patients</h3>

                <a href="patients/index.php">View All →</a>

            </div>

            <div class="table-responsive">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Name</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($recentPatients)): ?>

                        <?php foreach ($recentPatients as $patient): ?>

                            <tr>

                                <td>
                                    <span class="id-badge">
                                        P-<?php echo (int)$patient['P_ID']; ?>
                                    </span>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($patient['Name']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($patient['DOB']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($patient['Gender'] ?? 'N/A'); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty-message">
                                No patients found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- RECENT CONSULTATIONS -->

        <div class="dashboard-panel consultations-panel">

            <div class="panel-header colored-header purple-header">

                <h3>⚕ Recent Consultations</h3>

                <a href="consultations/index.php">View All →</a>

            </div>

            <div class="table-responsive">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($recentConsultations)): ?>

                        <?php foreach ($recentConsultations as $consultation): ?>

                            <tr>

                                <td>
                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime($consultation['Consult_Date'])
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $consultation['PatientName'] ?? 'N/A'
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $consultation['DoctorName'] ?? 'N/A'
                                    ); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="3" class="empty-message">
                                No consultations found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- QUICK ACTIONS -->

        <div class="dashboard-panel quick-panel">

            <div class="panel-header">
                <h3>Quick Actions</h3>
            </div>

            <div class="quick-actions">

                <a href="patients/add.php" class="quick-action">
                    <span class="quick-icon blue">♙</span>
                    <span>Add Patient</span>
                    <span class="quick-arrow">→</span>
                </a>

                <a href="employees/add.php" class="quick-action">
                    <span class="quick-icon green">♟</span>
                    <span>Add Employee</span>
                    <span class="quick-arrow">→</span>
                </a>

                <a href="consultations/add.php" class="quick-action">
                    <span class="quick-icon purple">☷</span>
                    <span>New Consultation</span>
                    <span class="quick-arrow">→</span>
                </a>

                <a href="rooms/add.php" class="quick-action">
                    <span class="quick-icon orange">▣</span>
                    <span>Add Room</span>
                    <span class="quick-arrow">→</span>
                </a>

                <a href="room_assignments/assign.php" class="quick-action">
                    <span class="quick-icon green">⌂</span>
                    <span>Assign Room</span>
                    <span class="quick-arrow">→</span>
                </a>

                <a href="billing/add.php" class="quick-action">
                    <span class="quick-icon blue">৳</span>
                    <span>Create Bill</span>
                    <span class="quick-arrow">→</span>
                </a>

            </div>

        </div>

    </div>

    <?php include "includes/footer.php"; ?>

</div>

<?php $conn->close(); ?>
