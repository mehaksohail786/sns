<?php include "header.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
           
            overflow-x: auto; /* Enable horizontal scrolling on small screens */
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
            font-size: 18px;
            
            
        }

        td {
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        h1 {
            text-align: center;
            color: #3E63D2;
            font-weight: bold;
            margin-top: 20px;
            font-size: 24px;
        }

        /* Responsive Styles */
        @media screen and (max-width: 768px) {
            /* Reduce padding and font size for smaller screens */
            th, td {
                padding: 8px;
                font-size: 14px;
            }
        }

        @media screen and (max-width: 576px) {
            /* Further reduce padding and font size for extra small screens */
            th, td {
                padding: 6px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <h1>Appointment List</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Hair Cuts</th>
                <th>Shave</th>
                <th>Facial</th>
                <th>Package</th>
                <th>Staff</th>
                <th>Date</th>
                <th>Time</th>
                <th>Appointment No</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>
            <?php
            include "db_connection.php";
            $query = "SELECT * FROM appointment";
            $sql = mysqli_query($conn, $query);

            if (mysqli_num_rows($sql) > 0) {
                while ($data = mysqli_fetch_assoc($sql)) {
                    ?>
                    <tr>
                        <td><?php echo $data['id']; ?></td>
                        <td><?php echo $data['name']; ?></td>
                        <td><?php echo $data['haircuts']; ?></td>
                        <td><?php echo $data['shave']; ?></td>
                        <td><?php echo $data['facial']; ?></td>
                        <td><?php echo $data['package']; ?></td>
                        <td><?php echo $data['staff']; ?></td>
                        <td><?php echo $data['date']; ?></td>
                        <td><?php echo $data['time']; ?></td>
                        <td><?php echo $data['aptnumber']; ?></td>
                        <td><a href="Edit.php?id=<?php echo $data['id']?>"><i class="fa-solid fa-pen"></i></a> | <a href="delete.php?id=<?php echo $data['id']?>"><i class="fa-solid fa-trash"></i></a></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='10'>No appointments found</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>

</html>

<?php include "footer.php"; ?>
