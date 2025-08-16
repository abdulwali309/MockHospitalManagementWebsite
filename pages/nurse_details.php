<?php
// Include the database connection
include '../includes/connectdb.php';

// Initialize variables
$error = "";
$totalHours = 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nurseid = $_POST['nurseid'];

    // Query to fetch nurse details
    $nurseQuery = "
        SELECT n.firstname AS nurse_firstname, n.lastname AS nurse_lastname, n.reporttonurseid
        FROM nurse n
        WHERE n.nurseid = '$nurseid'
    ";
    $nurseResult = $conn->query($nurseQuery);
    $nurse = $nurseResult->fetch_assoc();

    if ($nurse) {
        // Query to fetch hours worked by the nurse
        $hoursQuery = "
            SELECT d.firstname AS doctor_firstname, d.lastname AS doctor_lastname, w.hours
            FROM workingfor w
            JOIN doctor d ON w.docid = d.docid
            WHERE w.nurseid = '$nurseid'
        ";
        $hoursResult = $conn->query($hoursQuery);

        // Calculate total hours worked
        while ($row = $hoursResult->fetch_assoc()) {
            $totalHours += $row['hours'];
        }

        // Query to fetch supervisor's name
        $supervisorQuery = "
            SELECT firstname, lastname
            FROM nurse
            WHERE nurseid = '{$nurse['reporttonurseid']}'
        ";
        $supervisorResult = $conn->query($supervisorQuery);
        $supervisor = $supervisorResult->fetch_assoc();
    } else {
        $error = "No nurse found with the given ID.";
    }
}

// Fetch all nurses for dropdown
$nurseListQuery = "SELECT nurseid, firstname, lastname FROM nurse";
$nurseListResult = $conn->query($nurseListQuery);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../css/styles.css">
    <title>Nurse Details</title>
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
            max-width: 800px;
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

        form select, form button {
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #007BFF;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table tr:hover {
            background-color: #ddd;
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
        <h1>Nurse Details</h1>
        <?php if ($error): ?>
            <p class="message error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="nurseid">Select Nurse:</label>
            <select id="nurseid" name="nurseid" required>
                <?php while ($row = $nurseListResult->fetch_assoc()): ?>
                    <option value="<?php echo $row['nurseid']; ?>">
                        <?php echo $row['firstname'] . ' ' . $row['lastname']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">View Details</button>
        </form>

        <?php if (!empty($nurse)): ?>
            <h2>Nurse Information</h2>
            <p><strong>Name:</strong> <?php echo $nurse['nurse_firstname'] . ' ' . $nurse['nurse_lastname']; ?></p>
            <p><strong>Total Hours Worked:</strong> <?php echo $totalHours; ?></p>
            <p><strong>Supervisor:</strong> <?php echo $supervisor ? $supervisor['firstname'] . ' ' . $supervisor['lastname'] : 'None'; ?></p>

            <h2>Hours Worked for Doctors</h2>
            <table>
                <tr>
                    <th>Doctor</th>
                    <th>Hours</th>
                </tr>
                <?php
                $hoursResult->data_seek(0); // Reset result pointer
                while ($row = $hoursResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['doctor_firstname'] . ' ' . $row['doctor_lastname']; ?></td>
                        <td><?php echo $row['hours']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
