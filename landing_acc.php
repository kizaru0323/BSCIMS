<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header("Location: online_login.php");
    exit();
}

$fullName = $_SESSION['full_name'];
$profileImage = !empty($_SESSION['profile_image']) ? $_SESSION['profile_image'] : 'default.png'; // fallback image

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barangay";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch certificate types from database
$certificateTypes = [];
$sql = "SELECT id, certificate_name FROM certificate_types ORDER BY certificate_name ASC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $certificateTypes[] = $row;
    }
}


if (!isset($_SESSION['user_id'])) {
    // Redirect to login if not logged in
    header("Location: online_login.php");
    exit();
}

// Get logged-in user's information
$loggedInUserName = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : '';
$loggedInUserId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';

// Fetch user data from database
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM reg_online WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user_data = $result->fetch_assoc();
} else {
    // Handle case where user data is not found
    echo "<script>alert('User data not found!'); window.location.href='online_login.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay San Carlos Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            padding: 0 20px;
            margin-bottom: 30px;
            font-size: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 15px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            padding: 12px 20px;
            cursor: pointer;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar li:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: white;
        }

        .sidebar li.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-left-color: white;
        }

        .main-content {
            flex: 1;
            padding: 20px;
            background-color: white;
            margin: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f1f5f9;
        }

        h1 {
            color: #1e293b;
            font-size: 28px;
            font-weight: 600;
        }

        .user-info {
            color: #64748b;
            font-size: 14px;
            background: #f8fafc;
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
        }

        /* Form Styles */
        .form-container {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .form-title {
            color: #1e293b;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-title i {
            color: #6366f1;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .row:last-child {
            margin-bottom: 0;
        }

        .col-md-6 {
            flex: 1;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 14px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            background: white;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        /* Input Container for Search */
        .input-container {
            position: relative;
        }

        .loading {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6366f1;
            font-size: 12px;
        }

        .search-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 2px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 8px 8px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }

        .search-dropdown.show {
            display: block;
        }

        .search-dropdown-item {
            padding: 10px 16px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .search-dropdown-item:hover {
            background-color: #f3f4f6;
        }

        /* Purpose Selection with Button */
        .purpose-container {
            display: flex;
            gap: 10px;
            align-items: end;
        }

        .purpose-select {
            flex: 1;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-outline-primary {
            background: white;
            color: #6366f1;
            border: 2px solid #6366f1;
        }

        .btn-outline-primary:hover {
            background: #6366f1;
            color: white;
        }

        .btn-sm {
            padding: 6px 10px;
            font-size: 12px;
        }

        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 14px 32px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Table Styles */
        .requests-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .section-title {
            color: #1e293b;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #6366f1;
        }

        .requests-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .requests-table th,
        .requests-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .requests-table th {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            font-weight: 500;
            font-size: 14px;
        }

        .requests-table tr:hover {
            background-color: #f9fafb;
        }

        .status-pending {
            color: #f59e0b;
            font-weight: 500;
            background: #fef3c7;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .status-approved {
            color: #10b981;
            font-weight: 500;
            background: #d1fae5;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .status-processing {
            color: #6366f1;
            font-weight: 500;
            background: #e0e7ff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
            font-style: italic;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                height: auto;
            }

            .sidebar {
                width: 100%;
                padding: 15px 0;
            }

            .main-content {
                margin: 10px;
                padding: 15px;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }

            .form-container {
                padding: 20px;
            }

            .purpose-container {
                flex-direction: column;
                align-items: stretch;
            }

            .requests-table {
                font-size: 12px;
            }

            .requests-table th,
            .requests-table td {
                padding: 8px;
            }
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 1.5rem;
            text-align: center;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            margin: 10px 0;
            padding: 15px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sidebar li:hover, .sidebar li.active {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .sidebar li i {
            margin-right: 10px;
            width: 20px;
        }

        .main-content {
            flex: 1;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #667eea;
            font-size: 1.8rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #666;
            font-weight: 500;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        /* Profile Section Styles */
        .profile-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 3rem;
            border: 4px solid rgba(255, 255, 255, 0.3);
        }

        .profile-name {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .profile-role {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .profile-content {
            padding: 30px;
        }

        .profile-tabs {
            display: flex;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 30px;
        }

        .profile-tab {
            padding: 15px 25px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            color: #666;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .profile-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .profile-tab-content {
            display: none;
        }

        .profile-tab-content.active {
            display: block;
        }

        .profile-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .info-card {
            background: #f8f9ff;
            border-radius: 12px;
            padding: 25px;
            border-left: 4px solid #667eea;
        }

        .info-card h4 {
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #666;
            font-weight: 500;
        }

        .info-value {
            color: #333;
            font-weight: 600;
        }

        .edit-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .edit-btn:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        .password-form {
            max-width: 500px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .submit-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        /* Request Form Styles */
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .form-title {
            color: #667eea;
            margin-bottom: 25px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .col-md-6 {
            flex: 1;
        }

        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            background-color: white;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .input-container {
            position: relative;
        }

        .search-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }

        .loading {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
        }

        .requests-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            color: #667eea;
            margin-bottom: 25px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .requests-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .requests-table th,
        .requests-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .requests-table th {
            background: #f8f9ff;
            color: #667eea;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            color: #999;
            font-style: italic;
            padding: 40px;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .sidebar ul {
                display: flex;
                overflow-x: auto;
                gap: 10px;
            }

            .sidebar li {
                white-space: nowrap;
                min-width: 120px;
            }

            .row {
                flex-direction: column;
                gap: 15px;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .profile-info-grid {
                grid-template-columns: 1fr;
            }
        }

   .user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 12px;
    background: #f5f5f5;
    border-radius: 25px;
    border: 1px solid #ddd;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.user-info img.profile-pic {
    width: 30px;                 /* Increased to match name height */
    height: 30px;                /* Same as name height */
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    border: 2px solid #ccc;
}

.user-info .profile-name {
    max-width: 220px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    height: 30px;                /* Same height as profile pic */
    line-height: 40px;           /* Center text vertically */
    font-size: 14px;
    font-weight: 500;
    color: #333;                 /* Black text */
}

/* Alternative version with both elements exactly the same size */
.user-info.equal-size img.profile-pic {
    width: 35px;
    height: 35px;
}

.user-info.equal-size .profile-name {
    height: 35px;
    line-height: 35px;
    font-size: 13px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .user-info img.profile-pic {
        width: 32px;
        height: 32px;
    }
    
    .user-info .profile-name {
        height: 32px;
        line-height: 32px;
        font-size: 12px;
        max-width: 150px;
    }
}

/* Status Badge Styles */
.status-badge {
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.85em;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
}

.status-pending {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-approved {
    background-color: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.status-ready {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-completed {
    background-color: #e2e3e5;
    color: #383d41;
    border: 1px solid #d6d8db;
}

.status-rejected {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.status-default {
    background-color: #f8f9fa;
    color: #6c757d;
    border: 1px solid #dee2e6;
}

/* Empty state styling */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
    font-style: italic;
}

.empty-state i {
    font-size: 1.2em;
    margin-right: 8px;
}

.empty-state.error {
    color: #dc3545;
}

/* Refresh button styling */
.refresh-btn {
    background: none;
    border: none;
    color: #007bff;
    cursor: pointer;
    padding: 5px;
    margin-left: 10px;
    border-radius: 3px;
    transition: all 0.3s ease;
}

.refresh-btn:hover {
    background-color: #f8f9fa;
    color: #0056b3;
}

.refresh-btn i {
    font-size: 0.9em;
}



 

        .form-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-title {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-title i {
            color: #667eea;
        }

        .announcements-container {
            grid-column: span 2;
        }

        .announcements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .announcement-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .announcement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .announcement-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #ffd93d, #6bcf7f, #4ecdc4);
        }

        .announcement-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .announcement-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            line-height: 1.3;
            flex: 1;
        }

        .announcement-type {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-left: 10px;
            white-space: nowrap;
        }

        .announcement-description {
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .announcement-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .detail-item i {
            width: 16px;
            text-align: center;
            opacity: 0.8;
        }

        .announcement-dates {
            background: rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .date-range {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }

        .date-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #667eea;
            font-size: 16px;
        }

        .loading i {
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .no-announcements {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
            grid-column: span 2;
        }

        .no-announcements i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .announcements-container {
                grid-column: span 1;
            }

            .announcements-grid {
                grid-template-columns: 1fr;
            }

            .announcement-details {
                grid-template-columns: 1fr;
            }

            .date-range {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }

        .badge {
    background-color: red;
    color: white;
    padding: 2px 6px;
    font-size: 11px;
    border-radius: 50%;
    margin-left: 0px;
    margin-top: -19px;
    vertical-align: middle;
}

 /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(3px);
        }

        /* Modal Container */
        .modal-container {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Modal Header */
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: background-color 0.2s;
        }

        .modal-close:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* Modal Body */
        .modal-body {
            padding: 30px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .form-section h4 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control:hover {
            border-color: #c5c9d1;
        }

        select.form-control {
            cursor: pointer;
        }

        /* Profile Picture Section */
        .profile-picture-section {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .current-picture {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e1e5e9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .current-picture i {
            font-size: 2.5rem;
            color: #6c757d;
        }

        .picture-upload {
            margin-top: 15px;
        }

        .upload-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.2s;
        }

        .upload-btn:hover {
            background: #5a67d8;
        }

        /* Modal Footer */
        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #e1e5e9;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            background: #f8f9fa;
            border-radius: 0 0 12px 12px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        .btn-save {
            background: #28a745;
            color: white;
        }

        .btn-save:hover {
            background: #218838;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modal-container {
                width: 95%;
                margin: 10px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .modal-body {
                padding: 20px;
            }

            .modal-footer {
                padding: 15px 20px;
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Demo button styling */
        .edit-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .edit-btn:hover {
            background: #5a67d8;
            transform: translateY(-1px);
        }

        /* Toast Notification Styles */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(400px);
            transition: transform 0.3s ease-in-out;
            min-width: 300px;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast.error {
            background: #dc3545;
        }

        .toast i {
            font-size: 1.2rem;
        }

        .toast-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.1rem;
            cursor: pointer;
            margin-left: auto;
            padding: 0 5px;
        }
    </style>
</head>
 <div class="container">
    <div class="sidebar">
        <h2>
    <img src="logo.png" alt="Barangay Icon" style="width: 32px; height: 32px; vertical-align: middle; margin-right: 0px;">
    Barangay San Carlos IMS
    </h2>

        <ul>
            <li onclick="showSection('dashboard')" id="dashboardMenu">
                <i class="fas fa-tachometer-alt"></i> Dashboard
                <span class="badge" id="announcementBadge">2</span> 
            </li>
            <li onclick="showSection('request')">
                <i class="fas fa-file-alt"></i> Request
            </li>
            <li onclick="showSection('profile')">
                <i class="fas fa-user"></i> Profile
            </li>
            <li onclick="logout()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </li>
        </ul>
    </div>


        <div class="main-content">
        <!-- Dashboard Section -->
        <div id="dashboard" class="section">
           

          
            <div class="dashboard-grid">
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-chart-line"></i>
                        Welcome to Dashboard
                    </h3>
                    <p>This dashboard provides an overview of all announcements and events in the barangay system. You can view upcoming events, track participation, and monitor community activities.</p>
                </div>

                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-info-circle"></i>
                        Quick Stats
                    </h3>
                    <p>Monitor your community engagement and event participation through the statistics displayed above. The system automatically updates these numbers based on current announcements and events.</p>
                </div>

                <!-- Announcements Section -->
                <div class="form-container announcements-container">
                    <h3 class="form-title">
                        <i class="fas fa-bullhorn"></i>
                        Recent Announcements & Events
                    </h3>
                    
                    <div id="loadingIndicator" class="loading">
                        <i class="fas fa-spinner"></i>
                        Loading announcements...
                    </div>

                    <div id="announcementsGrid" class="announcements-grid" style="display: none;">
                        <!-- Announcements will be loaded here dynamically -->
                    </div>

                    <div id="noAnnouncements" class="no-announcements" style="display: none;">
                        <i class="fas fa-calendar-times"></i>
                        <h4>No Announcements Available</h4>
                        <p>There are currently no announcements or events to display.</p>
                    </div>
                </div>
            </div>
        </div>
   


            <!-- Request Section -->
            <div id="request" class="section active">
                <div class="header">
                    <h1><i class="fas fa-certificate"></i> Request Certificates</h1>
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i> Resident Portal
                    </div>
                </div>

                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-plus-circle"></i>
                        New Certificate Request
                    </h3>
                    
                    <form id="requestForm">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="issuedTo" class="form-label">
                    <i class="fas fa-user"></i> Resident Name
                </label>
                <div class="input-container">
                    <input type="text"
                            class="form-control"
                            id="issuedTo"
                            name="issuedTo"
                            value="<?php echo htmlspecialchars($loggedInUserName); ?>"
                            placeholder="Type to search resident name..."
                            autocomplete="off"
                            readonly>
                    <div class="loading" id="loadingIndicator" style="display: none;">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                    <div class="search-dropdown" id="searchDropdown"></div>
                </div>
                <input type="hidden" id="residentId" name="residentId" value="<?php echo htmlspecialchars($loggedInUserId); ?>">
                                </div>
                            </div>
                            

                           <div class="col-md-6">
    <div class="form-group">
        <label for="certificateType" class="form-label">
            <i class="fas fa-certificate"></i> Certificate Type
        </label>
        <select class="form-select" id="certificateType" name="certificateType" required>
            <option value="" selected disabled>Select Certificate Type</option>
            <?php foreach($certificateTypes as $type): ?>
                <option value="<?php echo htmlspecialchars($type['id']); ?>">
                    <?php echo htmlspecialchars($type['certificate_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
</div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="purpose" class="form-label">
                                        <i class="fas fa-clipboard-list"></i> Purpose
                                    </label>
                                    <div class="purpose-container">
                                        <div class="purpose-select">
                                            <select class="form-select" id="purpose" name="purpose" required>
                                                <option value="" selected disabled>Select Purpose</option>
                                                <option value="Custom Purposes">Custom Purposes</option>
                                                <option value="Overseas Employment">Overseas Employment</option>
                                                <option value="Loan Application">Loan Application</option>
                                                <option value="PHILIPPINE I.D SYSTEM REQUIREMENTS">Philippine ID System Requirements</option>
                                                <option value="Medical Assistance">Medical Assistance</option>
                                                <option value="Burial Assistance">Burial Assistance</option>
                                                <option value="Educational Assistance">Educational Assistance</option>
                                                <option value="Medicine Assistance">Medicine Assistance</option>
                                                <option value="Local Employment">Local Employment</option>
                                                <option value="Vehicle Assistance">Vehicle Assistance</option>
                                                <option value="PAG-IBIG REQUIREMENTS">Pag-IBIG Requirements</option>
                                                <option value="VACCINATION REQUIREMENTS">Vaccination Requirements</option>
                                                <option value="Scholarship Requirements (UNIFAST)">Scholarship Requirements (UNIFAST)</option>
                                                <option value="BUSINESS REGISTRATION">Business Registration</option>
                                                <option value="MOTORELA PERMIT/REGISTRATION REQUIREMENTS">Motorela Permit/Registration Requirements</option>
                                                <option value="IDENTIFICATIONAL PURPOSES">Identificational Purposes</option>
                                            </select>
                                        </div>                               
                                    </div>  
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="signatory" class="form-label">
                                        <i class="fas fa-user-tie"></i> Signatory
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="signatory" 
                                           name="signatory" 
                                           value="Officer In-Charge" 
                                           readonly>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i>
                            Submit Request
                        </button>
                    </form>
                </div>

                <div class="requests-section">
    <h3 class="section-title">
        <i class="fas fa-history"></i>
        Certificate Requests History
        <button onclick="refreshRequests()" class="refresh-btn" title="Refresh">
            <i class="fas fa-sync-alt"></i>
        </button>
    </h3>
    
    <table class="requests-table">
        <thead>
            <tr>
               
                <th><i class="fas fa-id-card"></i> Request ID</th>
                <th><i class="fas fa-user"></i> Resident_Name</th>
                <th><i class="fas fa-certificate"></i> Certificate_Type</th>
                <th><i class="fas fa-clipboard-list"></i> Purpose</th>
                <th><i class="fas fa-user-tie"></i> Signatory</th>
                <th><i class="fas fa-info-circle"></i> Status</th>
                <th><i class="fas fa-calendar"></i> Date_Requested</th>
            </tr>
        </thead>
        <tbody id="requests-tbody">
            <tr>
                <td colspan="8" class="empty-state">
                    
                    Loading certificate requests...
                </td>
            </tr>
        </tbody>
    </table>
</div>
</div>

            <!-- Profile Section -->
<div id="profile" class="section">
    <div class="header">
        <h1><i class="fas fa-user"></i> Profile Management</h1>
        <div class="user-info">
            <i class="fas fa-user-circle"></i> Resident Portal
        </div>
    </div>

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php if (!empty($user_data['profile_upload']) && file_exists($user_data['profile_upload'])): ?>
                    <img src="<?php echo htmlspecialchars($user_data['profile_upload']); ?>" alt="Profile Picture" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <div class="profile-name">
                <span id="firstName"><?php echo htmlspecialchars($user_data['first_name'] ?? ''); ?></span> 
                <span id="lastName"><?php echo htmlspecialchars($user_data['last_name'] ?? ''); ?></span>
            </div>
            <div class="profile-role">Resident</div>
        </div>

        <div class="profile-content">
            <div class="profile-tabs">
                <div class="profile-tab active" onclick="showProfileTab('personal')">
                    <i class="fas fa-user"></i> Personal Info
                </div>
                <div class="profile-tab" onclick="showProfileTab('contact')">
                    <i class="fas fa-address-book"></i> Contact Details
                </div>
                <div class="profile-tab" onclick="showProfileTab('account')">
                    <i class="fas fa-user-cog"></i> Account Info
                </div>
                <div class="profile-tab" onclick="showProfileTab('security')">
                    <i class="fas fa-shield-alt"></i> Security
                </div>
            </div>

            <!-- Personal Info Tab -->
            <div id="personal" class="profile-tab-content active">
                <div class="profile-info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-id-card"></i> Basic Information</h4>
                        <div class="info-item">
                            <span class="info-label">First Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['first_name'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Middle Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['middle_name'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Last Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['last_name'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Nickname / Alias:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['nickname_alias'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Date of Birth:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['birthdate'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Birthplace:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['birthplace'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Gender:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['gender'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Civil Status:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['marital_status'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Citizenship:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['citizenship'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Religion:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['religion'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Sector:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['sector'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Education:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['education'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Height:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['height'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Weight:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['weight'] ?? 'Not provided'); ?></span>
                        </div>
                        <button class="edit-btn" onclick="editPersonalInfo()">
                            <i class="fas fa-edit"></i> Edit Information
                        </button>
                    </div>

                    <div class="info-card">
                        <h4><i class="fas fa-map-marker-alt"></i> Address Information</h4>
                        <div class="info-item">
                            <span class="info-label">Sitio:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['sitio'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">House No.:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['house_number'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Purok:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['purok'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">City/Municipality:</span>
                            <span class="info-value">Tangke</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Province:</span>
                            <span class="info-value">Central Visayas</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Since Year:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['since_year'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Household Number:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['household_number'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">House Owner:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['house_owner'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Shelter Type:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['shelter_type'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">House Material:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['house_material'] ?? 'Not provided'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Details Tab -->
            <div id="contact" class="profile-tab-content">
                <div class="profile-info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-phone"></i> Contact Information</h4>
                        <div class="info-item">
                            <span class="info-label">Mobile Number:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['mobile_number'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_data['email'] ?? 'Not provided'); ?></span>
                        </div>
                        <button class="edit-btn" onclick="editContactInfo()">
                            <i class="fas fa-edit"></i> Update Contact
                        </button>
                    </div>
                </div>
            </div>

            <!-- Account Info Tab -->
            <div id="account" class="profile-tab-content">
                <div class="info-card">
                    <h4><i class="fas fa-user-lock"></i> Account Information</h4>
                    <div class="info-item">
                        <span class="info-label">Username:</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_data['username'] ?? 'Not provided'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Security Tab -->
            <div id="security" class="profile-tab-content">
                <div class="info-card">
                    <h4><i class="fas fa-key"></i> Change Password</h4>
                    <form class="password-form" id="passwordForm">
                        <div class="form-group">
                            <label for="currentPassword" class="form-label">
                                <i class="fas fa-lock"></i> Current Password
                            </label>
                            <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
                        </div>
                        <div class="form-group">
                            <label for="newPassword" class="form-label">
                                <i class="fas fa-key"></i> New Password
                            </label>
                            <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                        </div>
                        <div class="form-group">
                            <label for="confirmPassword" class="form-label">
                                <i class="fas fa-check"></i> Confirm New Password
                            </label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                        </div>
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


 <!-- Modal Overlay (hidden by default) -->
    <div class="modal-overlay" id="editPersonalModal" style="display: none;">
        <div class="modal-container">
            <!-- Modal Header -->
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-edit"></i>
                    Update Personal Information
                </h3>
                <button class="modal-close" type="button" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <!-- Profile Picture Section -->
                <div class="profile-picture-section">
                    <div class="current-picture">
                        <?php if (!empty($user_data['profile_upload']) && file_exists($user_data['profile_upload'])): ?>
                            <img src="<?php echo htmlspecialchars($user_data['profile_upload']); ?>" alt="Profile Picture" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div class="picture-upload">
                        <input type="file" id="profilePicture" name="profilePicture" accept="image/*" style="display: none;">
                        <button type="button" class="upload-btn" onclick="document.getElementById('profilePicture').click();">
                            <i class="fas fa-camera"></i> Change Picture
                        </button>
                    </div>
                </div>

                <form id="editPersonalInfoForm" method="POST" action="update_profile.php" enctype="multipart/form-data">
                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_data['id'] ?? ''); ?>">
                    <div class="form-grid">
                        <!-- Basic Information Section -->
                        <div class="form-section">
                            <h4><i class="fas fa-id-card"></i> Basic Information</h4>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="firstName">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Enter first name" value="<?php echo htmlspecialchars($user_data['first_name'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="middleName">Middle Name</label>
                                    <input type="text" class="form-control" id="middleName" name="middleName" placeholder="Enter middle name" value="<?php echo htmlspecialchars($user_data['middle_name'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="lastName">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Enter last name" value="<?php echo htmlspecialchars($user_data['last_name'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="nickname">Nickname / Alias</label>
                                    <input type="text" class="form-control" id="nickname" name="nickname" placeholder="Enter nickname" value="<?php echo htmlspecialchars($user_data['nickname_alias'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="birthdate">Date of Birth</label>
                                    <input type="date" class="form-control" id="birthdate" name="birthdate" value="<?php echo htmlspecialchars($user_data['birthdate'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="birthplace">Birthplace</label>
                                    <input type="text" class="form-control" id="birthplace" name="birthplace" placeholder="Enter birthplace" value="<?php echo htmlspecialchars($user_data['birthplace'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="gender">Gender</label>
                                    <select class="form-control" id="gender" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="Male" <?php echo (isset($user_data['gender']) && $user_data['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo (isset($user_data['gender']) && $user_data['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                        <option value="Other" <?php echo (isset($user_data['gender']) && $user_data['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="maritalStatus">Civil Status</label>
                                    <select class="form-control" id="maritalStatus" name="maritalStatus">
                                        <option value="">Select Status</option>
                                        <option value="Single" <?php echo (isset($user_data['marital_status']) && $user_data['marital_status'] == 'Single') ? 'selected' : ''; ?>>Single</option>
                                        <option value="Married" <?php echo (isset($user_data['marital_status']) && $user_data['marital_status'] == 'Married') ? 'selected' : ''; ?>>Married</option>
                                        <option value="Divorced" <?php echo (isset($user_data['marital_status']) && $user_data['marital_status'] == 'Divorced') ? 'selected' : ''; ?>>Divorced</option>
                                        <option value="Widowed" <?php echo (isset($user_data['marital_status']) && $user_data['marital_status'] == 'Widowed') ? 'selected' : ''; ?>>Widowed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="citizenship">Citizenship</label>
                                    <input type="text" class="form-control" id="citizenship" name="citizenship" placeholder="Enter citizenship" value="<?php echo htmlspecialchars($user_data['citizenship'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="religion">Religion</label>
                                    <input type="text" class="form-control" id="religion" name="religion" placeholder="Enter religion" value="<?php echo htmlspecialchars($user_data['religion'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="sector">Sector</label>
                                    <input type="text" class="form-control" id="sector" name="sector" placeholder="Enter sector" value="<?php echo htmlspecialchars($user_data['sector'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="education">Education</label>
                                    <select class="form-control" id="education" name="education">
                                        <option value="">Select Education Level</option>
                                        <option value="Elementary" <?php echo (isset($user_data['education']) && $user_data['education'] == 'Elementary') ? 'selected' : ''; ?>>Elementary</option>
                                        <option value="High School" <?php echo (isset($user_data['education']) && $user_data['education'] == 'High School') ? 'selected' : ''; ?>>High School</option>
                                        <option value="College" <?php echo (isset($user_data['education']) && $user_data['education'] == 'College') ? 'selected' : ''; ?>>College</option>
                                        <option value="Graduate" <?php echo (isset($user_data['education']) && $user_data['education'] == 'Graduate') ? 'selected' : ''; ?>>Graduate</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="height">Height (cm)</label>
                                    <input type="number" class="form-control" id="height" name="height" placeholder="Enter height in cm" value="<?php echo htmlspecialchars($user_data['height'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="weight">Weight (kg)</label>
                                    <input type="number" class="form-control" id="weight" name="weight" placeholder="Enter weight in kg" value="<?php echo htmlspecialchars($user_data['weight'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Address Information Section -->
                        <div class="form-section">
                            <h4><i class="fas fa-map-marker-alt"></i> Address Information</h4>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="sitio">Sitio</label>
                                    <input type="text" class="form-control" id="sitio" name="sitio" placeholder="Enter sitio" value="<?php echo htmlspecialchars($user_data['sitio'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="houseNumber">House No.</label>
                                    <input type="text" class="form-control" id="houseNumber" name="houseNumber" placeholder="Enter house number" value="<?php echo htmlspecialchars($user_data['house_number'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="purok">Purok</label>
                                <input type="text" class="form-control" id="purok" name="purok" placeholder="Enter purok" value="<?php echo htmlspecialchars($user_data['purok'] ?? ''); ?>">
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="city">City/Municipality</label>
                                    <input type="text" class="form-control" id="city" name="city" value="Tangke" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="province">Province</label>
                                    <input type="text" class="form-control" id="province" name="province" value="Central Visayas" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="sinceYear">Since Year</label>
                                    <input type="number" class="form-control" id="sinceYear" name="sinceYear" placeholder="Enter year" min="1900" max="2024" value="<?php echo htmlspecialchars($user_data['since_year'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="householdNumber">Household Number</label>
                                    <input type="text" class="form-control" id="householdNumber" name="householdNumber" placeholder="Enter household number" value="<?php echo htmlspecialchars($user_data['household_number'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="houseOwner">House Owner</label>
                                <input type="text" class="form-control" id="houseOwner" name="houseOwner" placeholder="Enter house owner name" value="<?php echo htmlspecialchars($user_data['house_owner'] ?? ''); ?>">
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="shelterType">Shelter Type</label>
                                    <select class="form-control" id="shelterType" name="shelterType">
                                        <option value="">Select Shelter Type</option>
                                        <option value="Own House" <?php echo (isset($user_data['shelter_type']) && $user_data['shelter_type'] == 'Own House') ? 'selected' : ''; ?>>Own House</option>
                                        <option value="Rented" <?php echo (isset($user_data['shelter_type']) && $user_data['shelter_type'] == 'Rented') ? 'selected' : ''; ?>>Rented</option>
                                        <option value="Shared" <?php echo (isset($user_data['shelter_type']) && $user_data['shelter_type'] == 'Shared') ? 'selected' : ''; ?>>Shared</option>
                                        <option value="Boarder" <?php echo (isset($user_data['shelter_type']) && $user_data['shelter_type'] == 'Boarder') ? 'selected' : ''; ?>>Boarder</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="houseMaterial">House Material</label>
                                    <select class="form-control" id="houseMaterial" name="houseMaterial">
                                        <option value="">Select Material</option>
                                        <option value="Concrete" <?php echo (isset($user_data['house_material']) && $user_data['house_material'] == 'Concrete') ? 'selected' : ''; ?>>Concrete</option>
                                        <option value="Wood" <?php echo (isset($user_data['house_material']) && $user_data['house_material'] == 'Wood') ? 'selected' : ''; ?>>Wood</option>
                                        <option value="Mixed" <?php echo (isset($user_data['house_material']) && $user_data['house_material'] == 'Mixed') ? 'selected' : ''; ?>>Mixed</option>
                                        <option value="Light Materials" <?php echo (isset($user_data['house_material']) && $user_data['house_material'] == 'Light Materials') ? 'selected' : ''; ?>>Light Materials</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                    Cancel
                </button>
                <button type="submit" class="btn btn-save" form="editPersonalInfoForm" onclick="handleFormSubmit(event)">
                    <i class="fas fa-save"></i>
                    Save Changes
                </button>
            </div>
        </div>
    </div>

    <script>
        // Function to show the modal
        function editPersonalInfo() {
            const modal = document.getElementById('editPersonalModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        // Function to close the modal
        function closeModal() {
            const modal = document.getElementById('editPersonalModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore background scrolling
        }

        // Close modal when clicking outside of it
        document.getElementById('editPersonalModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Profile picture preview functionality
        document.getElementById('profilePicture').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const currentPicture = document.querySelector('.current-picture');
                    currentPicture.innerHTML = `<img src="${e.target.result}" alt="Profile Picture" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Show toast notification
        function showToast(message, type = 'success') {
            // Remove existing toast if any
            const existingToast = document.querySelector('.toast');
            if (existingToast) {
                existingToast.remove();
            }

            // Create toast element
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;

            // Add to page
            document.body.appendChild(toast);

            // Show toast
            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            // Auto remove after 3 seconds
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.classList.remove('show');
                    setTimeout(() => {
                        if (toast.parentElement) {
                            toast.remove();
                        }
                    }, 300);
                }
            }, 3000);
        }

        // Handle form submission
        function handleFormSubmit(event) {
            event.preventDefault();
            
            const form = document.getElementById('editPersonalInfoForm');
            const formData = new FormData(form);

            // Show loading state
            const submitBtn = event.target;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitBtn.disabled = true;

            // Simulate form submission (replace with actual AJAX call)
            fetch('update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Profile updated successfully!', 'success');
                    closeModal();
                    // Optionally refresh the page or update the displayed data
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showToast(data.message || 'Failed to update profile', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred while updating profile', 'error');
            })
            .finally(() => {
                // Restore button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }
    </script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    function logout() {
        // Show loading text (optional visual feedback)
        const logoutItem = event.target.closest('li');
        if (logoutItem) {
            logoutItem.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        }

        // Redirect after a short delay (optional for user experience)
        setTimeout(() => {
            window.location.href = "online_logout.php";
        }, 1000); // 1 second delay for loading effect
    }
</script>



    <script>
        // Navigation Functions
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => section.classList.remove('active'));

            // Show selected section
            document.getElementById(sectionName).classList.add('active');

            // Update sidebar active state
            const sidebarItems = document.querySelectorAll('.sidebar li');
            sidebarItems.forEach(item => item.classList.remove('active'));
            event.target.classList.add('active');
        }

        function showProfileTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.profile-tab-content');
            tabContents.forEach(content => content.classList.remove('active'));

            // Show selected tab content
            document.getElementById(tabName).classList.add('active');

            // Update tab active state
            const tabs = document.querySelectorAll('.profile-tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');
        }

       
       

        // Function to save profile data (placeholder for server communication)
        function saveProfileData(section, data) {
            // In a real application, you would send this data to your server
            console.log('Saving profile data for section:', section, data);
            
           
        }

        // Load profile data on page load (placeholder function)
        function loadProfileData() {
           
        }

       

        // Certificate Request Form Handler
    document.getElementById('requestForm').addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent normal form submission

        const form = e.target;
        const formData = new FormData(form);

        fetch('handle_certificate_request.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: result.message,
                    showConfirmButton: false,
                    timer: 3000
                });
                form.reset(); // Reset the form
                loadRequestsHistory(); // Refresh requests
            } else {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: "Error: " + result.message,
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "An unexpected error occurred.",
                showConfirmButton: false,
                timer: 3000
            });
        });
    });

    // Function to load requests history (placeholder)
    function loadRequestsHistory() {
        // TODO: Add logic to update table or request list
    }

    // Initialize the page
    document.addEventListener('DOMContentLoaded', function () {
        loadProfileData();
        loadRequestsHistory();
    });

    // Add some CSS for status badges
    const style = document.createElement('style');
    style.textContent = `
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status.pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status.approved {
            background-color: #d1edff;
            color: #0c5460;
        }
        .status.completed {
            background-color: #d4edda;
            color: #155724;
        }
        .status.rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
    `;
    document.head.appendChild(style);
    </script>


<script>
    // Function to load certificate requests
function loadCertificateRequests() {
    const tbody = document.getElementById('requests-tbody');
    
    // Show loading state
    tbody.innerHTML = `
        <tr>
            <td colspan="8" class="empty-state">
                <i class="fas fa-spinner fa-spin"></i> Loading certificate requests...
            </td>
        </tr>
    `;

    fetch('fetch_user_requests.php', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            if (data.data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="empty-state">
                            <i class="fas fa-inbox"></i> No certificate requests found
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = '';
                data.data.forEach(request => {
                    const statusClass = getStatusClass(request.status);
                    const row = `
                        <tr>
                           
                            <td><strong>${request.request_id}</strong></td>
                            <td>${request.issued_to}</td>
                            <td>${request.certificate_type}</td>
                            <td>${request.purpose}</td>
                            <td>${request.signatory}</td>
                            <td><span class="status-badge ${statusClass}">${request.status}</span></td>
                            <td>${request.date_requested}</td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
            }
        } else {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-state error">
                        <i class="fas fa-exclamation-triangle"></i> Error: ${data.message}
                    </td>
                </tr>
            `;
        }
    })
    .catch(error => {
        console.error('Error loading requests:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="empty-state error">
                    <i class="fas fa-exclamation-triangle"></i> Failed to load certificate requests
                </td>
            </tr>
        `;
    });
}



// Function to get status class for styling
function getStatusClass(status) {
    switch(status.toLowerCase()) {
        case 'pending':
            return 'status-pending';
        case 'approved':
            return 'status-approved';
        case 'ready':
            return 'status-ready';
        case 'completed':
            return 'status-completed';
        case 'rejected':
            return 'status-rejected';
        default:
            return 'status-default';
    }
}

// Function to refresh requests
function refreshRequests() {
    loadCertificateRequests();
}

// Load requests when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadCertificateRequests();
});

// Auto-refresh every 30 seconds (optional)
setInterval(loadCertificateRequests, 30000);
</script>



 <script>
    // Function to format date
    function formatDate(dateString) {
        if (!dateString) return 'Not specified';
        const date = new Date(dateString);
        const options = {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        return date.toLocaleDateString('en-US', options);
    }

    // Function to get activity type icon
    function getActivityIcon(activityType) {
        const icons = {
            'meeting': 'fas fa-users',
            'event': 'fas fa-calendar-alt',
            'announcement': 'fas fa-bullhorn',
            'workshop': 'fas fa-tools',
            'seminar': 'fas fa-chalkboard-teacher',
            'default': 'fas fa-calendar'
        };
        return icons[activityType?.toLowerCase()] || icons.default;
    }

    // Function to create announcement card
    function createAnnouncementCard(announcement) {
        const startDate = new Date(announcement.start);
        const endDate = announcement.end ? new Date(announcement.end) : null;
        const now = new Date();

        // Determine if event is active, upcoming, or past
        let statusClass = '';
        let statusText = '';

        if (endDate && now > endDate) {
            statusClass = 'past';
            statusText = 'Completed';
        } else if (now >= startDate && (!endDate || now <= endDate)) {
            statusClass = 'active';
            statusText = 'Active';
        } else {
            statusClass = 'upcoming';
            statusText = 'Upcoming';
        }

        return `
            <div class="announcement-card ${statusClass}">
                <div class="announcement-header">
                    <h4 class="announcement-title">${announcement.title}</h4>
                    <span class="announcement-type">${announcement.extendedProps.activity_type || 'Event'}</span>
                </div>

                <p class="announcement-description">
                    ${announcement.extendedProps.description || 'No description available.'}
                </p>

                <div class="announcement-details">
                    <div class="detail-item">
                        <i class="${getActivityIcon(announcement.extendedProps.activity_type)}"></i>
                        <span>${announcement.extendedProps.activity_type || 'General'}</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-users"></i>
                        <span>${announcement.extendedProps.participant_count || 0} participants</span>
                    </div>
                </div>

                <div class="announcement-dates">
                    <div class="date-range">
                        <div class="date-item">
                            <i class="fas fa-play"></i>
                            <span><strong>Start:</strong> ${formatDate(announcement.start)}</span>
                        </div>
                        ${endDate ? `
                            <div class="date-item">
                                <i class="fas fa-stop"></i>
                                <span><strong>End:</strong> ${formatDate(announcement.end)}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    }

    // Function to update statistics
    function updateStatistics(announcements) {
        const now = new Date();
        let totalEvents = announcements.length;
        let upcomingEvents = 0;
        let activeEvents = 0;
        let totalParticipants = 0;

        announcements.forEach(announcement => {
            const startDate = new Date(announcement.start);
            const endDate = announcement.end ? new Date(announcement.end) : null;

            totalParticipants += parseInt(announcement.extendedProps.participant_count) || 0;

            if (now < startDate) {
                upcomingEvents++;
            }

            if (now >= startDate && (!endDate || now <= endDate)) {
                activeEvents++;
            }
        });

        document.getElementById('totalEvents').textContent = totalEvents;
        document.getElementById('upcomingEvents').textContent = upcomingEvents;
        document.getElementById('totalParticipants').textContent = totalParticipants;
        document.getElementById('activeEvents').textContent = activeEvents;
    }

    // Function to load announcements
    async function loadAnnouncements() {
        try {
            const response = await fetch('get_announcements.php');

            if (!response.ok) {
                throw new Error('Failed to fetch announcements');
            }

            const announcements = await response.json();

            // Hide loading indicator
            document.getElementById('loadingIndicator').style.display = 'none';

            if (announcements.length === 0) {
                document.getElementById('noAnnouncements').style.display = 'block';
                return;
            }

            // Sort announcements: latest start date first
            announcements.sort((a, b) => new Date(b.start) - new Date(a.start));

            // Show announcements grid
            document.getElementById('announcementsGrid').style.display = 'grid';

            // Generate announcement cards
            const announcementsHTML = announcements.map(createAnnouncementCard).join('');
            document.getElementById('announcementsGrid').innerHTML = announcementsHTML;

            // Update statistics
            updateStatistics(announcements);

        } catch (error) {
            console.error('Error loading announcements:', error);
            document.getElementById('loadingIndicator').innerHTML = `
                <i class="fas fa-exclamation-triangle"></i>
                Failed to load announcements. Please try again later.
            `;
        }
    }

    // Load announcements on page load
    document.addEventListener('DOMContentLoaded', loadAnnouncements);

    // Refresh announcements every 5 minutes
    setInterval(loadAnnouncements, 300000);
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        showSection('dashboard');
    });
</script>

<script>
    fetch('get_announcements.php')
  .then(res => res.json())
  .then(data => {
    const badge = document.getElementById('announcementBadge');
    if (data.length > 0) {
      badge.textContent = data.length;
      badge.style.display = 'inline-block';
    } else {
      badge.style.display = 'none';
    }
  });

</script>


</body>
</html>
