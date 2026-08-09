<?php

session_start();

require_once "config/db.php";


/* ==============================
   ADMIN SECURITY
   ============================== */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role"] !== "admin") {
    header("Location: dashboard.php");
    exit;
}


/* ==============================
   UPDATE REPORT STATUS
   ============================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["report_id"]) && isset($_POST["new_status"])) {

        $reportID = (int) $_POST["report_id"];

        $newStatus = $_POST["new_status"];

        $allowedStatuses = [
            "Reported",
            "In Progress",
            "Resolved"
        ];

        if (in_array($newStatus, $allowedStatuses)) {

            $stmt = $conn->prepare(
                "UPDATE reports
                 SET status = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "si",
                $newStatus,
                $reportID
            );

            $stmt->execute();

            $stmt->close();
        }

        header("Location: admin.php");

        exit;
    }
}


/* ==============================
   DASHBOARD STATISTICS
   ============================== */


/* Total */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM reports"
);

$totalReports =
    $result->fetch_assoc()["total"];


/* Critical */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM reports
     WHERE severity = 'Critical'"
);

$criticalReports =
    $result->fetch_assoc()["total"];


/* High Priority */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM reports
     WHERE severity = 'High'"
);

$highReports =
    $result->fetch_assoc()["total"];


/* In Progress */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM reports
     WHERE status = 'In Progress'"
);

$inProgressReports =
    $result->fetch_assoc()["total"];


/* Resolved */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM reports
     WHERE status = 'Resolved'"
);

$resolvedReports =
    $result->fetch_assoc()["total"];


/* Resolution Rate */

if ($totalReports > 0) {

    $resolutionRate =
        round(
            ($resolvedReports / $totalReports) * 100
        );

} else {

    $resolutionRate = 0;
}


/* ==============================
   GET REPORTS
   ============================== */

$reports = $conn->query(

    "SELECT
        reports.*,
        users.name AS user_name,
        users.email AS user_email

     FROM reports

     JOIN users
     ON reports.user_id = users.id

     ORDER BY
        reports.priority_score DESC,
        reports.created_at DESC"

);

?>


<!DOCTYPE html>

<html lang="en">


<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>CivicCare Admin</title>


<style>


* {

    box-sizing: border-box;

    font-family: Arial, sans-serif;

}


body {

    margin: 0;

    background: #f3f7f7;

    color: #222;

}


/* ==============================
   HEADER
   ============================== */

header {

    background: #123f40;

    color: white;

    padding: 20px 50px;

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

    background:
    rgba(255,255,255,0.15);

    padding: 10px 16px;

    border-radius: 8px;

}


/* ==============================
   CONTAINER
   ============================== */

.container {

    max-width: 1200px;

    margin: 40px auto;

    padding: 20px;

}


h1 {

    color: #123f40;

    margin-bottom: 8px;

}


.subtitle {

    color: #777;

    margin-bottom: 30px;

}


/* ==============================
   STATISTICS
   ============================== */

.stats {

    display: grid;

    grid-template-columns:
    repeat(5, 1fr);

    gap: 15px;

    margin-bottom: 30px;

}


.stat {

    background: white;

    padding: 22px 15px;

    border-radius: 15px;

    text-align: center;

    box-shadow:
    0 5px 20px rgba(0,0,0,0.07);

}


.stat-number {

    font-size: 30px;

    font-weight: bold;

    color: #116f70;

    margin-bottom: 6px;

}


.stat-title {

    color: #777;

    font-size: 14px;

}


/* ==============================
   RESOLUTION RATE
   ============================== */

.impact {

    background: white;

    padding: 25px;

    border-radius: 15px;

    margin-bottom: 35px;

    box-shadow:
    0 5px 20px rgba(0,0,0,0.07);

}


.impact-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

}


.impact-header h2 {

    margin: 0;

    color: #123f40;

}


.rate {

    font-size: 28px;

    font-weight: bold;

    color: #15803d;

}


.progress-bar {

    width: 100%;

    height: 12px;

    background: #e5e7eb;

    border-radius: 20px;

    margin-top: 15px;

    overflow: hidden;

}


.progress-fill {

    height: 100%;

    width: <?= $resolutionRate ?>%;

    background: #15803d;

    border-radius: 20px;

}


/* ==============================
   PRIORITY SECTION
   ============================== */

.priority-section {

    background: #fff7ed;

    border-left: 5px solid #ea580c;

    padding: 22px;

    border-radius: 12px;

    margin-bottom: 30px;

}


.priority-section h2 {

    margin-top: 0;

    color: #9a3412;

}


.priority-item {

    background: white;

    padding: 15px;

    border-radius: 10px;

    margin-top: 10px;

    display: flex;

    justify-content: space-between;

    align-items: center;

}


.priority-score {

    font-weight: bold;

    color: #dc2626;

}


/* ==============================
   REPORT
   ============================== */

.report {

    background: white;

    padding: 25px;

    border-radius: 15px;

    margin-bottom: 20px;

    box-shadow:
    0 5px 20px rgba(0,0,0,0.07);

}


.report-top {

    display: flex;

    justify-content: space-between;

    align-items: flex-start;

}


.report-id {

    color: #116f70;

    font-weight: bold;

}


.title {

    font-size: 21px;

    font-weight: bold;

    margin-top: 6px;

}


.details {

    display: grid;

    grid-template-columns:
    repeat(4, 1fr);

    gap: 12px;

    margin-top: 20px;

}


.detail {

    background: #f7fafa;

    padding: 13px;

    border-radius: 8px;

}


.detail strong {

    display: block;

    color: #777;

    font-size: 11px;

    margin-bottom: 5px;

}


/* ==============================
   BADGES
   ============================== */

.badge {

    display: inline-block;

    padding: 8px 13px;

    border-radius: 20px;

    font-size: 13px;

    font-weight: bold;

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


/* ==============================
   DESCRIPTION
   ============================== */

.description {

    margin-top: 18px;

    color: #555;

    line-height: 1.6;

}


.user-info {

    margin-top: 18px;

    padding: 14px;

    background: #f8fafc;

    border-radius: 9px;

    color: #555;

}


/* ==============================
   EVIDENCE
   ============================== */

.evidence {

    margin-top: 18px;

}


.evidence img {

    width: 200px;

    max-height: 150px;

    object-fit: cover;

    border-radius: 10px;

    margin-top: 8px;

}


/* ==============================
   BUTTONS
   ============================== */

.actions {

    display: flex;

    gap: 10px;

    margin-top: 20px;

}


.actions button {

    border: none;

    padding: 11px 16px;

    border-radius: 8px;

    color: white;

    font-weight: bold;

    cursor: pointer;

}


.in-progress {

    background: #d97706;

}


.mark-resolved {

    background: #15803d;

}


.actions button:hover {

    opacity: 0.85;

}


/* ==============================
   MOBILE
   ============================== */

@media(max-width:900px) {

    .stats {

        grid-template-columns:
        repeat(2, 1fr);

    }

    .details {

        grid-template-columns:
        repeat(2, 1fr);

    }

}


@media(max-width:600px) {

    header {

        padding: 15px 20px;

    }

    .stats {

        grid-template-columns: 1fr;

    }

    .details {

        grid-template-columns: 1fr;

    }

    .report-top {

        flex-direction: column;

        gap: 15px;

    }

    .priority-item {

        flex-direction: column;

        align-items: flex-start;

        gap: 8px;

    }

}


</style>

</head>


<body>


<header>

<div class="logo">

🏙️ CivicCare | Admin

</div>


<a href="dashboard.php"
class="back">

← Dashboard

</a>

</header>



<div class="container">


<h1>

🛠️ Admin Control Center

</h1>


<p class="subtitle">

Monitor, prioritize and resolve
community problems.

</p>



<!-- ==============================
     STATISTICS
     ============================== -->


<div class="stats">


<div class="stat">

<div class="stat-number">

<?= $totalReports ?>

</div>

<div class="stat-title">

Total Reports

</div>

</div>


<div class="stat">

<div class="stat-number">

<?= $criticalReports ?>

</div>

<div class="stat-title">

🔴 Critical

</div>

</div>


<div class="stat">

<div class="stat-number">

<?= $highReports ?>

</div>

<div class="stat-title">

🟠 High Priority

</div>

</div>


<div class="stat">

<div class="stat-number">

<?= $inProgressReports ?>

</div>

<div class="stat-title">

🟡 In Progress

</div>

</div>


<div class="stat">

<div class="stat-number">

<?= $resolvedReports ?>

</div>

<div class="stat-title">

🟢 Resolved

</div>

</div>


</div>



<!-- ==============================
     IMPACT DASHBOARD
     ============================== -->


<div class="impact">


<div class="impact-header">

<h2>

📊 CivicCare Impact

</h2>


<div class="rate">

<?= $resolutionRate ?>%

</div>

</div>


<p>

Community issue resolution rate

</p>


<div class="progress-bar">

<div class="progress-fill">

</div>

</div>


</div>



<!-- ==============================
     PRIORITY ALERT
     ============================== -->


<div class="priority-section">


<h2>

🚨 Highest Priority Issues

</h2>


<p>

CivicCare automatically places
urgent complaints at the top.

</p>


<?php

$priorityReports = $conn->query(

    "SELECT id, title, category,
            severity, priority_score

     FROM reports

     WHERE status != 'Resolved'

     ORDER BY priority_score DESC

     LIMIT 5"

);


if ($priorityReports->num_rows > 0):

?>


<?php while (
    $priority =
    $priorityReports->fetch_assoc()
): ?>


<div class="priority-item">


<div>

<strong>

#CC<?= str_pad(
    $priority["id"],
    4,
    "0",
    STR_PAD_LEFT
) ?>

</strong>


<br>


<?= htmlspecialchars(
    $priority["title"]
) ?>


<br>


<small>

<?= htmlspecialchars(
    $priority["category"]
) ?>

•

<?= htmlspecialchars(
    $priority["severity"]
) ?>

</small>


</div>


<div class="priority-score">

<?= htmlspecialchars(
    $priority["priority_score"]
) ?>/100

</div>


</div>


<?php endwhile; ?>


<?php else: ?>


<p>

🎉 No unresolved high-priority
issues right now!

</p>


<?php endif; ?>


</div>



<!-- ==============================
     ALL REPORTS
     ============================== -->


<h2>

📋 Community Reports

</h2>


<br>


<?php if (
    $reports->num_rows > 0
): ?>


<?php while (
    $report =
    $reports->fetch_assoc()
): ?>


<div class="report">


<div class="report-top">


<div>


<div class="report-id">

#CC<?= str_pad(
    $report["id"],
    4,
    "0",
    STR_PAD_LEFT
) ?>

</div>


<div class="title">

<?= htmlspecialchars(
    $report["title"]
) ?>

</div>

</div>


<?php

$statusClass = "reported";

if (
    $report["status"]
    === "In Progress"
) {

    $statusClass = "progress";

}

if (
    $report["status"]
    === "Resolved"
) {

    $statusClass = "resolved";

}

?>


<div class="badge <?= $statusClass ?>">

<?= htmlspecialchars(
    $report["status"]
) ?>

</div>


</div>



<div class="details">


<div class="detail">

<strong>

CATEGORY

</strong>

<?= htmlspecialchars(
    $report["category"]
) ?>

</div>


<div class="detail">

<strong>

LOCATION

</strong>

📍

<?= htmlspecialchars(
    $report["location"]
) ?>

</div>


<div class="detail">

<strong>

SEVERITY

</strong>

<?= htmlspecialchars(
    $report["severity"]
) ?>

</div>


<div class="detail">

<strong>

PRIORITY

</strong>


<span class="badge priority">

<?= htmlspecialchars(
    $report["priority_score"]
) ?>/100

</span>


</div>


</div>



<div class="description">

<strong>

Description:

</strong>

<br>


<?= nl2br(
    htmlspecialchars(
        $report["description"]
    )
) ?>


</div>



<div class="user-info">

👤

<strong>

Reported by:

</strong>


<?= htmlspecialchars(
    $report["user_name"]
) ?>


&nbsp; | &nbsp;


📧

<?= htmlspecialchars(
    $report["user_email"]
) ?>


</div>



<?php if (
    !empty($report["image"])
): ?>


<div class="evidence">

<strong>

📷 Evidence:

</strong>


<br>


<img

src="uploads/<?= htmlspecialchars(
    $report["image"]
) ?>"

alt="Evidence"

>


</div>


<?php endif; ?>



<div class="actions">


<?php if (
    $report["status"]
    !== "In Progress"
): ?>


<form method="POST">


<input

type="hidden"

name="report_id"

value="<?= $report["id"] ?>"

>


<input

type="hidden"

name="new_status"

value="In Progress"

>


<button

type="submit"

class="in-progress"

>

🔧 Mark In Progress

</button>


</form>


<?php endif; ?>



<?php if (
    $report["status"]
    !== "Resolved"
): ?>


<form method="POST">


<input

type="hidden"

name="report_id"

value="<?= $report["id"] ?>"

>


<input

type="hidden"

name="new_status"

value="Resolved"

>


<button

type="submit"

class="mark-resolved"

>

✅ Mark Resolved

</button>


</form>


<?php endif; ?>


</div>


</div>


<?php endwhile; ?>


<?php else: ?>


<p>

No community reports yet.

</p>


<?php endif; ?>


</div>


</body>

</html>