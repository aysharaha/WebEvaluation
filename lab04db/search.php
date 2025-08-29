<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Users</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .search-container {
            width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            text-align: center;
        }
        input[type="text"] {
            width: 70%;
            padding: 10px;
        }
        button {
            padding: 10px 20px;
            background-color: #003366;
            color: white;
            border: none;
            margin-left: 10px;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #aaa;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #003366;
            color: white;
        }
    </style>
</head>
<body>
    <div class="search-container">
        <h2>Search Users</h2>
        <form method="GET">
            <input type="text" name="keyword" placeholder="Enter name or username" required>
            <button type="submit">Search</button>
        </form>
    </div>

    <?php
    if (isset($_GET['keyword'])) {
        $keyword = $conn->real_escape_string($_GET['keyword']);
        $sql = "SELECT * FROM users WHERE name LIKE '%$keyword%' OR username LIKE '%$keyword%'";
        $result = $conn->query($sql);

        echo "<table>
                <tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Gender</th></tr>";

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['gender']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No users found.</td></tr>";
        }

        echo "</table>";
    }
    ?>
</body>
</html>
