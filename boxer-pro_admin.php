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
    <link rel="stylesheet" href="main.css" />
    <title><?= $row['first_name'] ?> <?= $row['last_name'] ?></title>
</head>

<body>



    <main class="boxer-profile">
        <?php if ($row['alias'] != ''): ?>
            <h1> <?= $row['first_name'] ?> "<?= $row['alias'] ?>" <?= $row['last_name'] ?> <sub class="edit-link"><a href="update-boxer.php?boxer_id=<?= $row['boxer_id'] ?>">edit</a>
                </sub></h1>
        <?php else: ?>
            <h1> <?= $row['first_name'] ?> <?= $row['last_name'] ?><sub class="edit-link"><a href="update-boxer.php?boxer_id=<?= $row['boxer_id'] ?>">edit</a>
                </sub></h1>
        <?php endif ?>

        <div class="boxer-details">
            <?php if ($row['file_name']): ?>
                <img id=boxer_pic src="./uploads/<?= $row['file_name'] ?>" alt="<?= $row['first_name'] ?> <?= $row['alias'] ?> <?= $row['last_name'] ?>">
            <?php endif ?>
            <div class="boxer-stats">
                <p><strong>Status:</strong> <?= $row['status'] ?></p>

                <p><strong>Record:</strong> <?= $row['wins'] ?>-<?= $row['losses'] ?>-<?= $row['draws'] ?>
                    (<?= $row['knockouts'] ?> KO, <?= $row['no_contests'] ?> NC)</p>

                <p><strong>Nationality:</strong> <?= $row['country_name'] ?> (<?= $row['country_code'] ?>)</p>

                <p><strong>Sex:</strong> <?= $row['sex'] ?></p>

                <p><strong>Date of Birth:</strong> <?= $row['date_of_birth'] ?> (<?= $row['age'] ?>)</p>

                <p><strong>Division:</strong> <?= $row['division_name'] ?></p>

                <p><strong>Stance:</strong> <?= $row['stance'] ?></p>

                <p><strong>Height:</strong> <?= $row['height_cm'] ?> cm</p>

                <p><strong>Reach:</strong> <?= $row['reach_cm'] ?> cm</p>
            </div>

        </div>
    </main>


</body>

</html>