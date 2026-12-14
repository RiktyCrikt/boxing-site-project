<?php

/**
 * Name: Christopher Tabios
 * Date: 12-14-2026
 * Description:
 *  This will be the page where we can see individual boxer's 
 *  profiles.
 */

require('connect.php');

$query = "SELECT * FROM boxers WHERE boxer_id = :boxer_id LIMIT 1";
$statement = $db->prepare($query);

$boxer_id = filter_input(INPUT_GET, 'boxer_id', FILTER_SANITIZE_NUMBER_INT);

$statement->bindValue('boxer_id', $boxer_id, PDO::PARAM_INT);  // check datatypes match
$statement->execute();

$row = $statement->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include('header.php') ?>
    <?php if ($row['alias'] != ''): ?>
        <h1> <?= $row['first_name'] ?> "<?= $row['alias'] ?>" <?= $row['last_name'] ?></h1>
    <?php else: ?>
        <h1> <?= $row['first_name'] ?> <?= $row['last_name'] ?></h1>
    <?php endif ?>

</body>

</html>