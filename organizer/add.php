
<?php
session_start();

require_once __DIR__ . '/../config/db.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'Organizer'
) {
    header("Location: login_user.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

require_once __DIR__ . '/notification_center.php';
$notificationCenter = organizer_notification_center($conn, $user_id);

/* =========================================================
   ALLOWED CATEGORIES
========================================================= */
/* =========================================================
   ALLOWED CATEGORIES
========================================================= */

/* =========================================================
   ALLOWED CATEGORIES
========================================================= */

$allowed_categories = [
    'Wedding',
    'Party',
    'Meeting',
    'Seminar',
    'Workshop',
    'Community Event'
];

$categoryFromUrl = trim($_GET['category'] ?? '');
$categoryLocked = ($categoryFromUrl !== '');

if (
    $categoryLocked &&
    !in_array($categoryFromUrl, $allowed_categories, true)
) {
    header("Location: all_events.php?error=invalid_category");
    exit();
}

$category = $categoryLocked ? $categoryFromUrl : '';
/* =========================================================
   FORM PROCESSING
========================================================= */

$error = '';

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    !isset($_POST['notification_action'])
) {

   if ($categoryLocked) {
    // Kapag galing sa category page, fixed ang category.
    $category = $categoryFromUrl;
} else {
    // Kapag galing sa All Events, manggagaling sa dropdown.
    $category = trim($_POST['category'] ?? '');
}

    $event_name  = trim($_POST['event_name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $event_date = str_replace(
        'T',
        ' ',
        trim($_POST['event_date'] ?? '')
    );

    $end_date = str_replace(
        'T',
        ' ',
        trim($_POST['end_date'] ?? '')
    );

    $location = trim($_POST['location'] ?? '');
    $status   = trim($_POST['status'] ?? 'Upcoming');

    $allowed_statuses = [
        'Upcoming',
        'Ongoing',
        'Ended'
    ];

    /* =====================================================
       VALIDATION
    ===================================================== */

    if (!in_array($category, $allowed_categories, true)) {
        $error = 'Please select a valid event category.';
    }

    if (
        !$error &&
        (
            $event_name === '' ||
            $description === '' ||
            $event_date === '' ||
            $end_date === '' ||
            $location === ''
        )
    ) {
        $error = 'Please complete all required event details.';
    }

    if (
        !$error &&
        !in_array($status, $allowed_statuses, true)
    ) {
        $error = 'Invalid event status selected.';
    }

    if (
        !$error &&
        (
            strtotime($event_date) === false ||
            strtotime($end_date) === false ||
            strtotime($end_date) <= strtotime($event_date)
        )
    ) {
        $error = 'The event end date and time must be after the start date and time.';
    }

    /* =====================================================
       IMAGE UPLOAD
    ===================================================== */

    $event_image_path = null;
    $uploadedFilePath = null;

    if (
        !$error &&
        isset($_FILES['event_image']) &&
        $_FILES['event_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['event_image']['error'] !== UPLOAD_ERR_OK) {

            $error = 'Image upload failed. Please try again.';

        } else {

            $upload_dir = __DIR__ . '/../uploads/events/';

            if (!is_dir($upload_dir)) {
                if (
                    !mkdir($upload_dir, 0755, true) &&
                    !is_dir($upload_dir)
                ) {
                    $error = 'Unable to create the event upload folder.';
                }
            }

            if (!$error) {

                $file_ext = strtolower(
                    pathinfo(
                        $_FILES['event_image']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];

                if (!in_array($file_ext, $allowed_exts, true)) {

                    $error = 'Only JPG, PNG, and WebP images are allowed.';

                } else {

                    $filename = 'event_' .
                        time() . '_' .
                        bin2hex(random_bytes(4)) .
                        '.' . $file_ext;

                    $destination = $upload_dir . $filename;

                    if (
                        move_uploaded_file(
                            $_FILES['event_image']['tmp_name'],
                            $destination
                        )
                    ) {
                        $event_image_path = 'uploads/events/' . $filename;
                        $uploadedFilePath = $destination;
                    } else {
                        $error = 'Unable to upload the image. Please check the folder permissions.';
                    }
                }
            }
        }
    }

    /* =====================================================
       INSERT EVENT
    ===================================================== */

    if (!$error) {

        $sql = "
            INSERT INTO events
            (
                event_name,
                description,
                category,
                event_date,
                end_date,
                location,
                status,
                organizer_id,
                event_image,
                approval_status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                'sssssssis',
                $event_name,
                $description,
                $category,
                $event_date,
                $end_date,
                $location,
                $status,
                $user_id,
                $event_image_path
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header(
                    "Location: category_events.php?category=" .
                    urlencode($category) .
                    "&success=created"
                );
                exit();

            } else {

                mysqli_stmt_close($stmt);

                if (
                    $uploadedFilePath !== null &&
                    file_exists($uploadedFilePath)
                ) {
                    unlink($uploadedFilePath);
                }

                $error = 'Unable to create the event. Please try again.';
            }

        } else {

            if (
                $uploadedFilePath !== null &&
                file_exists($uploadedFilePath)
            ) {
                unlink($uploadedFilePath);
            }

            $error = 'Unable to prepare the event submission. Please try again.';
        }
    }
}
/* =========================================================
   ORGANIZER INFORMATION
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "SELECT firstname, fullname
     FROM users
     WHERE user_id = ?
     LIMIT 1"
);

$organizerName = 'Organizer';

if ($stmt) {

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user_data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if ($user_data) {

        $organizerName = trim($user_data['fullname'] ?? '');

        if ($organizerName === '') {
            $organizerName = trim($user_data['firstname'] ?? '');
        }

        if ($organizerName === '') {
            $organizerName = 'Organizer';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
    <?= $categoryLocked
        ? 'Create ' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . ' Event'
        : 'Create Event'; ?>
    - Event System
</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <link
        rel="stylesheet"
        href="../assets/css/organizer/add.css"
    >

</head>

<body class="organizer-layout">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <!-- =====================================================
         TOP NAVBAR
    ====================================================== -->

    <nav class="top-navbar">

        <button
            type="button"
            class="menu-btn"
            onclick="toggleSidebar()"
            aria-label="Open menu"
        >
            <i class="bi bi-list"></i>
        </button>

        <a
    href="<?= $categoryLocked
        ? 'category_events.php?category=' . urlencode($category)
        : 'all_events.php'; ?>"
    class="btn-back"
>
    <i class="bi bi-arrow-left me-1"></i>

    <?= $categoryLocked
        ? 'Back to ' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8')
        : 'Back to All Events'; ?>
</a>

        <span class="add-topbar-title">
            Create Event
        </span>

        <div class="topbar-spacer"></div>

        <?php require __DIR__ . '/notification_menu.php'; ?>

        <div class="topbar-user">

            <div class="topbar-avatar">
                <?= htmlspecialchars(
                    strtoupper(substr($organizerName, 0, 1)),
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </div>

            <span>
                <?= htmlspecialchars($organizerName, ENT_QUOTES, 'UTF-8'); ?>
            </span>

            <i class="bi bi-chevron-down"></i>

        </div>

    </nav>

    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->

    <main class="main-content add-page-content">

        <div class="add-hero">
    <div>
        <h1>
            <i class="bi bi-calendar-plus me-2"></i>

            <?= $categoryLocked
                ? 'Create ' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . ' Event'
                : 'Create Event'; ?>
        </h1>

        <p>
            <?php if ($categoryLocked): ?>
                You are creating an event under the
                <strong>
                    <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>
                </strong>
                category.
            <?php else: ?>
                Fill in the event details and select your preferred event category.
            <?php endif; ?>
        </p>
    </div>
</div>

        <div class="add-form-wrap">

            <div class="form-card">

                <!-- ERROR MESSAGE -->

                <?php if ($error !== ''): ?>

                    <div class="alert alert-danger alert-dismissible fade show" role="alert">

                        <i class="bi bi-exclamation-circle-fill me-2"></i>

                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"
                        ></button>

                    </div>

                <?php endif; ?>

                <!-- =================================================
                     CREATE EVENT FORM
                ================================================== -->

                <form
                    method="POST"
                    action="add.php?category=<?= urlencode($category); ?>"
                    autocomplete="off"
                    enctype="multipart/form-data"
                >

                    <div class="form-group">

                        <label for="event_name">
                            Event Name
                        </label>

                        <input
                            type="text"
                            id="event_name"
                            name="event_name"
                            placeholder="Enter event name"
                            value="<?= htmlspecialchars($_POST['event_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Enter event description..."
                            rows="4"
                            required
                        ><?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

                    </div>

                    <div class="form-row">

                        <div class="form-group">

                            <label for="event_date">
                                Start Date &amp; Time
                            </label>

                            <input
                                type="datetime-local"
                                id="event_date"
                                name="event_date"
                                value="<?= htmlspecialchars($_POST['event_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="end_date">
                                End Date &amp; Time
                            </label>

                            <input
                                type="datetime-local"
                                id="end_date"
                                name="end_date"
                                value="<?= htmlspecialchars($_POST['end_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                required
                            >

                        </div>

                    </div>

                    <div class="form-group">

                        <label for="location">
                            Location
                        </label>

                        <input
                            type="text"
                            id="location"
                            name="location"
                            placeholder="Search or enter location..."
                            autocomplete="off"
                            value="<?= htmlspecialchars($_POST['location'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >

                        <div
                            id="suggestions"
                            class="suggestions"
                        ></div>

                    </div>

                   
<div class="form-group">

    <label for="category">
        Event Category
    </label>

    <?php if ($categoryLocked): ?>

        <!-- FIXED CATEGORY: Galing sa org_dash.php -->
        <div class="category-display">

            <i class="fa-solid fa-tag me-2"></i>

            <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>

            <small class="d-block mt-1">
                Selected category
            </small>

        </div>

    <?php else: ?>

        <!-- DROPDOWN: Galing sa all_events.php -->
        <select
            id="category"
            name="category"
            class="form-select"
            required
        >

            <option value="" disabled <?= empty($category) ? 'selected' : ''; ?>>
                Select Event Category
            </option>

            <?php foreach ($allowed_categories as $allowedCategory): ?>

                <option
                    value="<?= htmlspecialchars($allowedCategory, ENT_QUOTES, 'UTF-8'); ?>"
                    <?= $category === $allowedCategory ? 'selected' : ''; ?>
                >
                    <?= htmlspecialchars($allowedCategory, ENT_QUOTES, 'UTF-8'); ?>
                </option>

            <?php endforeach; ?>

        </select>

    <?php endif; ?>

</div>

                    <!-- =================================================
                         IMAGE UPLOAD
                    ================================================== -->

                    <div class="form-group">

                        <label>
                            Event Cover Image
                            <small>(Optional)</small>
                        </label>

                        <label class="image-upload-box d-block">

                            <input
                                type="file"
                                id="event_image"
                                name="event_image"
                                accept="image/jpeg,image/png,image/webp"
                                class="d-none"
                            >

                            <i class="fa-solid fa-cloud-arrow-up fa-2x mb-2"></i>

                            <p class="mb-1">
                                Click to upload or drag image here
                            </p>

                            <small>
                                JPG, PNG, WebP • Recommended: 1200×600px
                            </small>

                            <img
                                id="preview_img"
                                class="image-preview"
                                alt="Event image preview"
                            >

                        </label>

                    </div>

                    <!-- =================================================
                         EVENT STATUS
                    ================================================== -->

                    <div class="form-group">

                        <label for="status">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                        >

                            <option
                                value="Upcoming"
                                <?= ($_POST['status'] ?? 'Upcoming') === 'Upcoming' ? 'selected' : ''; ?>
                            >
                                Upcoming
                            </option>

                            <option
                                value="Ongoing"
                                <?= ($_POST['status'] ?? '') === 'Ongoing' ? 'selected' : ''; ?>
                            >
                                Ongoing
                            </option>

                            <option
                                value="Ended"
                                <?= ($_POST['status'] ?? '') === 'Ended' ? 'selected' : ''; ?>
                            >
                                Ended
                            </option>

                        </select>

                    </div>

                    <!-- =================================================
                         SUBMIT BUTTON
                    ================================================== -->

                   <button
    type="submit"
    class="btn-submit w-100"
>
    <i class="fa-solid fa-plus me-2"></i>

    <?= $categoryLocked
        ? 'Create ' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . ' Event'
        : 'Create Event'; ?>
</button>

                </form>

            </div>

        </div>

    </main>

    <!-- =====================================================
         SCRIPTS
    ====================================================== -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        /* =========================================
           IMAGE PREVIEW
        ========================================= */

        const fileInput = document.getElementById('event_image');
        const previewImg = document.getElementById('preview_img');

        if (fileInput && previewImg) {

            fileInput.addEventListener('change', function () {

                if (this.files && this.files[0]) {

                    const reader = new FileReader();

                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                    };

                    reader.readAsDataURL(this.files[0]);

                } else {

                    previewImg.style.display = 'none';
                    previewImg.src = '';

                }

            });

        }

        /* =========================================
           SIDEBAR TOGGLE
        ========================================= */

        function toggleSidebar() {

            const sidebar = document.getElementById('sidebar');

            const overlay =
                document.getElementById('sidebar-overlay') ||
                document.getElementById('overlay');

            if (sidebar) {
                sidebar.classList.toggle('active');
            }

            if (overlay) {
                overlay.classList.toggle('show');
            }

        }

    </script>

    <script src="../assets/js/organizer/add.js"></script>

    <script src="../assets/js/organizer/notifications.js"></script>

</body>
</html>
