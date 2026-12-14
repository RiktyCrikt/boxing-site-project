<?php
require('connect.php');

$query = "SELECT * FROM boxers";
$statement = $db->prepare($query); // Returns a PDOStatement object.
$statement->execute(); // The query is now executed.
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - New Winnipeg Boxing Club</title>
</head>

<body>
    <h1>Found <?= $statement->rowCount() ?> Rows</h1>
    <ul>
        <?php while ($row = $statement->fetch()): ?>
            <li><?= $row['first_name'] ?> "<?= $row['alias'] ?>" <?= $row['last_name'] ?></li>
        <?php endwhile ?>
    </ul>
</body>

</html>