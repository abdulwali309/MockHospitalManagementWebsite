<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="css/styles.css">
    <title>Main Menu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #333;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin: 10px 0;
        }

        a {
            text-decoration: none;
            font-size: 1.5rem;
            color: #fff;
            background-color: #007BFF;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        a:hover {
            background-color: #0056b3;
        }

        .container {
            text-align: center;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Main Menu</h1>
        <ul>
            <li><a href="pages/list_patients.php">List Patients</a></li>
            <li><a href="pages/add_patient.php">Add Patient</a></li>
            <li><a href="pages/delete_patient.php">Delete Patient</a></li>
            <li><a href="pages/modify_patient.php">Modify Patient</a></li>
            <li><a href="pages/doctors_no_patients.php">Doctors Without Patients</a></li>
            <li><a href="pages/doctors_and_patients.php">Doctors and Their Patients</a></li>
            <li><a href="pages/nurse_details.php">Nurse Details</a></li>
        </ul>
    </div>
</body>
</html>
