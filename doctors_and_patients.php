<?php
// Include the database connection
include '../includes/connectdb.php';

// Query to fetch doctors and their patients
$query = "
    SELECT d.firstname AS doctor_firstname, d.lastname AS doctor_lastname,
           p.firstname AS patient_firstname, p.lastname AS patient_lastname
    FROM doctor d
    LEFT JOIN patient p ON d.docid = p.treatsdocid
    ORDER BY d.lastname, p.lastname
";

$result = $conn->query($query);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../css/styles.css">
    <title>Doctors and Their Patients</title>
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

        p {
            font-size: 1.2rem;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Doctors and Their Patients</h1>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Doctor</th>
                    <th>Patient</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['doctor_firstname'] . ' ' . $row['doctor_lastname']; ?></td>
                        <td><?php echo $row['patient_firstname'] ? $row['patient_firstname'] . ' ' . $row['patient_lastname'] : 'None'; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No doctors or patients found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
