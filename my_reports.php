<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT id, category, title, description, location, severity,
            priority_score, image, status, created_at
     FROM reports
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $userID);
$stmt->execute();

$reports = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Reports | CivicCare</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f7f7;
    color: #222;
}

header {
    background: #116f70;
    color: white;
    padding: 18px 50px;

    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 24px;
    font-weight: bold;
}

.back {
    color: white;
    text-decoration: none;
    background: rgba(255,255,255,0.15);
    padding: 9px 15px;
    border-radius: 8px;
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

h1 {
    color: #116f70;
    margin-bottom: 8px;
}

.subtitle {
    color: #777;
    margin-bottom: 30px;
}

.report {
    background: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 20px;

    box-shadow: 0 5px 20px rgba(0,0,0,0.07);
}

.report-header {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 15px;
}

.report-id {
    color: #116f70;
    font-weight: bold;
}

.title {
    font-size: 20px;
    font-weight: bold;
    margin-top: 7px;
}

.details {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-top: 18px;
}

.detail {
    background: #f7fafa;
    padding: 13px;
    border-radius: 8px;
}

.detail strong {
    display: block;
    color: #777;
    font-size: 12px;
    margin-bottom: 5px;
}

.badge {
    padding: 8px 13px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
    display: inline-block;
}

.reported {
    background: #fee2e2;
    color: #991b1b;
}

.progress {
    background: #fef3c7;
    color: #92400e;
}

.resolved {
    background: #dcfce7;
    color: #166534;
}

.priority {
    background: #e0f2fe;
    color: #075985;
}

.image {
    margin-top: 18px;
}

.image img {
    max-width: 220px;
    max-height: 160px;
    object-fit: cover;
    border-radius: 10px;
}

.description {
    margin-top: 18px;
    color: #555;
    line-height: 1.6;
}

.empty {
    background: white;
    padding: 50px;
    border-radius: 15px;
    text-align: center;
    color: #777;
}

.new-report {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 20px;
    background: #116f70;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
}

@media(max-width:700px) {

    header {
        padding: 15px 20px;
    }

    .container {
        margin: 20px auto;
    }

    .details {
        grid-template-columns: 1fr;
    }

    .report-header {
        flex-direction: column;
    }
}

</style>

</head>

<body>

<header>

<div class="logo">
🏙️ CivicCare
</div>

<a href="dashboard.php" class="back">
← Dashboard
</a>

</header>


<div class="container">

<h1>📋 My Reports</h1>

<p class="subtitle">
Track the problems you have reported in your community.
</p>


<?php if ($reports->num_rows > 0): ?>

    <?php while ($report = $reports->fetch_assoc()): ?>

        <div class="report">

            <div class="report-header">

                <div>

                    <div class="report-id">
                        #CC<?= str_pad($report["id"], 4, "0", STR_PAD_LEFT) ?>
                    </div>

                    <div class="title">
                        <?= htmlspecialchars($report["title"]) ?>
                    </div>

                </div>


                <?php

                $statusClass = "reported";

                if ($report["status"] === "In Progress") {
                    $statusClass = "progress";
                }

                if ($report["status"] === "Resolved") {
                    $statusClass = "resolved";
                }

                ?>

                <div class="badge <?= $statusClass ?>">
                    <?= htmlspecialchars($report["status"]) ?>
                </div>

            </div>


            <div class="details">

                <div class="detail">

                    <strong>CATEGORY</strong>

                    <?= htmlspecialchars($report["category"]) ?>

                </div>


                <div class="detail">

                    <strong>LOCATION</strong>

                    📍 <?= htmlspecialchars($report["location"]) ?>

                </div>


                <div class="detail">

                    <strong>SEVERITY</strong>

                    <?= htmlspecialchars($report["severity"]) ?>

                </div>


                <div class="detail">

                    <strong>PRIORITY SCORE</strong>

                    <span class="badge priority">
                        <?= htmlspecialchars($report["priority_score"]) ?>/100
                    </span>

                </div>


                <div class="detail">

                    <strong>DATE REPORTED</strong>

                    <?= date("d M Y", strtotime($report["created_at"])) ?>

                </div>

            </div>


            <div class="description">

                <strong>Description:</strong><br>

                <?= nl2br(htmlspecialchars($report["description"])) ?>

            </div>


            <?php if (!empty($report["image"])): ?>

                <div class="image">

                    <strong>Uploaded Evidence:</strong><br><br>

                    <img
                        src="uploads/<?= htmlspecialchars($report["image"]) ?>"
                        alt="Report image"
                    >

                </div>

            <?php endif; ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="empty">

        <h2>No Reports Yet</h2>

        <p>You haven't reported any community problems.</p>

        <a href="report.php" class="new-report">
            🚨 Report a Problem
        </a>

    </div>

<?php endif; ?>


</div>

</body>
</html>