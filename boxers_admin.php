<?php

include('header.php');
require('connect.php');
require('authenticate.php');



$filter = filter_input(INPUT_GET, 'sort', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'first_last';

switch ($filter) {
    case 'first_last':
        $query = "SELECT * FROM boxers ORDER BY first_name, last_name ASC";
        break;
    case 'created_at':
        $query = "SELECT * FROM boxers ORDER BY created_at DESC";
        break;
    case 'updated_at':
        $query = "SELECT * FROM boxers  ORDER BY updated_at DESC";
        break;
    default:
        $query = "SELECT * FROM boxers ORDER By first_name, last_name";
}

$statement = $db->prepare($query);
$statement->execute();



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css" />
    <title>Update Boxers</title>
</head>

<body>
    <main class="team-page">



        <form action="boxers_admin.php" class="boxer-filter">
            <label for="sort"> sort by:</label>
            <select name="sort" id="sort">
                <option value="first_last" <?= $filter == 'first_last' ? 'selected' : '' ?>>Name</option>
                <option value="created_at" <?= $filter == 'created_at' ? 'selected' : '' ?>>Create Date</option>
                <option value="updated_at" <?= $filter == 'updated_at' ? 'selected' : '' ?>>Update Date</option>
            </select>
            <input type="submit" Value="sort" />
        </form>
        <h2 class="team-title">Choose a boxer to edit:</h2>


        <div class="boxer-list">
            <ul>
                <?php while ($row = $statement->fetch()): ?>
                    <li class="boxer-item">
                        <a href='boxer-pro_admin.php?boxer_id=<?= $row['boxer_id'] ?>'>
                            <h2><?= $row['first_name'] ?> <?= $row['last_name'] ?> <small>(<?= $row['status'] ?>)</small></h2>
                        </a>
                    </li>
                <?php endwhile ?>
            </ul>
        </div>
</body>
</main>

</body>

</html>