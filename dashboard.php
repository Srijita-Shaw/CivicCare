<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CivicCare Dashboard</title>

    <style>

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f7f7;
            color: #222;
        }

        /* HEADER */

        header {
            background: #116f70;
            color: white;

            padding: 20px 50px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        .logout {
            background: white;
            color: #116f70;

            padding: 10px 18px;

            border-radius: 8px;

            text-decoration: none;

            font-weight: bold;
        }

        .logout:hover {
            background: #e8eeee;
        }


        /* MAIN CONTAINER */

        .container {
            max-width: 1000px;

            margin: 50px auto;

            padding: 20px;
        }


        /* WELCOME */

        .welcome {
            background: white;

            padding: 30px;

            border-radius: 15px;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.08);
        }

        .welcome h1 {
            color: #116f70;

            margin-top: 0;
        }

        .welcome p {
            color: #555;

            line-height: 1.6;
        }


        /* CARDS */

        .cards {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-top: 30px;
        }

        .card {
            background: white;

            padding: 25px;

            border-radius: 15px;

            text-align: center;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.08);

            text-decoration: none;

            color: inherit;

            display: block;

            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 10px 25px rgba(0,0,0,0.15);

            cursor: pointer;
        }

        .card h3 {
            color: #116f70;

            margin-bottom: 10px;
        }

        .card p {
            color: #666;

            line-height: 1.5;
        }


        /* ADMIN CARD */

        .admin-card {
            margin-top: 25px;

            background: #123f40;

            color: white;

            padding: 22px;

            border-radius: 15px;

            text-decoration: none;

            display: block;

            text-align: center;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.08);

            transition: 0.2s;
        }

        .admin-card:hover {
            transform: translateY(-4px);

            background: #0d3031;
        }

        .admin-card h3 {
            margin: 0 0 8px 0;
        }

        .admin-card p {
            margin: 0;

            opacity: 0.9;
        }


        /* MOBILE */

        @media (max-width: 750px) {

            header {
                padding: 18px 20px;
            }

            .container {
                margin: 25px auto;

                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>


<!-- HEADER -->

<header>

    <h2>🏙️ CivicCare</h2>

    <a href="logout.php" class="logout">
        Logout
    </a>

</header>



<!-- MAIN -->

<div class="container">


    <!-- WELCOME -->

    <div class="welcome">

        <h1>
            Welcome,
            <?= htmlspecialchars($_SESSION["name"]) ?>! 👋
        </h1>

        <p>
            You are successfully logged in to CivicCare.
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($_SESSION["email"]) ?>
        </p>

        <p>
            <strong>Role:</strong>
            <?= htmlspecialchars($_SESSION["role"]) ?>
        </p>

    </div>



    <!-- MAIN FEATURES -->

    <div class="cards">


        <!-- REPORT ISSUE -->

        <a href="report.php" class="card">

            <h3>
                📢 Report Issue
            </h3>

            <p>
                Report problems in your community.
            </p>

        </a>



        <!-- MY REPORTS -->

        <a href="my_reports.php" class="card">

            <h3>
                📋 My Reports
            </h3>

            <p>
                View and track your submitted reports.
            </p>

        </a>



        <!-- PROFILE -->

        <a href="profile.php" class="card">

            <h3>
                👤 My Profile
            </h3>

            <p>
                View your CivicCare account details.
            </p>

        </a>


    </div>



    <!-- ADMIN -->

    <?php if ($_SESSION["role"] === "admin"): ?>

        <a href="admin.php" class="admin-card">

            <h3>
                🛠️ Admin Control Center
            </h3>

            <p>
                Manage community reports and update their status.
            </p>

        </a>

    <?php endif; ?>


</div>


</body>

</html>