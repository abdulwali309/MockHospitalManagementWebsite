<?php
// Include the database connection
include '../includes/connectdb.php';

// Initialize variables
$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ohip = $_POST['ohip'];

    // Check if patient exists
    $checkQuery = "SELECT ohip FROM patient WHERE ohip = '$ohip'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        // Confirm deletion
        $deleteQuery = "DELETE FROM patient WHERE ohip = '$ohip'";
        if ($conn->query($deleteQuery)) {
            $success = "Patient deleted successfully.";
        } else {
            $error = "Error deleting patient: " . $conn->error;
        }
    } else {
        $error = "No patient found with OHIP number $ohip.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../css/styles.css">
    <title>Delete Patient</title>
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

        form input, form button {
            font-size: 1rem;
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        form button {
            background-color: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #a71d2a;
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
        <h1>Delete Patient</h1>
        <?php if ($error): ?>
            <p class="message error"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
            <p class="message success"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="ohip">Enter OHIP Number:</label>
            <input type="text" id="ohip" name="ohip" required>

            <button type="submit">Delete Patient</button>
        </form>
    </div>
</body>
</html>
