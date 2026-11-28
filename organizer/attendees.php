<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Security check — dapat Organizer lang ang makakakita
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'Organizer'
) {
    header("Location: ../auth/login_user.php");
    exit();
}

$organizerId = (int)$_SESSION['user_id'];

// Kunin ang event_id mula sa URL
$eventId = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

if ($eventId === 0) {
    header("Location: organizer_dashboard.php");
    exit();
}

// Siguraduhin na sa organizer nga ang event na ito
$stmtCheck = mysqli_prepare($conn, "
    SELECT event_name 
    FROM events 
    WHERE event_id = ? AND organizer_id = ? 
    LIMIT 1
");
mysqli_stmt_bind_param($stmtCheck, "ii", $eventId, $organizerId);
mysqli_stmt_execute($stmtCheck);
$resultCheck = mysqli_stmt_get_result($stmtCheck);
$event = mysqli_fetch_assoc($resultCheck);
mysqli_stmt_close($stmtCheck);

if (!$event) {
    $_SESSION['error_message'] = "Event not found or you don't have permission.";
    header("Location: organizer_dashboard.php");
    exit();
}

// Kunin ang listahan ng mga sumali
$stmtAttendees = mysqli_prepare($conn, "
    SELECT 
        ep.joined_at,
        u.user_id,
        u.fullname,
        u.email,
        u.contact,
        u.organization_name,
        u.profile_pic
    FROM event_participants ep
    INNER JOIN users u ON ep.user_id = u.user_id
    WHERE ep.event_id = ?
    ORDER BY ep.joined_at ASC
");
mysqli_stmt_bind_param($stmtAttendees, "i", $eventId);
mysqli_stmt_execute($stmtAttendees);
$resultAttendees = mysqli_stmt_get_result($stmtAttendees);

$attendees = [];
while ($row = mysqli_fetch_assoc($resultAttendees)) {
    $attendees[] = $row;
}
mysqli_stmt_close($stmtAttendees);

// Function para maayos na date format
function formatDate($datetime) {
    return date('F d, Y • h:i A', strtotime($datetime));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendees: <?= htmlspecialchars($event['event_name']) ?> | Event System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">
                <i class="bi bi-people-fill text-primary"></i>
                Attendees
            </h2>
            <p class="text-muted mb-0">
                <?= htmlspecialchars($event['event_name']) ?>
            </p>
        </div>
        <div>
            <a href="organizer_dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Events
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <span><strong><?= count($attendees) ?></strong> participant<?= count($attendees) === 1 ? '' : 's' ?> joined</span>
            <?php if (!empty($attendees)): ?>
            <button class="btn btn-outline-success btn-sm" onclick="window.print()">
                <i class="bi bi-download"></i> Export / Print
            </button>
            <?php endif; ?>
        </div>

        <div class="card-body p-0">
            <?php if (empty($attendees)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-people display-4 text-muted"></i>
                    <h5 class="mt-3">No Attendees Yet</h5>
                    <p class="text-muted">No one has registered for this event yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Joined At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendees as $index => $a): ?>
                                <tr>
                                    <td><strong><?= $index + 1 ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="fw-medium">
                                                <?= htmlspecialchars($a['fullname']) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($a['email']) ?></td>
                                    <td><?= htmlspecialchars($a['contact'] ?? '—') ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <?= formatDate($a['joined_at']) ?>
                                        </small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
