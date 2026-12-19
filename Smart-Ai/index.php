<?php
session_start();

/*
=========================================================
 SMART STUDENT AI
 Single Page Major Project
 PHP + HTML + CSS + JavaScript
=========================================================
*/

$students = [

    [
        "id" => 1,
        "name" => "Vishal Kumar",
        "email" => "vishal@gmail.com",
        "attendance" => 85,
        "study" => 4,
        "assignment" => 82,
        "internal" => 78,
        "sgpa" => 7.8
    ],

    [
        "id" => 2,
        "name" => "Amit Kumar",
        "email" => "amit@gmail.com",
        "attendance" => 72,
        "study" => 3,
        "assignment" => 70,
        "internal" => 68,
        "sgpa" => 7.0
    ],

    [
        "id" => 3,
        "name" => "Bishal Kumar",
        "email" => "bishal@gmail.com",
        "attendance" => 58,
        "study" => 1,
        "assignment" => 50,
        "internal" => 45,
        "sgpa" => 5.8
    ],

    [
        "id" => 4,
        "name" => "Rahul Kumar",
        "email" => "rahul@gmail.com",
        "attendance" => 92,
        "study" => 6,
        "assignment" => 90,
        "internal" => 88,
        "sgpa" => 8.8
    ]

];

/*
=========================================================
 AI PREDICTION FUNCTION
=========================================================
*/

function predictPerformance(
    $attendance,
    $study,
    $assignment,
    $internal,
    $sgpa
) {

    /*
    Normalize all features to 0-100
    */

    $attendanceScore = $attendance;

    $studyScore = min(
        ($study / 8) * 100,
        100
    );

    $assignmentScore = $assignment;

    $internalScore = $internal;

    $sgpaScore = ($sgpa / 10) * 100;


    /*
    Weighted model
    */

    $score =
        ($attendanceScore * 0.25) +
        ($studyScore * 0.15) +
        ($assignmentScore * 0.20) +
        ($internalScore * 0.20) +
        ($sgpaScore * 0.20);


    /*
    Classification
    */

    if ($score >= 75) {

        $prediction = "High";

    } elseif ($score >= 60) {

        $prediction = "Medium";

    } else {

        $prediction = "Low";
    }


    /*
    Confidence estimation
    */

    if ($prediction == "High") {

        $confidence = min(
            95,
            70 + (($score - 75) * 1.5)
        );

    } elseif ($prediction == "Medium") {

        $confidence = 65;

    } else {

        $confidence = min(
            95,
            70 + ((60 - $score) * 1.5)
        );
    }


    return [
        "score" => round($score, 2),
        "prediction" => $prediction,
        "confidence" => round($confidence, 2)
    ];
}


/*
=========================================================
 DASHBOARD STATISTICS
=========================================================
*/

$totalStudents = count($students);

$totalAttendance = 0;

$high = 0;
$medium = 0;
$low = 0;

foreach ($students as $student) {

    $totalAttendance +=
        $student["attendance"];

    $result = predictPerformance(
        $student["attendance"],
        $student["study"],
        $student["assignment"],
        $student["internal"],
        $student["sgpa"]
    );

    if ($result["prediction"] == "High") {
        $high++;
    }

    elseif ($result["prediction"] == "Medium") {
        $medium++;
    }

    else {
        $low++;
    }
}

$averageAttendance =
    $totalStudents > 0
    ? $totalAttendance / $totalStudents
    : 0;


/*
=========================================================
 SINGLE STUDENT PREDICTION
=========================================================
*/

$predictionResult = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $attendance =
        (float)$_POST["attendance"];

    $study =
        (float)$_POST["study"];

    $assignment =
        (float)$_POST["assignment"];

    $internal =
        (float)$_POST["internal"];

    $sgpa =
        (float)$_POST["sgpa"];

    $predictionResult =
        predictPerformance(
            $attendance,
            $study,
            $assignment,
            $internal,
            $sgpa
        );
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>
Smart Student AI
</title>

<style>

/* =====================================================
   GLOBAL
===================================================== */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

    font-family:
        Arial,
        sans-serif;
}

body {

    background: #f1f5f9;

    color: #172033;
}


/* =====================================================
   NAVBAR
===================================================== */

.navbar {

    background: #172554;

    color: white;

    padding: 18px 5%;

    display: flex;

    justify-content:
        space-between;

    align-items: center;
}

.logo {

    font-size: 22px;

    font-weight: bold;
}

.navbar span {

    color: #dbeafe;
}


/* =====================================================
   CONTAINER
===================================================== */

.container {

    width: 92%;

    max-width: 1250px;

    margin: 30px auto;
}


/* =====================================================
   HEADER
===================================================== */

.header {

    margin-bottom: 25px;
}

.header h1 {

    font-size: 32px;

    margin-bottom: 8px;
}

.header p {

    color: #64748b;
}


/* =====================================================
   STAT CARDS
===================================================== */

.cards {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 20px;

    margin-bottom: 30px;
}

.card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    box-shadow:
        0 5px 20px
        rgba(0,0,0,.08);
}

.card h3 {

    color: #64748b;

    font-size: 15px;
}

.card strong {

    display: block;

    font-size: 32px;

    margin-top: 10px;

    color: #2563eb;
}


/* =====================================================
   MAIN GRID
===================================================== */

.main-grid {

    display: grid;

    grid-template-columns:
        1fr 1.5fr;

    gap: 25px;
}


/* =====================================================
   BOX
===================================================== */

.box {

    background: white;

    padding: 25px;

    border-radius: 15px;

    box-shadow:
        0 5px 20px
        rgba(0,0,0,.08);
}

.box h2 {

    margin-bottom: 20px;
}


/* =====================================================
   FORM
===================================================== */

.form-group {

    margin-bottom: 15px;
}

.form-group label {

    display: block;

    margin-bottom: 6px;

    font-weight: bold;

    font-size: 14px;
}

.form-group input {

    width: 100%;

    padding: 12px;

    border: 1px solid #cbd5e1;

    border-radius: 8px;

    outline: none;
}

.form-group input:focus {

    border-color: #2563eb;
}


button {

    width: 100%;

    padding: 13px;

    border: none;

    border-radius: 8px;

    background: #2563eb;

    color: white;

    font-size: 16px;

    cursor: pointer;
}

button:hover {

    background: #1d4ed8;
}


/* =====================================================
   PREDICTION
===================================================== */

.prediction {

    margin-top: 20px;

    padding: 20px;

    border-radius: 12px;

    background: #eff6ff;
}

.prediction h3 {

    margin-bottom: 10px;
}

.high {

    color: #15803d;

    font-weight: bold;
}

.medium {

    color: #ca8a04;

    font-weight: bold;
}

.low {

    color: #dc2626;

    font-weight: bold;
}


/* =====================================================
   TABLE
===================================================== */

table {

    width: 100%;

    border-collapse:
        collapse;
}

th,
td {

    padding: 12px;

    border-bottom:
        1px solid #e2e8f0;

    text-align: left;
}

th {

    background: #172554;

    color: white;
}

tr:hover {

    background: #f8fafc;
}


/* =====================================================
   PROGRESS
===================================================== */

.progress {

    width: 100%;

    height: 8px;

    background: #e2e8f0;

    border-radius: 10px;

    overflow: hidden;
}

.progress-bar {

    height: 100%;

    background: #2563eb;
}


/* =====================================================
   FOOTER
===================================================== */

footer {

    text-align: center;

    padding: 30px;

    color: #64748b;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 1000px) {

    .cards {

        grid-template-columns:
            repeat(2, 1fr);
    }

    .main-grid {

        grid-template-columns:
            1fr;
    }
}


@media(max-width: 600px) {

    .cards {

        grid-template-columns:
            1fr;
    }

    .navbar {

        flex-direction:
            column;

        gap: 10px;
    }

    table {

        font-size: 12px;
    }

}

</style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<div class="navbar">

<div class="logo">

🎓 Smart Student AI

</div>

<span>

Machine Learning Based Academic System

</span>

</div>


<!-- =====================================================
     MAIN
===================================================== -->

<div class="container">


<div class="header">

<h1>
Student Performance Dashboard
</h1>

<p>
AI-powered student academic performance analysis
</p>

</div>


<!-- =====================================================
     STATISTICS
===================================================== -->

<div class="cards">


<div class="card">

<h3>
Total Students
</h3>

<strong>
<?= $totalStudents ?>
</strong>

</div>


<div class="card">

<h3>
Average Attendance
</h3>

<strong>
<?= number_format(
    $averageAttendance,
    1
) ?>%
</strong>

</div>


<div class="card">

<h3>
High Performers
</h3>

<strong>
<?= $high ?>
</strong>

</div>


<div class="card">

<h3>
At Risk Students
</h3>

<strong>
<?= $low ?>
</strong>

</div>


</div>


<!-- =====================================================
     MAIN GRID
===================================================== -->

<div class="main-grid">


<!-- =====================================================
     AI FORM
===================================================== -->

<div class="box">

<h2>
🤖 AI Performance Prediction
</h2>

<form method="POST">


<div class="form-group">

<label>
Attendance (%)
</label>

<input
type="number"
name="attendance"
min="0"
max="100"
step="0.1"
placeholder="Example: 85"
required
>

</div>


<div class="form-group">

<label>
Study Hours / Day
</label>

<input
type="number"
name="study"
min="0"
max="24"
step="0.1"
placeholder="Example: 4"
required
>

</div>


<div class="form-group">

<label>
Assignment Score
</label>

<input
type="number"
name="assignment"
min="0"
max="100"
step="0.1"
placeholder="Example: 80"
required
>

</div>


<div class="form-group">

<label>
Internal Marks
</label>

<input
type="number"
name="internal"
min="0"
max="100"
step="0.1"
placeholder="Example: 75"
required
>

</div>


<div class="form-group">

<label>
Previous SGPA
</label>

<input
type="number"
name="sgpa"
min="0"
max="10"
step="0.1"
placeholder="Example: 7.5"
required
>

</div>


<button type="submit">

Predict Performance

</button>


</form>


<?php if ($predictionResult): ?>


<div class="prediction">

<h3>

Prediction:

<span
class="<?= strtolower(
    $predictionResult["prediction"]
) ?>"
>

<?= $predictionResult["prediction"] ?>

</span>

</h3>


<p>

Performance Score:

<strong>

<?= $predictionResult["score"] ?>

/ 100

</strong>

</p>


<p>

Confidence:

<strong>

<?= $predictionResult["confidence"] ?>%

</strong>

</p>


</div>


<?php endif; ?>


</div>


<!-- =====================================================
     STUDENT TABLE
===================================================== -->

<div class="box">

<h2>
📊 Student Performance
</h2>


<table>

<thead>

<tr>

<th>
Name
</th>

<th>
Attendance
</th>

<th>
SGPA
</th>

<th>
Prediction
</th>

</tr>

</thead>


<tbody>


<?php foreach (
    $students
    as $student
): ?>


<?php

$result =
predictPerformance(

    $student["attendance"],

    $student["study"],

    $student["assignment"],

    $student["internal"],

    $student["sgpa"]

);

?>


<tr>

<td>

<strong>

<?= htmlspecialchars(
    $student["name"]
) ?>

</strong>

</td>


<td>

<?= $student["attendance"] ?>%

<div class="progress">

<div
class="progress-bar"
style="width:
<?= $student["attendance"] ?>%"
>
</div>

</div>

</td>


<td>

<?= $student["sgpa"] ?>

</td>


<td>

<span
class="<?= strtolower(
    $result["prediction"]
) ?>"
>

<?= $result["prediction"] ?>

</span>

</td>


</tr>


<?php endforeach; ?>


</tbody>

</table>


</div>


</div>


<!-- =====================================================
     PROJECT INFORMATION
===================================================== -->

<div class="box"
style="margin-top:25px;">


<h2>
📚 Project Information
</h2>


<p>

<strong>
Project:
</strong>

Smart Student Performance
Prediction & Management System

</p>


<br>


<p>

<strong>
Machine Learning Features:
</strong>

Attendance, Study Hours,
Assignment Score, Internal Marks
and Previous SGPA.

</p>


<br>


<p>

<strong>
Prediction Classes:
</strong>

High, Medium and Low.

</p>


<br>


<p>

<strong>
Technology:
</strong>

PHP, HTML, CSS, JavaScript
and Machine Learning concepts.

</p>


</div>


</div>


<footer>

Smart Student AI —
Major College Project

</footer>


</body>

</html>