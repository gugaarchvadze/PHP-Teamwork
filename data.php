<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Form Response - Mico Hospital</title>
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .response-box {
      background: #fff;
      border-radius: 10px;
      padding: 40px;
      max-width: 600px;
      width: 90%;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 {
      color: #22b99a;
      margin-bottom: 20px;
    }
    .info-table {
      text-align: left;
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    .info-table td {
      padding: 10px 15px;
      border-bottom: 1px solid #eee;
    }
    .info-table td:first-child {
      font-weight: bold;
      color: #555;
      width: 40%;
    }
    .back-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 30px;
      background-color: #22b99a;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }
    .back-btn:hover {
      background-color: #1a9a80;
      color: #fff;
    }
    .checkmark {
      font-size: 60px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<?php
$form_type = isset($_POST['form_type']) ? $_POST['form_type'] : '';

if ($form_type === 'appointment' && isset($_POST['patient_name'])) {
    // Book Appointment form submitted
    $patient_name = htmlspecialchars($_POST['patient_name']);
    $doctor_name  = htmlspecialchars($_POST['doctor_name']);
    $department   = htmlspecialchars($_POST['department']);
    $phone        = htmlspecialchars($_POST['phone']);
    $symptoms     = htmlspecialchars($_POST['symptoms']);
    $date         = htmlspecialchars($_POST['date']);
    ?>
    <div class="response-box">
      <div class="checkmark">✅</div>
      <h2>Appointment Confirmed!</h2>
      <p>Your appointment has been successfully received. Here is your information:</p>
      <table class="info-table">
        <tr><td>Patient Name</td><td><?php echo $patient_name; ?></td></tr>
        <tr><td>Doctor's Name</td><td><?php echo $doctor_name; ?></td></tr>
        <tr><td>Department</td><td><?php echo $department; ?></td></tr>
        <tr><td>Phone Number</td><td><?php echo $phone; ?></td></tr>
        <tr><td>Symptoms</td><td><?php echo $symptoms ?: 'N/A'; ?></td></tr>
        <tr><td>Date</td><td><?php echo $date ?: 'N/A'; ?></td></tr>
      </table>
      <a href="index.php" class="back-btn">Go Back Home</a>
    </div>
    <?php

} elseif ($form_type === 'contact' && isset($_POST['full_name'])) {
    // Get in Touch form submitted
    ?>
    <div class="response-box">
      <div class="checkmark">✅</div>
      <h2>Your form is submitted.</h2>
      <p>Thank you for contacting us. We will get back to you soon!</p>
      <a href="index.php" class="back-btn">Go Back Home</a>
    </div>
    <?php

} else {
    // No form submitted — redirect to home
    header("Location: index.php");
    exit;
}
?>

</body>
</html>