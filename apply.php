<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for Passport</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
      background: url('a.png');
      background-size: cover;
      padding: 40px;
    }

    .container {
      max-width: 700px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h2 {
      color: #003366;
      text-align: center;
      margin-bottom: 30px;
    }

    label {
      display: block;
      margin-top: 15px;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      margin-top: 25px;
      background-color: #007bff;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 6px;
      width: 100%;
      font-size: 16px;
    }

    button:hover {
      background-color: #0056b3;
    }

    .success-message {
      background-color: #28a745;
      color: white;
      padding: 20px;
      text-align: center;
      margin-top: 20px;
      border-radius: 5px;
    }

    #cornerButton {
      position: fixed;
      bottom: 20px;
      right: 20px;
      padding: 10px 20px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      display: none;
    }

    #cornerButton:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>

<div class="container">
  <h2><i class="fas fa-passport"></i> Apply for Passport</h2>

  <form action="app.php" method="POST" id="passportForm">
    <label>Full Name</label>
    <input type="text" name="full_name" id="fullName" required>

    <label>Date of Birth</label>
    <input type="date" name="dob" id="dob" required>

    <label>Nationality</label>
    <input type="text" name="nationality" id="nationality" required>

    <label>Address</label>
    <input type="text" name="address" id="address" required>

    <label>Passport Type</label>
    <select name="passport_type" id="passportType" required>
      <option value="">-- Select Type --</option>
      <option>Ordinary</option>
      <option>Diplomatic</option>
      <option>Official</option>
    </select>

    <!-- Hidden input for generated application number -->
    <input type="hidden" name="application_no" id="applicationNo">

    <button type="submit">Submit Application</button>
  </form>


<script>
  // Function to generate a random application number
  function generateApplicationNumber() {
    const prefix = "APP";
    const year = new Date().getFullYear();
    const randomDigits = Math.floor(100000 + Math.random() * 900000); // 6-digit number
    return `${prefix}${year}${randomDigits}`;
  }

  // Handle form submission
  document.getElementById("passportForm").addEventListener("submit", function(event) {
    event.preventDefault();  // Prevent traditional form submission

    // Generate and set application number
    const appNumber = generateApplicationNumber();
    document.getElementById("applicationNo").value = appNumber;

    // Optionally validate required fields again here
    const fullName = document.getElementById("fullName").value;
    const dob = document.getElementById("dob").value;
    const nationality = document.getElementById("nationality").value;
    const address = document.getElementById("address").value;
    const passportType = document.getElementById("passportType").value;

    if (!fullName || !dob || !nationality || !address || !passportType) {
      alert("Please fill out all fields.");
      return;
    }

    // Submit the form
    this.submit();

    // Show success message after submission (can be used if using AJAX instead)
    document.getElementById("passportForm").style.display = "none";
    const successDiv = document.getElementById("successMessage");
    successDiv.innerHTML = `
      <h3>Application Submitted Successfully!</h3>
      <p>Your Application Number is <strong>${appNumber}</strong>.</p>
      <p>Thank you for applying. You can click the button below to go to the dashboard.</p>
    `;
    successDiv.style.display = "block";

    setTimeout(function() {
      document.getElementById("cornerButton").style.display = "block";
    }, 1000);
  });

  function goToDashboard() {
    window.location.href = "dashboard.html";
  }
</script>

</body>
</html>
