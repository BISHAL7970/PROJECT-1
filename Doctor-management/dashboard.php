<?php
session_start();
include("connect.php");

if(!isset($_SESSION['user_name'])){
    header("Location: login.php");
    exit();
}

$section = isset($_GET['section']) ? $_GET['section'] : 'home';
?>
<link rel="stylesheet" href="style.css">

<div class="navbar">
    <a href="dashboard.php?section=patients">Patients</a>
    <a href="dashboard.php?section=doctors">Doctors</a>
    <a href="dashboard.php?section=appointments">Appointments</a>
    <a href="dashboard.php?section=billing">Billing</a>
    <a href="logout.php">Log Out</a>
</div>

<div class="container">
    <h2>Welcome <?php echo $_SESSION['user_name']; ?></h2>

    <?php
    // Patients
    if($section == 'patients'){
        echo "<h3>Patient Records</h3>";
        $sql = "SELECT * FROM patients";
        $result = mysqli_query($con, $sql);
        echo "<table border='1' width='100%' cellpadding='10'>
                <tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Mobile</th><th>Disease</th></tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['age']."</td>
                    <td>".$row['gender']."</td>
                    <td>".$row['mobile']."</td>
                    <td>".$row['disease']."</td>
                    

                  </tr>";
        }
        echo "</table>";
    }

    // Doctors
    if($section == 'doctors'){
        echo "<h3>Doctor Records</h3>";
        $sql = "SELECT * FROM doctors";
        $result = mysqli_query($con, $sql);
        echo "<table border='1' width='100%' cellpadding='10'>
                <tr><th>ID</th><th>Name</th><th>Specialization</th><th>Mobile</th></tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['specialization']."</td>
                    <td>".$row['mobile']."</td>
                    
                  </tr>";
        }
        echo "</table>";
    }

    // Appointments
    if($section == 'appointments'){
        echo "<h3>Appointments</h3>";
        $sql = "SELECT a.id, p.name AS patient, d.name AS doctor, a.date, a.time 
                FROM appointments a 
                JOIN patients p ON a.patient_id=p.id 
                JOIN doctors d ON a.doctor_id=d.id";
        $result = mysqli_query($con, $sql);
        echo "<table border='1' width='100%' cellpadding='10'>
                <tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th></tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['patient']."</td>
                    <td>".$row['doctor']."</td>
                    <td>".$row['date']."</td>
                    <td>".$row['time']."</td>
                  </tr>";
        }
        echo "</table>";
    }

    // Billing
    if($section == 'billing'){
        echo "<h3>Billing Records</h3>";
        $sql = "SELECT b.id, p.name AS patient, b.amount, b.date 
                FROM billing b 
                JOIN patients p ON b.patient_id=p.id";
        $result = mysqli_query($con, $sql);
        echo "<table border='1' width='100%' cellpadding='10'>
                <tr><th>ID</th><th>Patient</th><th>Amount</th><th>Date</th></tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['patient']."</td>
                    <td>".$row['amount']."</td>
                    <td>".$row['date']."</td>
                  </tr>";
        }
        echo "</table>";
        
    }
    ?>
    <div class="navbar">
    <a href="add_patient.php">Add Patient</a>
    <a href="add_doctor.php">Add Doctor</a>
    <a href="book_appointment.php">Book Appointment</a>
    <a href="billing.php">Generate Bill</a>
    <a href="logout.php">Log Out</a>
</div>

</div>
