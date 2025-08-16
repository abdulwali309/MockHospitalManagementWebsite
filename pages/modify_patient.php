<?php
// Include the database connection
include '../includes/connectdb.php';

// Initialize variables
$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ohip = $_POST['ohip'];
    $weight = $_POST['weight'];
    $unit = $_POST['unit'];

    // Convert weight to kilograms if necessary
    $weightKg = ($unit === 'lb') ? $weight / 2.20462 : $weight;

    // Check if patient exists
    $checkQuery = "SELECT ohip FROM patient WHERE ohip = '$ohip'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        // Update weight
        $updateQuery = "UPDATE patient SET weight = '$weightKg' WHERE ohip = '$ohip'";
        if ($conn->query($updateQuery)) {
            $success = "Patient weight updated successfully.";
        } else {
            $error = "Error updating weight: " . $conn->error;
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
    <title>Modify Patient Weight</title>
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
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #218838;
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
        <h1>Modify Patient Weight</h1>
        <?php if ($error): ?>
            <p class="message error"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
            <p class="message success"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="ohip">Enter OHIP Number:</label>
            <input type="text" id="ohip" name="ohip" required>

            <label for="weight">Enter New Weight:</label>
            <input type="number" id="weight" name="weight" step="0.01" required>

            <label for="unit">Unit:</label>
            <select id="unit" name="unit">
                <option value="kg">Kilograms</option>
                <option value="lb">Pounds</option>
            </select>

            <button type="submit">Update Weight</button>
        </form>
    </div>
</body>
</html>
