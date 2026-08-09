<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "civiccare");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$email = $_SESSION['email'];

$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("User profile not found.");
}

$user = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CivicCare | My Profile</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            min-height: 100vh;
        }

        header {
            background: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        header h2 {
            color: #2563eb;
        }

        .back {
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
        }

        .profile-card {
            background: white;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .profile-icon {
            width: 90px;
            height: 90px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 40px;
            margin: 0 auto 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .info {
            padding: 18px;
            border-bottom: 1px solid #eee;
        }

        .label {
            color: #777;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .value {
            font-size: 18px;
            font-weight: bold;
        }

        .role {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
        }

        .dashboard-btn {
            display: block;
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #2563eb;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }

        .dashboard-btn:hover {
            background: #1d4ed8;
        }

    </style>

</head>

<body>

<header>

    <h2>🏙️ CivicCare</h2>

    <a href="dashboard.php" class="back">
        ← Dashboard
    </a>

</header>

<div class="container">

    <div class="profile-card">

        <div class="profile-icon">
            👤
        </div>

        <h1>My Profile</h1>

        <div class="info">

            <div class="label">
                Full Name
            </div>

            <div class="value">
                <?php echo htmlspecialchars($user['name']); ?>
            </div>

        </div>

        <div class="info">

            <div class="label">
                Email Address
            </div>

            <div class="value">
                <?php echo htmlspecialchars($user['email']); ?>
            </div>

        </div>

        <div class="info">

            <div class="label">
                Account Role
            </div>

            <div class="value">

                <span class="role">
                    <?php echo htmlspecialchars($user['role']); ?>
                </span>

            </div>

        </div>

        <a href="dashboard.php" class="dashboard-btn">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>

</html>