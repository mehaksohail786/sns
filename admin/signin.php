<?php include "header.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #dddddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px;
            }
        }

        @media (max-width: 576px) {
            table {
                font-size: 12px;
            }
            th, td {
                padding: 6px;
            }
        }

        h1 {
            text-align: center;
            color: #3E63D2;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>User List</h1>

    <table id="myTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Phone Number</th>
                <th>Address</th>
                <th>Email</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "db_connection.php";
            $query = "SELECT * FROM signup";
            $sql = mysqli_query($conn, $query);

            if (mysqli_num_rows($sql) > 0) {
                while ($data = mysqli_fetch_assoc($sql)) {
                    ?>
                    <tr>
                        <td><?php echo $data['Id']; ?></td>
                        <td><?php echo $data['user_name']; ?></td>
                        <td><?php echo $data['phone_number']; ?></td>
                        <td><?php echo $data['address']; ?></td>
                        <td><?php echo $data['email']; ?></td>
                        <td><?php echo $data['password']; ?></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='6'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>

<?php include "footer.php"; ?>
</body>

</html>
