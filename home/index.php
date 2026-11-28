<?php
session_start();
require_once '../config/db.php';

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'request_demo') {
    $first_name   = trim($_POST['first_name'] ?? '');
    $last_name    = trim($_POST['last_name'] ?? '');
    $work_email   = trim($_POST['work_email'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $organization = trim($_POST['organization'] ?? '');
    $job_function = trim($_POST['job_function'] ?? '');
    $country      = trim($_POST['country'] ?? '');

    if (!empty($first_name) && !empty($last_name) && !empty($work_email) && !empty($phone) && !empty($organization) && !empty($job_function)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO demo_requests (first_name, last_name, work_email, phone, organization, job_function, country) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$first_name, $last_name, $work_email, $phone, $organization, $job_function, $country]);
            $success_msg = "Thank you! Your account/demo request has been successfully submitted and saved.";
        } catch (PDOException $e) {
            $error_msg = "Error submitting form: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EveSys - Event Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #111;
            overflow-x: hidden;
        }

        /* Top Navigation Bar */
        header {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e0e0;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 40px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 45px;
        }

        .logo {
            font-size: 32px;
            font-weight: 700;
            font-family: "Georgia", serif;
            letter-spacing: -1.5px;
            color: #111;
            text-decoration: none;
            line-height: 1;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            list-style: none;
            align-items: center;
        }

        .nav-item {
            position: static;
        }

        .nav-link-btn {
            text-decoration: none;
            color: #111;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px 0;
        }

        .nav-link-btn i {
            font-size: 10px;
            color: #111;
            transition: transform 0.3s ease;
        }

        .nav-item.active .nav-link-btn i {
            transform: rotate(180deg);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .btn-request-demo {
            background-color: #00ff88;
            color: #111 !important;
            padding: 11px 22px;
            font-weight: 700;
            font-size: 12px;
            border-radius: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
        }

        .nav-venues {
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .nav-login {
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-icon {
            font-size: 18px;
            color: #111;
            cursor: pointer;
            margin-left: 5px;
        }

        /* Full-Width Mega Menu Dropdown with Motion */
        .mega-menu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100vw;
            background-color: #ffffff;
            border-bottom: 1px solid #d0d7de;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: flex;
            justify-content: center;
            padding: 50px 80px;
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease;
        }

        .nav-item.active .mega-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .mega-menu-inner {
            max-width: 1250px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 60px;
            align-items: start;
        }

        .mega-columns-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 30px;
        }

        .mega-col h4 {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #555;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .mega-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .mega-col ul li a {
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            color: #111;
            transition: color 0.2s;
        }

        .mega-col ul li a:hover {
            color: #00b074;
        }

        /* Mega Sidebar with Blank Image Placeholder */
        .mega-sidebar {
            background-color: #f4f6f7;
            border: 1px solid #d0d7de;
            border-radius: 4px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .mega-image-placeholder {
            width: 100%;
            height: 190px;
            background-color: #eaeaea;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 1px solid #d0d7de;
        }

        .mega-sidebar-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .mega-sidebar-content h3 {
            font-size: 20px;
            font-weight: 700;
            color: #111;
            line-height: 1.3;
        }

        .mega-sidebar-content p {
            font-size: 14px;
            color: #555;
            line-height: 1.5;
        }

        .mega-sidebar-link {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #111;
            text-decoration: none;
            margin-top: 5px;
            display: inline-block;
            position: relative;
            padding-bottom: 3px;
            width: fit-content;
        }

        .mega-sidebar-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: #111;
        }

        .mega-sidebar-link:hover {
            color: #00b074;
        }

        .mega-sidebar-link:hover::after {
            background-color: #00b074;
        }

        /* Hero Section with Dynamic Text Animation */
        .hero-section {
            background: linear-gradient(135deg, #181c1e 0%, #293236 100%);
            color: #ffffff;
            padding: 90px 40px 110px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 520px;
        }

        .hero-content {
            max-width: 900px;
            margin-left: 40px;
        }

        .hero-title {
            font-size: 52px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 25px;
            letter-spacing: -1px;
            text-transform: uppercase;
        }

        .animated-headline-container {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
        }

        #changing-word {
            transition: opacity 0.3s ease-in-out;
        }

        .hero-cursor {
            display: inline-block;
            width: 4px;
            height: 48px;
            background-color: #00ff88;
            margin-left: 6px;
            vertical-align: middle;
            animation: blink-cursor 1s infinite;
        }

        @keyframes blink-cursor {
            0%, 50% { opacity: 1; }
            50.1%, 100% { opacity: 0; }
        }

        .hero-subtitle {
            font-size: 17px;
            color: #cccccc;
            line-height: 1.6;
            margin-bottom: 35px;
            max-width: 650px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-explore {
            background-color: #00ff88;
            color: #111;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            border-radius: 2px;
            text-transform: uppercase;
        }

        .btn-outline {
            background-color: transparent;
            color: #ffffff;
            border: 1px solid #ffffff;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            border-radius: 2px;
            text-transform: uppercase;
        }

        /* SECTION 2: Premier Conference */
        .conference-section {
            padding: 80px 40px;
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .media-placeholder {
            background-color: #1c2022;
            height: 350px;
            border-radius: 4px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-weight: 600;
        }

        .play-btn-box {
            position: absolute;
            background: #fff;
            padding: 12px 24px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #111;
        }

        .conference-content h2 {
            font-size: 36px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .conference-content p {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }

        .btn-register {
            background-color: #1c2022;
            color: #fff;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            border-radius: 2px;
            letter-spacing: 0.5px;
        }

        /* SECTION 3: Dark IQ & Budgeting Grid */
        .iq-section {
            background-color: #141719;
            color: #ffffff;
            padding: 90px 40px;
        }

        .iq-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .iq-header-top {
            color: #00ff88;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 10px;
            height: 20px;
        }

        .iq-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
        }

        .iq-title-row h2 {
            font-size: 28px;
            font-weight: 500;
            color: #ccc;
            max-width: 550px;
            min-height: 72px;
        }

        .control-link {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border-bottom: 1px solid #fff;
            padding-bottom: 2px;
            white-space: nowrap;
        }

        .iq-grid-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .quadrant-box {
            position: relative;
            width: 100%;
            height: 420px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            gap: 8px;
            background-color: #141719;
        }

        .iq-arrow-btn {
            position: absolute;
            width: 28px;
            height: 28px;
            background-color: #141719;
            border: 2px solid #444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00ff88;
            font-size: 10px;
            z-index: 10;
        }
        .iq-arrow-top { top: -14px; left: calc(50% - 14px); }
        .iq-arrow-bottom { bottom: -14px; left: calc(50% - 14px); }
        .iq-arrow-left { left: -14px; top: calc(50% - 14px); }
        .iq-arrow-right { right: -14px; top: calc(50% - 14px); }

        .quadrant-item {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: 700;
            color: #777;
            font-size: 15px;
            letter-spacing: 1.5px;
            z-index: 2;
            cursor: pointer;
            position: relative;
            padding: 20px;
            border: 2px solid #333;
            background-color: #141719;
            transition: border-color 0.15s ease, color 0.15s ease;
        }

        .quadrant-item:hover {
            color: #00ff88 !important;
            border-color: #00ff88 !important;
        }

        .iq-center-badge {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #141719;
            border: 2px solid #00ff88;
            padding: 12px 22px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            z-index: 15;
            letter-spacing: 2px;
        }

        .iq-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .iq-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #333;
            padding-bottom: 15px;
            font-size: 17px;
            font-weight: 700;
            color: #666;
            cursor: pointer;
            transition: color 0.15s ease, border-color 0.15s ease;
        }

        .iq-list-item:hover {
            color: #00ff88 !important;
            border-bottom-color: #00ff88 !important;
        }

        .iq-list-item span {
            font-size: 18px;
            color: #666;
            transition: color 0.15s ease;
        }

        .iq-list-item:hover span {
            color: #00ff88 !important;
        }

        /* SECTION 4: Your Role. Your Results. */
        .built-section {
            padding: 100px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .built-header {
            margin-bottom: 50px;
        }

        .built-subtitle {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #555;
            margin-bottom: 15px;
        }

        .built-header h2 {
            font-size: 46px;
            font-weight: 700;
            letter-spacing: -1px;
            color: #111;
            text-transform: uppercase;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .role-card {
            border: 1px solid #111;
            padding: 45px 35px;
            border-radius: 2px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 380px;
        }

        .role-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #666;
            margin-bottom: 20px;
        }

        .role-heading {
            font-size: 24px;
            font-weight: 700;
            line-height: 1.3;
            color: #111;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .role-desc {
            font-size: 15px;
            color: #444;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .role-link {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #111;
            text-decoration: none;
            display: inline-block;
            position: relative;
            padding-bottom: 4px;
        }

        .role-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: #111;
        }

        .role-link:hover {
            color: #00b074;
        }

        .role-link:hover::after {
            background-color: #00b074;
        }

        /* SECTION 5: Discover Cvent Difference (Interactive Tabs) */
        .difference-section {
            padding: 90px 40px;
            max-width: 1200px;
            margin: 0 auto;
            border-top: 1px solid #e0e0e0;
        }

        .difference-title {
            font-size: 38px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 40px;
            letter-spacing: -0.5px;
        }

        .difference-tabs {
            display: flex;
            justify-content: center;
            gap: 40px;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 50px;
        }

        .tab-item {
            padding-bottom: 15px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #777;
            cursor: pointer;
            position: relative;
            transition: color 0.2s ease;
        }

        .tab-item:hover {
            color: #111;
        }

        .tab-item.active {
            color: #111;
        }

        .tab-item.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #00ff88;
        }

        .difference-card-container {
            border: 1px solid #111;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            min-height: 420px;
            background: #fff;
        }

        .difference-image-container {
            background-color: #eaeaea;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #111;
        }

        .difference-image-placeholder-text {
            color: #888;
            font-weight: 600;
            font-size: 16px;
        }

        .difference-text-box {
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .difference-text-box h3 {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }

        .difference-text-box p {
            font-size: 16px;
            color: #444;
            line-height: 1.7;
        }

        .difference-footer-btn {
            text-align: center;
            margin-top: 30px;
        }

        .btn-see-apart {
            background-color: #1c2022;
            color: #fff;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            border-radius: 2px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* SECTION 6: The Presence Premium */
        .presence-section {
            padding: 90px 40px;
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .presence-image-placeholder {
            background-color: #1c2022;
            height: 360px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-weight: 600;
        }

        .presence-content h4 {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #777;
            margin-bottom: 12px;
        }

        .presence-content h2 {
            font-size: 38px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .presence-content p {
            font-size: 16px;
            color: #555;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn-read-article {
            background-color: #1c2022;
            color: #fff;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            border-radius: 2px;
            letter-spacing: 0.5px;
        }

        /* SECTION 7: What's New at Cvent */
        .whats-new-section {
            padding: 90px 40px;
            max-width: 1200px;
            margin: 0 auto;
            border-top: 1px solid #e0e0e0;
        }

        .whats-new-title {
            font-size: 38px;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 50px;
        }

        .whats-new-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .news-card {
            border: 1px solid #111;
            padding: 40px;
            border-radius: 2px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 280px;
        }

        .news-category {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #555;
            margin-bottom: 15px;
        }

        .news-card h3 {
            font-size: 22px;
            font-weight: 600;
            line-height: 1.4;
            color: #111;
            margin-bottom: 30px;
        }

        .news-link {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #111;
            text-decoration: none;
            display: inline-block;
            position: relative;
            padding-bottom: 4px;
        }

        .news-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: #111;
        }

        .news-link:hover {
            color: #00b074;
        }

        .news-link:hover::after {
            background-color: #00b074;
        }

        .multi-link-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .multi-link-item {
            font-size: 15px;
            font-weight: 600;
            color: #111;
            text-decoration: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px solid #111;
        }

        .multi-link-item:hover {
            color: #00b074;
            border-bottom-color: #00b074;
        }

        /* SECTION 8: Request a Demo / Create Account Section */
        .demo-form-section {
            background-color: #141719;
            color: #ffffff;
            padding: 90px 40px;
        }

        .demo-form-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 60px;
            align-items: flex-start;
        }

        .demo-info h2 {
            font-size: 44px;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 25px;
            letter-spacing: -1px;
        }

        .demo-info p {
            font-size: 16px;
            color: #ccc;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .demo-info ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 40px;
        }

        .demo-info ul li {
            font-size: 16px;
            color: #ddd;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .demo-info ul li::before {
            content: "•";
            color: #00ff88;
            font-size: 22px;
        }

        .free-reg-link {
            color: #fff;
            text-decoration: underline;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .demo-form-box {
            border: 1px solid #666;
            padding: 40px;
            border-radius: 2px;
            background-color: #141719;
        }

        .demo-form-box h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 30px;
            color: #fff;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #aaa;
            margin-bottom: 8px;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 14px;
            background-color: #242b2e;
            border: 1px solid #444;
            color: #fff;
            font-size: 15px;
            border-radius: 2px;
            outline: none;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #00ff88;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 25px;
            font-size: 12px;
            color: #aaa;
            line-height: 1.5;
        }

        .checkbox-group input {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            cursor: pointer;
        }

        .checkbox-group a {
            color: #00ff88;
            text-decoration: underline;
        }

        .btn-submit-demo {
            background-color: #ffffff;
            color: #111;
            padding: 14px 30px;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            border-radius: 2px;
            text-transform: uppercase;
            transition: background-color 0.2s;
        }

        .btn-submit-demo:hover {
            background-color: #00ff88;
        }

        /* Floating Chat Icon (Sticky on Scroll) */
        .floating-chat-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #00ff88;
            color: #111;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            z-index: 9999;
            text-decoration: none;
            transition: transform 0.2s, background-color 0.2s;
        }

        .floating-chat-btn:hover {
            transform: scale(1.08);
            background-color: #00e078;
        }

        footer {
            background-color: #1c2022;
            color: #aaa;
            padding: 40px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <header>
        <div class="nav-left">
            <a href="index.php" class="logo">EveSys</a>
            <ul class="nav-links">

                <!-- 1. Features -->
                <li class="nav-item nav-dropdown-parent">
                    <button class="nav-link-btn">
                        Features <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="mega-menu">
                        <div class="mega-menu-inner">
                            <div class="mega-columns-grid">
                                <div class="mega-col">
                                    <h4>FOR ORGANIZERS</h4>
                                    <ul>
                                        <li><a href="#">Post an event</a></li>
                                        <li><a href="#">Edit or cancel events</a></li>
                                        <li><a href="#">Set event details</a></li>
                                        <li><a href="#">View participant list</a></li>
                                        <li><a href="#">Manage your events</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>FOR PARTICIPANTS</h4>
                                    <ul>
                                        <li><a href="#">Browse events</a></li>
                                        <li><a href="#">Search events</a></li>
                                        <li><a href="#">Join an event</a></li>
                                        <li><a href="#">Leave an event</a></li>
                                        <li><a href="#">My joined events</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>YOUR ACCOUNT</h4>
                                    <ul>
                                        <li><a href="#">Create an account</a></li>
                                        <li><a href="#">Log in</a></li>
                                        <li><a href="#">Profile settings</a></li>
                                        <li><a href="#">My dashboard</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mega-sidebar">
                                <div class="mega-image-placeholder">[Image Placeholder]</div>
                                <div class="mega-sidebar-content">
                                    <h3>The EveSys platform</h3>
                                    <p>Where organizers post their events and users join or leave with ease.</p>
                                    <a href="#" class="mega-sidebar-link">EXPLORE PLATFORM &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 2. Browse Events -->
                <li class="nav-item nav-dropdown-parent">
                    <button class="nav-link-btn">
                        BROWSE EVENTS <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="mega-menu">
                        <div class="mega-menu-inner">
                            <div class="mega-columns-grid" style="grid-template-columns: repeat(4, 1fr);">
                                <div class="mega-col">
                                    <h4>BY CATEGORY</h4>
                                    <ul>
                                        <li><a href="#">School events</a></li>
                                        <li><a href="#">Community events</a></li>
                                        <li><a href="#">Workshops</a></li>
                                        <li><a href="#">Meetups</a></li>
                                        <li><a href="#">Seminars</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>BY DATE</h4>
                                    <ul>
                                        <li><a href="#">Today</a></li>
                                        <li><a href="#">This week</a></li>
                                        <li><a href="#">This month</a></li>
                                        <li><a href="#">Upcoming events</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>BY PLACE</h4>
                                    <ul>
                                        <li><a href="#">On campus</a></li>
                                        <li><a href="#">In your community</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>MY EVENTS</h4>
                                    <ul>
                                        <li><a href="#">Events I joined</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mega-sidebar">
                                <div class="mega-image-placeholder">[Image Placeholder]</div>
                                <div class="mega-sidebar-content">
                                    <h3>Find your next event.</h3>
                                    <p>Explore events posted by organizers in your school and community.</p>
                                    <a href="#" class="mega-sidebar-link">BROWSE ALL EVENTS &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 3. How It Works -->
                <li class="nav-item nav-dropdown-parent">
                    <button class="nav-link-btn">
                    How It Works <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="mega-menu">
                        <div class="mega-menu-inner">
                            <div class="mega-columns-grid" style="grid-template-columns: repeat(4, 1fr);">
                                <div class="mega-col">
                                    <h4>WHO YOU ARE</h4>
                                    <ul>
                                        <li><a href="#">Event organizer</a></li>
                                        <li><a href="#">Participant</a></li>
                                        <li><a href="#">School</a></li>
                                        <li><a href="#">Community group</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>STEP 1: POST</h4>
                                    <ul>
                                        <li><a href="#">Create an account</a></li>
                                        <li><a href="#">Fill in event details</a></li>
                                        <li><a href="#">Publish your event</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>STEP 2: JOIN</h4>
                                    <ul>
                                        <li><a href="#">Browse events</a></li>
                                        <li><a href="#">Click join</a></li>
                                        <li><a href="#">You're in!</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>STEP 3: LEAVE</h4>
                                    <ul>
                                        <li><a href="#">Open my events</a></li>
                                        <li><a href="#">Click leave</a></li>
                                        <li><a href="#">Your spot is released</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mega-sidebar">
                                <div class="mega-image-placeholder">[Image Placeholder]</div>
                                <div class="mega-sidebar-content">
                                    <h3>Post. Join. Leave. It's that simple.</h3>
                                    <p>Organizers post events, users join or leave anytime. No complicated steps.</p>
                                    <a href="#" class="mega-sidebar-link">SEE HOW IT WORKS &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 4. About -->
                <li class="nav-item nav-dropdown-parent">
                    <button class="nav-link-btn">
                        About <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="mega-menu">
                        <div class="mega-menu-inner">
                            <div class="mega-columns-grid" style="grid-template-columns: repeat(3, 1fr);">
                                <div class="mega-col">
                                    <h4>ABOUT EVESYS</h4>
                                    <ul>
                                        <li><a href="#">Our story</a></li>
                                        <li><a href="#">Our mission</a></li>
                                        <li><a href="#">Meet the team</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>LEARN</h4>
                                    <ul>
                                        <li><a href="#">Guides for organizers</a></li>
                                        <li><a href="#">Guides for participants</a></li>
                                        <li><a href="#">FAQs</a></li>
                                        <li><a href="#">Announcements</a></li>
                                    </ul>
                                </div>
                                <div class="mega-col">
                                    <h4>GET HELP</h4>
                                    <ul>
                                        <li><a href="#">Help center</a></li>
                                        <li><a href="#">Contact us</a></li>
                                        <li><a href="#">Privacy policy</a></li>
                                        <li><a href="#">Terms of use</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mega-sidebar">
                                <div class="mega-image-placeholder">[Image Placeholder]</div>
                                <div class="mega-sidebar-content">
                                    <h3>Built for schools and communities</h3>
                                    <p>Learn why we created EveSys and how it makes organizing and joining events easier.</p>
                                    <a href="#" class="mega-sidebar-link">READ THE STORY &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

            </ul>
        </div>
        <div class="nav-right">
            <a href="../auth/login_user.php" class="btn-request-demo">LOG IN</a>

           
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
        </div>
    </header>

    <!-- Hero Section with Dynamic Rotating Headline -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">
                DISCOVER<br>
                <span class="animated-headline-container">
                    <span id="changing-word">EVENTS</span>
                    <span class="hero-cursor"></span>
                </span><br>
                WITH EVESYS
            </h1>
            <p class="hero-subtitle">Organizers post events. Users join or leave anytime. Find, join, and manage events in your school, community, and your places.</p>
            <div class="hero-buttons">
                <a href="#" class="btn-explore">BROWSE EVENTS</a>
                <a href="#" class="btn-outline">CREATE EVENT/GET STARTED</a>
            </div>
        </div>
    </section>

    <!-- SECTION 2 -->
    <section class="conference-section">
        <div class="media-placeholder">
            [Media / Video Placeholder]
            <div class="play-btn-box">
                <i class="fa-solid fa-play" style="color: #111;"></i> PLAY
            </div>
        </div>
        <div class="conference-content">
            <h2>POST. JOIN. LEAVE. EVENTS MADE SIMPLE.</h2>
            <p>Organizers publish their events in minutes, and users can join or leave with a single click, so every event list stays organized and up to date.</p>
            <a href="#" class="btn-register">GET STARTED</a>
        </div>
    </section>

    <!-- SECTION 3: Interactive Grid -->
    <section class="iq-section">
        <div class="iq-container">
            <div class="iq-header-top" id="iqHeaderTop">POST AN EVENT</div>
            <div class="iq-title-row">
                <h2 id="iqHeaderDesc">Organizers can create and publish events with all the details participants need.</h2>
                <a href="#" class="control-link" id="iqControlLink">POST YOUR EVENT &rarr;</a>
            </div>

            <div class="iq-grid-layout">
                <div class="quadrant-box">
                    <div class="iq-arrow-btn iq-arrow-top"><i class="fa-solid fa-arrow-up"></i></div>
                    <div class="iq-arrow-btn iq-arrow-bottom"><i class="fa-solid fa-arrow-down"></i></div>
                    <div class="iq-arrow-btn iq-arrow-left"><i class="fa-solid fa-arrow-left"></i></div>
                    <div class="iq-arrow-btn iq-arrow-right"><i class="fa-solid fa-arrow-right"></i></div>

                    <div class="quadrant-item" data-index="0">POST EVENT</div>
                    <div class="quadrant-item" data-index="1">JOIN EVENT</div>
                    <div class="quadrant-item" data-index="2">LEAVE EVENT</div>
                    <div class="quadrant-item" data-index="3">MANAGE EVENT</div>
                    <div class="iq-center-badge">EVESYS</div>
                </div>

                <div class="iq-list">
                    <div class="iq-list-item" data-index="0">POST AN EVENT <span>+</span></div>
                    <div class="iq-list-item" data-index="1">BROWSE EVENTS <span>+</span></div>
                    <div class="iq-list-item" data-index="2">JOIN AN EVENT <span>+</span></div>
                    <div class="iq-list-item" data-index="3">LEAVE AN EVENT <span>+</span></div>
                    <div class="iq-list-item" data-index="4">MANAGE PARTICIPANTS <span>+</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: Your Role. Your Events. -->
    <section class="built-section">
        <div class="built-header">
            <div class="built-subtitle">BUILT FOR EVERYONE</div>
            <h2>YOUR ROLE. YOUR EVENTS.</h2>
        </div>

        <div class="cards-grid">
            <div class="role-card">
                <div>
                    <div class="role-title">ORGANIZERS</div>
                    <div class="role-heading">Post your event. Reach your people.</div>
                    <div class="role-desc">Create an event, add the details, and publish it. See who joined and keep everything in one place.</div>
                </div>
                <div>
                    <a href="#" class="role-link">POST AN EVENT &rarr;</a>
                </div>
            </div>

            <div class="role-card">
                <div>
                    <div class="role-title">PARTICIPANTS</div>
                    <div class="role-heading">Join in. Leave anytime.</div>
                    <div class="role-desc">Browse events around you, join the ones you like, and leave anytime if your plans change. You're always in control.</div>
                </div>
                <div>
                    <a href="#" class="role-link">BROWSE EVENTS &rarr;</a>
                </div>
            </div>

            <div class="role-card">
                <div>
                    <div class="role-title">SCHOOLS &amp; COMMUNITIES</div>
                    <div class="role-heading">One place for every gathering.</div>
                    <div class="role-desc">Keep your school activities and community events organized so students and members always know what's happening.</div>
                </div>
                <div>
                    <a href="#" class="role-link">GET STARTED &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 5: Discover the EveSys Difference (Interactive Tabs) -->
    <section class="difference-section">
        <h2 class="difference-title">DISCOVER THE EVESYS DIFFERENCE</h2>

        <div class="difference-tabs">
            <div class="tab-item active" data-tab="0">EASY POSTING</div>
            <div class="tab-item" data-tab="1">SIMPLE JOINING</div>
            <div class="tab-item" data-tab="2">FLEXIBLE PARTICIPATION</div>
            <div class="tab-item" data-tab="3">ORGANIZED EVENTS</div>
        </div>

        <div class="difference-card-container">
            <div class="difference-image-container" id="diffImageContainer">
                <span class="difference-image-placeholder-text">[Platform Image Placeholder]</span>
            </div>
            <div class="difference-text-box">
                <h3 id="diffTitle">POST YOUR EVENT IN JUST A FEW STEPS.</h3>
                <p id="diffDesc">Organizers can create an event, add its title, date, place, and description, and publish it right away. No complicated setup. Just post and let people find it.</p>
            </div>
        </div>

        <div class="difference-footer-btn">
            <a href="#" class="btn-see-apart">SEE WHAT SETS EVESYS APART</a>
        </div>
    </section>

    <!-- SECTION 6: Philosophy -->
    <section class="presence-section">
        <div class="presence-image-placeholder">
            [Event Philosophy Image Placeholder]
        </div>
        <div class="presence-content">
            <h4>OUR EVENT PHILOSOPHY</h4>
            <h2>EVERY EVENT NEEDS PEOPLE.</h2>
            <p>Great events start with people who show up. EveSys makes it easy for organizers to share what's happening and for everyone to take part. Join the events that matter to you, and step out freely when plans change. Read more about why we built EveSys for schools and communities.</p>
            <a href="#" class="btn-read-article">LEARN MORE</a>
        </div>
    </section>

    <!-- SECTION 7: What's New -->
    <section class="whats-new-section">
        <h2 class="whats-new-title">WHAT'S NEW AT EVESYS</h2>

        <div class="whats-new-grid">
            <div class="news-card">
                <div>
                    <div class="news-category">ANNOUNCEMENT</div>
                    <h3>Welcome to EveSys. Post, join, and manage events all in one place.</h3>
                </div>
                <div>
                    <a href="#" class="news-link">READ MORE &rarr;</a>
                </div>
            </div>

            <div class="news-card">
                <div>
                    <div class="news-category">GETTING STARTED</div>
                    <h3>How to create your first event as an organizer</h3>
                </div>
                <div>
                    <a href="#" class="news-link">READ NOW &rarr;</a>
                </div>
            </div>

            <div class="news-card">
                <div>
                    <div class="news-category">UPCOMING EVENTS</div>
                    <h3>See what's happening in your school and community</h3>
                </div>
                <div>
                    <a href="#" class="news-link">BROWSE EVENTS &rarr;</a>
                </div>
            </div>

            <div class="news-card">
                <div class="multi-link-list">
                    <a href="#" class="multi-link-item">HOW TO POST AN EVENT <span>&rarr;</span></a>
                    <a href="#" class="multi-link-item">HOW TO JOIN AN EVENT <span>&rarr;</span></a>
                    <a href="#" class="multi-link-item">HOW TO LEAVE AN EVENT <span>&rarr;</span></a>
                    <a href="#" class="multi-link-item">TIPS FOR ORGANIZERS <span>&rarr;</span></a>
                </div>
            </div>
        </div>
    </section>

  

    <!-- Floating Chat Icon (Sticky on Scroll) -->
    <a href="#" class="floating-chat-btn" title="Chat with us">
        <i class="fa-solid fa-comment"></i>
    </a>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 EveSys. All rights reserved. | <a href="../login/index.php" style="color: #00ff88; text-decoration: underline;">Organizer Login Portal</a></p>
    </footer>

    <!-- JavaScript for Interactions -->
    <script>
        // 1. Navigation Dropdown Toggles with Motion
        const dropdownParents = document.querySelectorAll('.nav-dropdown-parent');

        dropdownParents.forEach(parent => {
            const btn = parent.querySelector('.nav-link-btn');
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownParents.forEach(p => {
                    if (p !== parent) p.classList.remove('active');
                });
                parent.classList.toggle('active');
            });
        });

        document.addEventListener('click', (e) => {
            dropdownParents.forEach(parent => {
                if (!parent.contains(e.target)) {
                    parent.classList.remove('active');
                }
            });
        });

        // 2. Hero Rotating Headline
        const words = ["EVENTS", "SCHOOL ACTIVITIES", "COMMUNITY GATHERINGS", "WORKSHOPS", "MEETUPS"];
        let currentIndex = 0;
        const wordElement = document.getElementById("changing-word");

        setInterval(() => {
            wordElement.style.opacity = 0;
            setTimeout(() => {
                currentIndex = (currentIndex + 1) % words.length;
                wordElement.textContent = words[currentIndex];
                wordElement.style.opacity = 1;
            }, 250);
        }, 3000);

        // 3. Section 3 Grid Hover Content Update
        const iqData = [
            { title: "POST EVENT", desc: "Organizers create and publish events with the title, date, place, and description.", linkText: "POST YOUR EVENT →" },
            { title: "JOIN EVENT", desc: "Users browse the posted events and join the ones they are interested in.", linkText: "BROWSE EVENTS →" },
            { title: "LEAVE EVENT", desc: "Plans changed? Users can leave an event anytime and free up their slot.", linkText: "MANAGE MY EVENTS →" },
            { title: "MANAGE EVENT", desc: "Organizers edit their events and keep track of who joined.", linkText: "MANAGE YOUR EVENTS →" }
        ];

        const quadrants = document.querySelectorAll('.quadrant-item');
        const listItems = document.querySelectorAll('.iq-list-item');
        const iqHeaderTop = document.getElementById('iqHeaderTop');
        const iqHeaderDesc = document.getElementById('iqHeaderDesc');
        const iqControlLink = document.getElementById('iqControlLink');

        quadrants.forEach((q, idx) => {
            q.addEventListener('mouseenter', () => {
                const data = iqData[idx];
                if (data) {
                    iqHeaderTop.textContent = data.title;
                    iqHeaderDesc.textContent = data.desc;
                    iqControlLink.textContent = data.linkText;
                }
            });
        });

        const listData = [
            { title: "POST AN EVENT", desc: "Organizers can create and publish events with all the details participants need.", linkText: "POST YOUR EVENT →" },
            { title: "BROWSE EVENTS", desc: "Explore all the events posted in your school, community, and nearby places.", linkText: "BROWSE EVENTS →" },
            { title: "JOIN AN EVENT", desc: "Found an event you like? Join with a single click and you're in.", linkText: "JOIN AN EVENT →" },
            { title: "LEAVE AN EVENT", desc: "Can't make it anymore? Leave the event anytime from your joined events list.", linkText: "VIEW MY EVENTS →" },
            { title: "MANAGE PARTICIPANTS", desc: "Organizers can see the list of users who joined their events.", linkText: "VIEW PARTICIPANTS →" }
        ];

        listItems.forEach((item, idx) => {
            item.addEventListener('mouseenter', () => {
                const data = listData[idx];
                if (data) {
                    iqHeaderTop.textContent = data.title;
                    iqHeaderDesc.textContent = data.desc;
                    iqControlLink.textContent = data.linkText;
                }
            });
        });

        // 4. Section 5 "Discover the EveSys Difference" Interactive Tab Switcher
        const differenceTabData = [
            {
                title: "POST YOUR EVENT IN JUST A FEW STEPS.",
                desc: "Organizers can create an event, add its title, date, place, and description, and publish it right away. No complicated setup. Just post and let people find it.",
                placeholderText: "[Platform Image Placeholder]"
            },
            {
                title: "FIND AN EVENT. JOIN WITH ONE CLICK.",
                desc: "Users can browse all the posted events and join the ones they like. Your joined events are saved in your account so you always know where you're going.",
                placeholderText: "[Simple Joining Image Placeholder]"
            },
            {
                title: "PLANS CHANGED? LEAVE ANYTIME.",
                desc: "Things come up. With EveSys, users can leave an event whenever they need to, and organizers see an updated participant list right away.",
                placeholderText: "[Flexible Participation Image Placeholder]"
            },
            {
                title: "ALL YOUR EVENTS, ORGANIZED IN ONE PLACE.",
                desc: "Organizers can manage every event they posted, from editing details to checking who joined. Everything stays in one simple dashboard.",
                placeholderText: "[Organized Events Image Placeholder]"
            }
        ];

        const diffTabs = document.querySelectorAll('.difference-tabs .tab-item');
        const diffTitle = document.getElementById('diffTitle');
        const diffDesc = document.getElementById('diffDesc');
        const diffImageContainer = document.getElementById('diffImageContainer');

        diffTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                diffTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const index = parseInt(tab.getAttribute('data-tab'));
                const data = differenceTabData[index];

                if (data) {
                    diffTitle.textContent = data.title;
                    diffDesc.textContent = data.desc;
                    diffImageContainer.innerHTML = `<span class="difference-image-placeholder-text">${data.placeholderText}</span>`;
                }
            });
        });
    </script>

</body>
</html>
   