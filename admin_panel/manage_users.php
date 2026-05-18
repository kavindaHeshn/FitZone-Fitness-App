<?php
include '../configuration/config.php';

$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            padding-top: 130px;
        }

        .navbar-custom {
            background-color: rgb(41, 103, 169);
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            color: white;
        }

        .navbar-custom .navbar-brand {
            font-size: 38px;
            font-weight: 600;
        }

        .navbar-custom .nav-btns {
            display: flex;
            gap: 10px;
        }

        .navbar-custom .nav-btns a {
            padding: 6px 12px;
            border: 1px solid white;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .navbar-custom .nav-btns a:hover {
            background-color: white;
            color: rgb(41, 103, 169);
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #23455c;
            margin-bottom: 30px;
        }

        .search-box {
            margin-bottom: 20px;
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background-color: #23455c;
            color: white;
        }

        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .btn-edit {
            background-color: rgb(41, 103, 169);
            color: white;
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }

        .btn-edit:hover {
            background-color: rgb(31, 83, 139);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar-custom">
    <div class="navbar-brand">Manage Users</div>
    <div class="nav-btns">
        <a href="../admin_panel/admin_dashboard.php">Back to Dashboard</a>
        <a href="../authentication/logout.php">Logout</a>
    </div>
</div>

<!-- Page Content -->
<div class="container">
    <h2>User List</h2>

    <input type="text" id="userSearch" class="search-box" placeholder="🔍 Search by name, email, or role..." onkeyup="searchUsers()">

    <table id="userTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['first_name']) ?></td>
                    <td><?= htmlspecialchars($user['last_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= ucfirst(htmlspecialchars($user['role'])) ?></td>
                    <td>
                        <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn-edit">Edit</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Live Search Script -->
<script>
    function searchUsers() {
        const input = document.getElementById("userSearch");
        const filter = input.value.toLowerCase();
        const table = document.getElementById("userTable");
        const tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let found = false;
            let tds = tr[i].getElementsByTagName("td");

            for (let j = 0; j < tds.length - 1; j++) {
                let cell = tds[j];
                if (cell && cell.textContent.toLowerCase().includes(filter)) {
                    found = true;
                    break;
                }
            }

            tr[i].style.display = found ? "" : "none";
        }
    }
</script>

</body>
</html>
