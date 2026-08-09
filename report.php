<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $category = $_POST["category"];
    $description = trim($_POST["description"]);
    $location = trim($_POST["location"]);
    $severity = $_POST["severity"];

    // Calculate smart priority score
    $severityScore = [
        "Low" => 20,
        "Medium" => 50,
        "High" => 75,
        "Critical" => 100
    ];

    $priorityScore = $severityScore[$severity];

    // Handle image upload
    $imageName = NULL;

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {

        $uploadDir = "uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        $allowed = ["jpg", "jpeg", "png", "webp"];

        if (in_array($extension, $allowed)) {

            $imageName = time() . "_" . basename($_FILES["image"]["name"]);

            move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                $uploadDir . $imageName
            );
        }
    }

    // Insert report into database
    $stmt = $conn->prepare(
        "INSERT INTO reports
        (user_id, category, title, description, location, severity, priority_score, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isssssis",
        $_SESSION["user_id"],
        $category,
        $title,
        $description,
        $location,
        $severity,
        $priorityScore,
        $imageName
    );

    if ($stmt->execute()) {

        $reportID = $conn->insert_id;

        $message = "Report submitted successfully! Complaint ID: #CC" . str_pad($reportID, 4, "0", STR_PAD_LEFT);

        $messageType = "success";

    } else {

        $message = "Something went wrong. Please try again.";
        $messageType = "error";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Report Problem | CivicCare</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f7f7;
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
}

.container {
    max-width: 800px;
    margin: 40px auto;
    padding: 20px;
}

.form-box {
    background: white;
    padding: 35px;
    border-radius: 18px;

    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}

h1 {
    color: #116f70;
    margin-bottom: 8px;
}

.subtitle {
    color: #777;
    margin-bottom: 30px;
}

label {
    display: block;
    margin-top: 18px;
    margin-bottom: 8px;
    font-weight: bold;
}

input,
select,
textarea {
    width: 100%;
    padding: 13px;

    border: 1px solid #ccc;
    border-radius: 9px;

    font-size: 15px;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

button {
    width: 100%;
    margin-top: 25px;

    padding: 15px;

    border: none;
    border-radius: 9px;

    background: #116f70;
    color: white;

    font-size: 17px;
    font-weight: bold;

    cursor: pointer;
}

button:hover {
    background: #0d5f60;
}

.message {
    padding: 15px;
    border-radius: 9px;
    margin-bottom: 20px;
    text-align: center;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.info {
    margin-top: 25px;
    padding: 15px;
    background: #ecfeff;
    border-radius: 10px;
    color: #155e75;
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

<div class="form-box">

<h1>Report a Community Problem</h1>

<p class="subtitle">
Help make your community safer and better.
</p>


<?php if ($message != ""): ?>

<div class="message <?= $messageType ?>">
    <?= htmlspecialchars($message) ?>
</div>

<?php endif; ?>


<form method="POST" enctype="multipart/form-data">


<label>Problem Title</label>

<input
type="text"
name="title"
placeholder="Example: Large pothole near college gate"
required
>


<label>Category</label>

<select name="category" required>

<option value="">Select category</option>

<option value="Road Damage">🕳️ Road Damage</option>

<option value="Garbage">🗑️ Garbage</option>

<option value="Water Leakage">🚰 Water Leakage</option>

<option value="Street Light">💡 Street Light</option>

<option value="Cleanliness">🧹 Cleanliness</option>

<option value="Public Safety">🚨 Public Safety</option>

<option value="Other">📌 Other</option>

</select>


<label>Description</label>

<textarea
name="description"
placeholder="Describe the problem..."
required
></textarea>


<label>Location</label>

<input
type="text"
name="location"
placeholder="Example: Main Road, Block A"
required
>


<label>Severity</label>

<select name="severity" required>

<option value="Low">🟢 Low</option>

<option value="Medium" selected>🟡 Medium</option>

<option value="High">🟠 High</option>

<option value="Critical">🔴 Critical</option>

</select>


<label>Upload Photo</label>

<input
type="file"
name="image"
accept=".jpg,.jpeg,.png,.webp"
>


<button type="submit">
🚨 Submit Report
</button>

</form>


<div class="info">

<strong>💡 Smart Priority System</strong>

<br><br>

Your report receives a priority score based on its severity.
Critical issues are automatically given the highest priority.

</div>

</div>

</div>

</body>

</html>