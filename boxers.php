<?php
require('connect.php');
include('header.php');
$query = "SELECT * FROM boxers ORDER By first_name, last_name";
$statement = $db->prepare($query);
$statement->execute();

$filter = filter_input(INPUT_GET, 'filter', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'all';


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team</title>
</head>

<body>
    <form action="boxers.php">
        <label for="filter"> categories:</label>
        <select name="filter" id="filter">
            <option value="all" <?= $filter == 'all' ? 'selected' : '' ?>>all</option>
            <option value="lightweight" <?= $filter == 'lightweight' ? 'selected' : '' ?>>lightweight</option>
            <option value="welterweight" <?= $filter == 'welterweight' ? 'selected' : '' ?>>welterweight</option>
            <option value="middleweight" <?= $filter == 'middleweight' ? 'selected' : '' ?>>middleweight</option>
            <option value="cruiserweight" <?= $filter == 'cruiserweight' ? 'selected' : '' ?>>cruiserweight</option>
            <option value="heavyweight" <?= $filter == 'heavyweight' ? 'selected' : '' ?>>heavyweight</option>
        </select>
        <input type="submit" Value="filter" />
    </form>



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