<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location:index.html");
    exit();
}

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>

    <style>
        body{
            font-family:Arial,sans-serif;
            background:#f4f4f4;
            margin:0;
        }

        .header{
            background:#007bff;
            color:white;
            padding:15px;
            text-align:center;
        }

        .container{
            width:80%;
            margin:20px auto;
        }

        .card{
            background:white;
            padding:20px;
            margin-bottom:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .logout{
            display:inline-block;
            padding:10px 20px;
            background:red;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table,th,td{
            border:1px solid #ddd;
        }

        th,td{
            padding:10px;
            text-align:left;
        }
    </style>

</head>
<body>

<div class="header">
    <h1>Student Dashboard</h1>
</div>

<div class="container">

    <div class="card">
        <h2>Welcome Student</h2>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
    </div>

    <div class="card">
        <h2>Student Information</h2>
        <p><strong>Name:</strong> Sushma</p>
        <p><strong>Student ID:</strong> ST2026001</p>
        <p><strong>Course:</strong> Civil Engineering</p>
        <p><strong>Semester:</strong> 6th Semester</p>
    </div>

    <div class="card">
        <h2>Attendance</h2>
        <p>Attendance Percentage: <strong>92%</strong></p>
    </div>

    <div class="card">
        <h2>Academic Results</h2>

        <table>
            <tr>
                <th>Subject</th>
                <th>Marks</th>
            </tr>

            <tr>
                <td>Mathematics</td>
                <td>85</td>
            </tr>

            <tr>
                <td>Python Programming</td>
                <td>90</td>
            </tr>

            <tr>
                <td>Database Systems</td>
                <td>88</td>
            </tr>

        </table>
    </div>

    <div class="card">
        <h2>Announcements</h2>

        <ul>
            <li>Mid-Semester Exams start from 15th June.</li>
            <li>Project Submission Deadline: 20th June.</li>
            <li>Internship Reports must be submitted before month end.</li>
        </ul>

    </div>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>