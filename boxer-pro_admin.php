<?php

/**
 * Name: Christopher Tabios
 * Date: 12-14-2026
 * Description:
 *  This will be the page where we can see individual boxer's 
 *  profiles.
 */

require('connect.php');
require('authenticate.php');
include('header.php');

// $query = "SELECT * FROM boxers WHERE boxer_id = :boxer_id LIMIT 1";
$query = "SELECT boxers.*, countries.country_name,
                 countries.country_code, divisions.division_name,images.file_name,TIMESTAMPDIFF(YEAR, boxers.date_of_birth, CURDATE()) AS age
          FROM boxers
          INNER JOIN countries
            ON boxers.country_id = countries.country_id
          INNER JOIN divisions
            ON boxers.division_id = divisions.division_id
        LEFT JOIN images
            ON boxers.boxer_id = images.boxer_id
          WHERE boxers.boxer_id = :boxer_id
          LIMIT 1";

$statement = $db->prepare($query);

$boxer_id = filter_input(INPUT_GET, 'boxer_id', FILTER_SANITIZE_NUMBER_INT);

$statement->bindValue('boxer_id', $boxer_id, PDO::PARAM_INT);  // check datatypes match
$statement->execute();

$row = $statement->fetch();

if (!$row) {
    exit('Boxer not found');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $row['first_name'] ?> <?= $row['last_name'] ?></title>
</head>

<body>
    <?php if ($row['alias'] != ''): ?>
        <h1> <?= $row['first_name'] ?> "<?= $row['alias'] ?>" <?= $row['last_name'] ?> <sub><a href="update-boxer.php?boxer_id=<?= $row['boxer_id'] ?>">(edit)</a>
            </sub></h1>
    <?php else: ?>
        <h1> <?= $row['first_name'] ?> <?= $row['last_name'] ?><small><a href="update-boxer.php?boxer_id=<?= $row['boxer_id'] ?>">(edit)</a>
            </small></h1>
    <?php endif ?>

    <?php if ($row['file_name']): ?>
        <img id=boxer_pic src="./uploads/<?= $row['file_name'] ?>" alt="<?= $row['first_name'] ?> <?= $row['alias'] ?> <?= $row['last_name'] ?>">
    <?php endif ?>
    <p>Status: <?= $row['status'] ?></p>
    <p>Record: <?= $row['wins'] ?>-<?= $row['losses'] ?>-<?= $row['draws'] ?> (<?= $row['knockouts'] ?> KO, <?= $row['no_contests'] ?> NC)</p>
    <p>Nationality: <?= $row['country_name'] ?> (<?= $row['country_code'] ?>)</p>
    <p>Sex: <?= $row['sex'] ?></p>
    <p>Date of Birth: <?= $row['date_of_birth'] ?> (<?= $row['age'] ?>)</p>
    <p>Division: <?= $row['division_name'] ?> </p>
    <p>Stance: <?= $row['stance'] ?></p>
    <p>Height: <?= $row['height_cm'] ?></p>
    <p>Reach: <?= $row['reach_cm'] ?></p>

    <form action="processBoxer.php" method="post">
        <button type="submit" name="action" value="Delete Boxer">delete</button>
    </form>


</body>

</html>