<?php

session_start();


require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    if ($email === '' || $password === '') {

        $error = "Please enter your email and password.";

    } else {


        $stmt = mysqli_prepare(
            $conn,
            "SELECT
                user_id,
                email,
                password,
                role,
                account_status
             FROM users
             WHERE email = ?
             LIMIT 1"
        );


        if (!$stmt) {

            $error =
                "Something went wrong while processing your login.";

        } else {

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $email
            );


            mysqli_stmt_execute($stmt);

            mysqli_stmt_store_result($stmt);



            if (mysqli_stmt_num_rows($stmt) === 1) {

                mysqli_stmt_bind_result(
                    $stmt,
                    $userId,
                    $dbemail,
                    $hashedPassword,
                    $role,
                    $accountStatus
                );


                mysqli_stmt_fetch($stmt);



                $accountStatus = strtolower(
                    trim($accountStatus ?? 'active')
                );


                if ($accountStatus !== 'active') {

                    $error =
                        "Your admin account is inactive. Please contact the administrator.";

                }


                elseif ($role !== 'Admin') {

                    $error =
                        "Access denied. This login is for administrators only.";

                }

                elseif (
                    password_verify(
                        $password,
                        $hashedPassword
                    )
                ) {


                    session_regenerate_id(true);



                    $_SESSION['user_id'] = $userId;
                    $_SESSION['role'] = $role;
                    $_SESSION['email'] = $dbemail;


                    header(
                        "Location: ../admin/admin.php"
                    );

                    exit();

                } else {

                    $error =
                        "Invalid email or password.";

                }

            } else {

                $error =
                    "Invalid email or password.";

            }


            mysqli_stmt_close($stmt);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Event System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/auth/login.css">
</head>
<body>

<div class="login-page-wrapper">
    <!-- LEFT PANEL — MAIN LOGIN BOX -->
    <div class="login-left-panel">
        <div class="login-branding">
            <h1>Event System</h1>
            <h2>Admin Portal</h2>
            <p>Sign in to access the administration dashboard</p>
        </div>

        <hr class="divider-line">

        <div class="login-form-container">
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="input-wrapper">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input
                        type="text"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="Admin Email"
                        value="<?= htmlspecialchars(
                            $_POST['email'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="input-wrapper">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-submit-btn">
                    Log In
                </button>
            </form>

            <p class="login-note">Restricted to authorized administrators only.</p>
        </div>
    </div>

    <!-- RIGHT PANELS — SIDE INFO -->
    <div class="login-right-panels">
        <div class="panel-card top-panel">
            <h3>Event System</h3>
            <p>MANAGE EVENTS.<br>OVERSEE USERS.<br>BUILD EXPERIENCES.</p>
            <p class="panel-subtext">Administrator Control Panel</p>
        </div>

        <div class="panel-card bottom-panel">
            <h3>Event System</h3>
            <p>POWER THE SYSTEM.<br>MANAGE WITH<br>CONFIDENCE AND<br>EFFICIENCY.</p>
            <hr class="accent-line">
        </div>
    </div>
</div>

</body>
</html>
