<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <div class="container my-5">
        <h2>List of Clients</h2>
        <a href="/create.php" class="btn btn-primary" role="button">New Clients</a>
        <br>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Create At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $db_server = "localhost";
                    $db_user = "root";
                    $db_password = "";
                    $db_name = "crud";

                    $conn = mysqli_connect("localhost", "root", "", "crud");
                } catch (mysqli_sql_exception) {
                    echo "Couldn't Connected";
                }
                $sql = "SELECT * FROM clients";
                $result = $conn->query($sql);
                if (!$result) {
                    echo "Invalid query" . $conn->error;
                }
                //read data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "
                        <tr>
                            <td>$row[id]</td>
                            <td>$row[name]</td>
                            <td>$row[email]</td>
                            <td>$row[phone]</td>
                            <td>$row[address]</td>
                            <td>$row[create_at]</td>
                            <td>
                                <a href='delete.php?id=$row[id]' class='btn btn-primary btn-sm me-2'>Delete</a>
                                <a href='update.php?id=$row[id]' class='btn btn-danger btn-sm'>Update</a>
                            </td>
                        </tr>
                        ";
                }
                ?>

            </tbody>
        </table>
    </div>
</body>

</html>