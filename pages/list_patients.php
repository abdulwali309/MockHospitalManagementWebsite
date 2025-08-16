<?php
include '../includes/connectdb.php';
if (!$conn) {
    die("Database connection is not available.");
}

// Define allowed values for sorting
$allowedOrderFields = ['p.firstname', 'p.lastname']; // Add table aliases for clarity
$allowedSortOptions = ['ASC', 'DESC'];

// Get parameters or use defaults
$orderBy = isset($_GET['orderBy']) && in_array($_GET['orderBy'], $allowedOrderFields)
    ? $_GET['orderBy']
    : 'p.lastname'; // Default: order by patient last name

$sort = isset($_GET['sort']) && in_array($_GET['sort'], $allowedSortOptions)
    ? $_GET['sort']
    : 'ASC'; // Default: ascending order

// Build the query
$query = "
    SELECT p.firstname AS patient_firstname, p.lastname AS patient_lastname,
           p.weight, p.height, d.firstname AS doctor_firstname, d.lastname AS doctor_lastname
    FROM patient p
    JOIN doctor d ON p.treatsdocid = d.docid
    ORDER BY $orderBy $sort
";

// Execute query
$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../css/styles.css">
    <title>List Patients</title>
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
            margin-bottom: 20px;
        }

        form label {
            font-size: 1.2rem;
            margin-right: 10px;
        }

        form select, form button {
            font-size: 1rem;
            padding: 8px 12px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>List of Patients</h1>
        
        <!-- Sorting Form -->
        <form method="GET" action="list_patients.php">
            <label for="orderBy">Order By:</label>
            <select name="orderBy" id="orderBy">
                <option value="p.firstname" <?php echo $orderBy === 'p.firstname' ? 'selected' : ''; ?>>Patient First Name</option>
                <option value="p.lastname" <?php echo $orderBy === 'p.lastname' ? 'selected' : ''; ?>>Patient Last Name</option>
            </select>

            <label for="sort">Sort:</label>
            <select name="sort" id="sort">
                <option value="ASC" <?php echo $sort === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                <option value="DESC" <?php echo $sort === 'DESC' ? 'selected' : ''; ?>>Descending</option>
            </select>

            <button type="submit">Sort</button>
        </form>

        <!-- Results Table -->
        <table>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Doctor</th>
                <th>Height (cm / ft)</th>
                <th>Weight (kg / lb)</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                    $heightFeet = floor($row['height'] / 0.3048);
                    $heightInches = round(($row['height'] / 0.0254) % 12);
                    $weightPounds = round($row['weight'] * 2.20462);
                    ?>
                    <tr>
                        <td><?php echo $row['patient_firstname']; ?></td>
                        <td><?php echo $row['patient_lastname']; ?></td>
                        <td><?php echo $row['doctor_firstname'] . ' ' . $row['doctor_lastname']; ?></td>
                        <td><?php echo $row['height']; ?> m / <?php echo $heightFeet . ' ft ' . $heightInches . ' in'; ?></td>
                        <td><?php echo $row['weight']; ?> kg / <?php echo $weightPounds; ?> lb</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No patients found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>
