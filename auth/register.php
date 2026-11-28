
<?php
session_start();
require_once '../config/db.php';

$error = '';
$success = '';
$redirectUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ==========================================
    // GET AND CLEAN FORM DATA
    // ==========================================

    $firstname = trim($_POST['firstname'] ?? '');
    $middlename = trim($_POST['middlename'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');

    $fullname = trim(
        $firstname . ' ' . $middlename . ' ' . $lastname
    );

    // Remove leading/trailing whitespace and normalize email.
    $email = strtolower(trim($_POST['email'] ?? ''));

    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $role = trim($_POST['role'] ?? '');

    // Audience does not need an organization.
    // Organizer must provide an organization name.
    $organization_name = '';

    if ($role === 'Organizer') {
        $organization_name = trim($_POST['organization_name'] ?? '');
    }

    // ==========================================
    // VALIDATION
    // ==========================================

    if (
        $firstname === '' ||
        $lastname === '' ||
        $email === '' ||
        $contact === '' ||
        $address === '' ||
        $password === '' ||
        $confirm_password === '' ||
        $role === ''
    ) {
        $error = 'Please complete all required fields.';

    } elseif (!in_array($role, ['Audience', 'Organizer'], true)) {
        $error = 'Invalid account role selected.';

    } elseif (
        $role === 'Organizer' &&
        $organization_name === ''
    ) {
        $error = 'Please enter your organization name.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $error = 'Please enter a valid email address.';

    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';

    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';

    } else {

        // ==========================================
        // CHECK DUPLICATE EMAIL
        // ==========================================

        $checkEmail = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ? LIMIT 1"
        );

        if (!$checkEmail) {
            $error = 'Database error while checking email.';
        } else {

            $checkEmail->bind_param('s', $email);
            $checkEmail->execute();

            $result = $checkEmail->get_result();

            if ($result && $result->num_rows > 0) {

                $error = 'This email address is already registered.';

            } else {

                // ==========================================
                // INSERT NEW USER
                // ==========================================

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $account_status = 'Active';

                $insert = $conn->prepare(
                    "INSERT INTO users
                    (
                        firstname,
                        middlename,
                        lastname,
                        fullname,
                        email,
                        contact,
                        address,
                        password,
                        organization_name,
                        role,
                        account_status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                if (!$insert) {

                    $error = 'Database error while creating account.';

                } else {

                    $insert->bind_param(
                        'sssssssssss',
                        $firstname,
                        $middlename,
                        $lastname,
                        $fullname,
                        $email,
                        $contact,
                        $address,
                        $hashedPassword,
                        $organization_name,
                        $role,
                        $account_status
                    );

                    if ($insert->execute()) {

                        $newUserId = $conn->insert_id;

                        // ==========================================
                        // CREATE SESSION
                        // ==========================================

                        session_regenerate_id(true);

                        $_SESSION['user_id'] = $newUserId;
                        $_SESSION['role'] = $role;
                        $_SESSION['fullname'] = $fullname;
                        $_SESSION['email'] = $email;

                        // ==========================================
                        // ROLE-BASED REDIRECT
                        // ==========================================

                        if ($role === 'Organizer') {
                            $redirectUrl = '../organizer/org_dash.php';
                        } else {
                            $redirectUrl = '../users/user.php';
                        }

                        $success = 'Registration successful! Redirecting to your account...';

                    } else {

                        $error = 'Unable to create your account. Please try again.';

                    }

                    $insert->close();
                }
            }

            $checkEmail->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | EventMS</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <!-- International Telephone Input -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/css/intlTelInput.css"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 35px 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #141719;
            font-family: Arial, sans-serif;
            color: #f4f4f4;
        }

        .register-wrapper {
            width: 100%;
            max-width: 650px;
        }

        .register-card {
            background: #202528;
            border: 1px solid #343b3e;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        }

        .register-title {
            text-align: center;
            margin-bottom: 8px;
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
        }

        .register-subtitle {
            text-align: center;
            color: #a7b0b3;
            margin-bottom: 28px;
            font-size: 14px;
        }

        .form-label {
            color: #e5e9ea;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            min-height: 45px;
            background: #171c1e;
            border: 1px solid #414a4e;
            border-radius: 7px;
            color: #ffffff;
            font-size: 14px;
        }

        .form-control::placeholder {
            color: #778286;
        }

        .form-control:focus,
        .form-select:focus {
            background: #171c1e;
            color: #ffffff;
            border-color: #bd996c;
            box-shadow: 0 0 0 3px rgba(189, 153, 108, 0.15);
        }

        .form-select option {
            background: #202528;
            color: #ffffff;
        }

        .form-control:disabled {
            background: #303739;
            color: #858f92;
            cursor: not-allowed;
        }

        .form-section {
            margin-bottom: 20px;
        }

        .btn-register {
            width: 100%;
            min-height: 47px;
            border: none;
            border-radius: 7px;
            background: #bd996c;
            color: #171717;
            font-size: 15px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-register:hover {
            background: #d4b188;
            color: #171717;
        }

        .login-text {
            text-align: center;
            margin-top: 22px;
            color: #a7b0b3;
            font-size: 14px;
        }

        .login-text a {
            color: #d4b188;
            font-weight: 600;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .iti {
            width: 100%;
        }

        .iti__country-list {
            background: #202528;
            color: #ffffff;
            border: 1px solid #414a4e;
        }

        .iti__country:hover,
        .iti__country.iti__highlight {
            background: #343d40;
        }

        .iti__search-input {
            background: #171c1e;
            color: #ffffff;
            border: 1px solid #414a4e;
        }

        .iti__selected-dial-code {
            color: #ffffff;
        }

        .iti__selected-flag {
            background: transparent !important;
        }

        .required-mark {
            color: #e99528;
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 25px 18px;
            }

            .register-title {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">
    <div class="register-card">

        <h1 class="register-title">Create Account</h1>

        <p class="register-subtitle">
            Register to get started with EventMS.
        </p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </div>

            <script>
                setTimeout(function () {
                    window.location.href = <?= json_encode($redirectUrl) ?>;
                }, 1500);
            </script>
        <?php endif; ?>

        <?php if ($success === ''): ?>

        <form method="POST" action="" id="registerForm">

            <!-- NAME -->
            <div class="row">
                <div class="col-md-4 form-section">
                    <label class="form-label">
                        First Name <span class="required-mark">*</span>
                    </label>

                    <input
                        type="text"
                        name="firstname"
                        class="form-control"
                        placeholder="First name"
                        value="<?= htmlspecialchars($_POST['firstname'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="col-md-4 form-section">
                    <label class="form-label">Middle Name</label>

                    <input
                        type="text"
                        name="middlename"
                        class="form-control"
                        placeholder="Middle name"
                        value="<?= htmlspecialchars($_POST['middlename'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="col-md-4 form-section">
                    <label class="form-label">
                        Last Name <span class="required-mark">*</span>
                    </label>

                    <input
                        type="text"
                        name="lastname"
                        class="form-control"
                        placeholder="Last name"
                        value="<?= htmlspecialchars($_POST['lastname'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>
            </div>

            <!-- EMAIL -->
            <div class="form-section">
                <label class="form-label">
                    Email Address <span class="required-mark">*</span>
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    placeholder="example@gmail.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="email"
                    required
                >
            </div>

            <!-- CONTACT -->
            <div class="form-section">
                <label class="form-label">
                    Contact Number <span class="required-mark">*</span>
                </label>

                <input
                    type="tel"
                    name="contact"
                    id="contact"
                    class="form-control"
                    placeholder="Enter contact number"
                    value="<?= htmlspecialchars($_POST['contact'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <!-- ADDRESS -->
            <div class="form-section">
                <label class="form-label">
                    Address <span class="required-mark">*</span>
                </label>

                <textarea
                    name="address"
                    class="form-control"
                    rows="3"
                    placeholder="Enter your complete address"
                    required
                ><?= htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <!-- ROLE -->
            <div class="form-section">
                <label class="form-label">
                    Account Type <span class="required-mark">*</span>
                </label>

                <select
                    name="role"
                    id="role"
                    class="form-select"
                    required
                >
                    <option value="">Select account type</option>

                    <option
                        value="Audience"
                        <?= (($_POST['role'] ?? '') === 'Audience') ? 'selected' : '' ?>
                    >
                        Audience
                    </option>

                    <option
                        value="Organizer"
                        <?= (($_POST['role'] ?? '') === 'Organizer') ? 'selected' : '' ?>
                    >
                        Organizer
                    </option>
                </select>
            </div>

            <!-- ORGANIZATION -->
            <div class="form-section">
                <label class="form-label" for="organization_name">
                    Organization Name
                    <span id="organizationRequired" class="required-mark">*</span>
                </label>

                <input
                    type="text"
                    name="organization_name"
                    id="organization_name"
                    class="form-control"
                    placeholder="Enter your organization name"
                    value="<?= htmlspecialchars($_POST['organization_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <small id="organizationHelp" class="text-secondary">
                    Required for Organizer accounts only.
                </small>
            </div>

            <!-- PASSWORD -->
            <div class="form-section">
                <label class="form-label">
                    Password <span class="required-mark">*</span>
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="At least 8 characters"
                    autocomplete="new-password"
                    required
                >
            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="form-section">
                <label class="form-label">
                    Confirm Password <span class="required-mark">*</span>
                </label>

                <input
                    type="password"
                    name="confirm_password"
                    class="form-control"
                    placeholder="Re-enter your password"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn-register">
                Create Account
            </button>

        </form>

        <p class="login-text">
            Already have an account?
            <a href="login_user.php">Login here</a>
        </p>

        <?php endif; ?>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- International Telephone Input -->
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/intlTelInput.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ROLE-BASED ORGANIZATION FIELD
    // ==========================================

    const roleInput = document.getElementById('role');
    const organizationInput = document.getElementById('organization_name');
    const organizationRequired = document.getElementById('organizationRequired');
    const organizationHelp = document.getElementById('organizationHelp');

    function validateOrganization() {

        const isOrganizer = roleInput.value === 'Organizer';

        if (isOrganizer) {

            organizationInput.disabled = false;
            organizationInput.required = true;

            organizationRequired.style.display = 'inline';

            organizationHelp.textContent =
                'Please enter the name of your organization.';

        } else {

            organizationInput.required = false;
            organizationInput.disabled = true;
            organizationInput.value = '';

            organizationRequired.style.display = 'none';

            organizationHelp.textContent =
                'Organization name is not required for Audience accounts.';
        }
    }

    roleInput.addEventListener('change', validateOrganization);

    // Run on initial page load.
    validateOrganization();


    // ==========================================
    // INTERNATIONAL TELEPHONE INPUT
    // ==========================================

    const contactInput = document.querySelector('#contact');

    const iti = window.intlTelInput(contactInput, {
        initialCountry: 'ph',
        separateDialCode: true,
        nationalMode: true,
        autoPlaceholder: 'aggressive',
        preferredCountries: ['ph', 'us', 'gb', 'sg', 'au'],
        utilsScript:
            'https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/utils.js'
    });


    // ==========================================
    // FORM SUBMISSION
    // ==========================================

    const registerForm = document.getElementById('registerForm');

    registerForm.addEventListener('submit', function (event) {

        // Ensure organization field follows the selected role.
        validateOrganization();

        // Save the complete international phone number.
        if (iti.getNumber()) {
            contactInput.value = iti.getNumber();
        }

        // Validate phone number if the library utilities are loaded.
        if (
            window.intlTelInputUtils &&
            contactInput.value.trim() !== '' &&
            !iti.isValidNumber()
        ) {
            event.preventDefault();

            alert('Please enter a valid contact number.');

            contactInput.focus();
            return;
        }

    });

});
</script>

</body>
</html>
