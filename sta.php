<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $applicationNo = $_POST['application_no'];

    // Connect to database
    $conn = new mysqli("localhost", "root", "", "passport");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query by application number
    $stmt = $conn->prepare("SELECT * FROM user WHERE application_no = ?");
    $stmt->bind_param("s", $applicationNo);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Application Status</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: url('d.png');
                background-size: cover;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .status-box {
                background-color: white;
                padding: 30px 40px;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                max-width: 500px;
                width: 90%;
                text-align: center;
            }
            h2 {
                color: #003366;
                margin-bottom: 20px;
            }
            p {
                font-size: 16px;
                margin: 10px 0;
            }
            button {
                margin-top: 20px;
                padding: 10px 20px;
                font-size: 16px;
                color: white;
                background-color: #007bff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }
            button:hover {
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class='status-box'>";

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<div style='text-align: center;'>";
            echo "<h2>Application Status</h2>";
            echo "<p><strong>Application No:</strong> " . $row['application_no'] . "</p>";
            echo "<p><strong>Full Name:</strong> " . $row['full_name'] . "</p>";
            echo "<p><strong>Date of Birth:</strong> " . $row['dob'] . "</p>";
            echo "<p><strong>Nationality:</strong> " . $row['nationality'] . "</p>";
            echo "<p><strong>Address:</strong> " . $row['address'] . "</p>";
            echo "<p><strong>Passport Type:</strong> " . $row['passport_type'] . "</p>";
            echo "<p><strong>Status:</strong> " . (isset($row['status']) && !empty($row['status']) ? $row['status'] : 'Success') . "</p>";
            echo '<a href="dashboard.php"><button>Go to Dashboard</button></a>';
            echo "</div>";
        } else {
            echo "<div style='text-align: center;'>";
            echo "<h2>No Application Found</h2>";
            echo "<p>No application found for Application Number: <strong>$applicationNo</strong></p>";
            echo "</div>";
        }
    
        $stmt->close();
        $conn->close();
    } else {
        echo "<div style='text-align: center;'>";
        echo "Invalid access.";
        echo "</div>";
    }
    ?>