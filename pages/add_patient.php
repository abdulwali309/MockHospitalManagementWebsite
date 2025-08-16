<?php
// Include the database connection
include '../includes/connectdb.php';

// Initialize variables
$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ohip = $_POST['ohip'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $birthdate = $_POST['birthdate'];
    $doctor = $_POST['doctor'];

    // Check if OHIP is unique
    $checkQuery = "SELECT ohip FROM patient WHERE ohip = '$ohip'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        $error = "OHIP number already exists!";
    } else {
        // Insert the new patient
        $insertQuery = "
            INSERT INTO patient (ohip, firstname, lastname, weight, height, birthdate, treatsdocid)
            VALUES ('$ohip', '$firstname', '$lastname', '$weight', '$height', '$birthdate', '$doctor')
        ";
        if ($conn->query($insertQuery)) {
            $success = "New patient added successfully.";
        } else {
            $error = "Error inserting patient: " . $conn->error;
        }
    }
}

// Fetch doctors for dropdown
$doctorQuery = "SELECT docid, firstname, lastname FROM doctor";
$doctorResult = $conn->query($doctorQuery);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../css/styles.css">
    <title>Add Patient</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        form {
            margin-top: 20px;
        }

        form label {
            font-size: 1.2rem;
            display: block;
            margin-bottom: 5px;
        }

        form input, form select, form button {
            font-size: 1rem;
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        form button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #0056b3;
        }

        .message {
            font-size: 1rem;
            text-align: center;
            margin-top: 10px;
        }

        .message.error {
            color: red;
        }

        .message.success {
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Patient</h1>
        <?php if ($error): ?>
            <p class="message error"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
            <p class="message success"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="ohip">OHIP Number:</label>
            <input type="text" id="ohip" name="ohip" required>

            <label for="firstname">First Name:</label>
            <input type="text" id="firstname" name="firstname" required>

            <label for="lastname">Last Name:</label>
            <input type="text" id="lastname" name="lastname" required>

            <label for="weight">Weight (kg):</label>
            <input type="number" id="weight" name="weight" step="0.01" required>

            <label for="height">Height (meters):</label>
            <input type="number" id="height" name="height" step="0.01" required>

            <label for="birthdate">Birthdate:</label>
            <input type="date" id="birthdate" name="birthdate" required>

            <label for="doctor">Assign Doctor:</label>
            <select id="doctor" name="doctor" required>
                <?php while ($row = $doctorResult->fetch_assoc()): ?>
                    <option value="<?php echo $row['docid']; ?>">
                        <?php echo $row['firstname'] . ' ' . $row['lastname']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit">Add Patient</button>
        </form>
    </div>
</body>
</html>
