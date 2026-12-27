
<?php
require 'config.php';
require 'crud.php';

$result = readAll($conn);
$count = count($result['data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Table</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>All Registered Students</h2>

    <p>
        Total Students: <?php echo $count ?>
    </p>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fullname</th>
                <th>phone</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($result['data'] as $student){ ?>

                <tr>
                    <td><?php echo $student['id']; ?></td>
                    <td><?php echo $student['fullname']; ?></td>
                    <td><?php echo $student['phone']; ?></td>
                </tr>

            <?php } ?>

        </tbody>
    </table>

</body>
</html>
