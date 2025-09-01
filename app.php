<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $applicationNo = $_POST['application_no'];
    $fullName = $_POST['full_name'];
    $dob = $_POST['dob'];
    $nationality = $_POST['nationality'];
    $address = $_POST['address'];
    $passportType = $_POST['passport_type'];

    // Connect to the database
    $con = new mysqli("localhost", "root", "", "passport");
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Insert into 'user' table
    $stmt = $con->prepare("INSERT INTO user (application_no, full_name, dob, nationality, address, passport_type) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $applicationNo, $fullName, $dob, $nationality, $address, $passportType);

    if ($stmt->execute()) {
        echo "<center><h2>Application Submitted Successfully!</h2></center>";
        echo "<center><p>Your Application Number is <strong>$applicationNo</strong></p></center>";
        echo '<center><a href="dashboard.php"><button>Go to Dashboard</button></a></center>";';
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $con->close();
}
?>
