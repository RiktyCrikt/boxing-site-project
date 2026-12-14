<?php
require('connect.php');
$query = "SELECT * FROM boxers ORDER By first_name, last_name";
$statement = $db->prepare($query);
$statement->execute();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team</title>
</head>

<body>
    <?php include('header.php') ?>
    <div class="boxer-list">
        <ul>
            <?php while ($row = $statement->fetch()): ?>
                <li class="boxer-item">
                    <a href='boxer-pro.php?boxer_id=<?= $row['boxer_id'] ?>'>
                        <h2><?= $row['first_name'] ?> <?= $row['last_name'] ?> <small>(<?= $row['status'] ?>)</small></h2>
                    </a>
                </li>
            <?php endwhile ?>
        </ul>
    </div>
</body>

</html>