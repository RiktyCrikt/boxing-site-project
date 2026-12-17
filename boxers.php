<?php
require('connect.php');
include('header.php');



// $div_id = filter_input(INPUT_GET, 'filter', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'all';

// switch ($div_id) {
//     case '1':
//     case '2':
//     case '3':
//     case '4':
//     case '5':
//         $query = "SELECT * FROM boxers WHERE division_id = :division_id ORDER BY first_name, last_name ASC";
//         $statement = $db->prepare($query);
//         $statement->bindValue(':division_id', $div_id, PDO::PARAM_INT);

//         break;
//     default:
//         $query = "SELECT * FROM boxers ORDER By first_name, last_name";
//         $statement = $db->prepare($query);
// }
if (isset($_POST['search-term']) && $_POST['search-term'] != '') {
    $search_term = filter_input(INPUT_POST, 'search-term', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $query = "SELECT * from boxers WHERE first_name LIKE '%{$search_term}%' OR last_name  LIKE '%{$search_term}%' OR CONCAT_WS(' ', first_name, last_name)  LIKE '%{$search_term}%'";
} else {
    $filter = filter_input(INPUT_GET, 'filter', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'All';

    switch ($filter) {
        case 'Lightweight':
            $query = "SELECT * FROM boxers WHERE division_id = 1 ORDER BY first_name, last_name ASC";
            break;
        case 'Welterweight':
            $query = "SELECT * FROM boxers WHERE division_id = 2 ORDER BY first_name, last_name ASC";
            break;
        case 'Middleweight':
            $query = "SELECT * FROM boxers WHERE division_id = 3 ORDER BY first_name, last_name ASC";
            break;
        case 'Cruiserweight':
            $query = "SELECT * FROM boxers WHERE division_id = 4 ORDER BY first_name, last_name ASC";
            break;
        case 'Heavyweight':
            $query = "SELECT * FROM boxers WHERE division_id = 5 ORDER BY first_name, last_name ASC";
            break;
        case 'Active':
            $query = "SELECT * FROM boxers WHERE status = 'active' ORDER BY first_name, last_name ASC";
            break;
        default:
            $query = "SELECT * FROM boxers ORDER By first_name, last_name";
    }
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
    <title>Our Team</title>
</head>

<body>
    <main class="team-page">
        <?php if (!isset($_POST['search-term']) || $_POST['search-term'] == ""): ?>
            <form action="boxers.php" class="boxer-filter">
                <label for="filter"> categories:</label>
                <select name="filter" id="filter">
                    <option value="All" <?= $filter == 'All' ? 'selected' : '' ?>>all</option>
                    <option value="Active" <?= $filter == 'Active' ? 'selected' : '' ?>>active</option>
                    <option value="" disabled> ---- divisions ----</option>
                    <option value="Lightweight" <?= $filter == 'Lightweight' ? 'selected' : '' ?>>lightweight</option>
                    <option value="Welterweight" <?= $filter == 'Welterweight' ? 'selected' : '' ?>>welterweight</option>
                    <option value="Middleweight" <?= $filter == 'Middleweight' ? 'selected' : '' ?>>middleweight</option>
                    <option value="Cruiserweight" <?= $filter == 'Cruiserweight' ? 'selected' : '' ?>>cruiserweight</option>
                    <option value="Heavyweight" <?= $filter == 'Heavyweight' ? 'selected' : '' ?>>heavyweight</option>
                </select>
                <input type="submit" Value="filter" />
            </form>
            <h2 class="team-title"> <?= $filter ?> Boxers</h2>
        <?php endif ?>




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
    </main>



</body>

</html>