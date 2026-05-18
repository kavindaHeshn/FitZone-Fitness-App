<?php
include '../configuration/config.php';

// SQL query to get all data from the feedback table
$sql = "SELECT * FROM feedback";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Records</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f9f9f9;
            color: #333;
        }

        header {
            background-color: rgb(26, 97, 173);
            color: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Navigation Bar */
        nav {
            background-color: rgb(26, 97, 173); /* Motivational blue color */
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            font-size: 18px;
            text-decoration: none;
            margin: 0 20px;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #0056b3; /* Darker blue for hover */
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            font-size: 28px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: rgb(26, 97, 173);
            color: white;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #eaf3ff;
            transition: 0.3s ease-in-out;
        }

        .no-records {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            color: #888;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            td {
                position: relative;
                padding-left: 50%;
                text-align: left;
                border: none;
                border-bottom: 1px solid #ddd;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 20px;
                top: 15px;
                font-weight: bold;
                color: #555;
            }
        }
    </style>
</head>
<body>

<!-- Navigation Bar with Home button -->
<nav>
    <a href="home.php">Home</a> <!-- Adjust the link to your homepage -->
</nav>

<header>
    <h2>Customer Feedback Records</h2>
</header>

<div class="container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td data-label='ID'>{$row['id']}</td>
                        <td data-label='Name'>{$row['name']}</td>
                        <td data-label='Email'>{$row['email']}</td>
                        <td data-label='Message'>{$row['message']}</td>
                        <td data-label='Submitted At'>{$row['submitted_at']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='no-records'>No feedback records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php
$conn->close();
?>
