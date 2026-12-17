<?php

/*******w******** 
    
    Name: Christopher Tabios
    Date: 09-30-2026
    Description:
        Edit a post with this
 ****************/
include('header.php');
require('connect.php');
require('authenticate.php');

if (isset($_GET['boxer_id'])) {
    $boxer_id = filter_input(INPUT_GET, 'boxer_id', FILTER_SANITIZE_NUMBER_INT);

    // Build the parametrized SQL query using the filtered id.
    $query = "SELECT boxers.*,
                 countries.country_name,
                 countries.country_code,
                 divisions.division_name,
                 images.image_id,
                 images.file_name,
                 TIMESTAMPDIFF(YEAR, boxers.date_of_birth, CURDATE()) AS age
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
    $statement->bindValue(':boxer_id', $boxer_id, PDO::PARAM_INT);

    // Execute the SELECT and fetch the single row returned.
    $statement->execute();
    $row = $statement->fetch();
} else {
    $id = false; // False if we are not UPDATING or SELECTING.
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>Update Boxer</title>
</head>

<body>
    <!-- Remember that alternative syntax is good and html inside php is bad -->
    <?php if ($boxer_id): ?>
        <form method="post" class="boxer-form" action="processBoxer.php" enctype="multipart/form-data">
            <fieldset>
                <legend>Update Boxer:</legend>


                <input type="hidden" name="boxer_id" value="<?= $row['boxer_id'] ?>">

                <?php if ($row['file_name']): ?>
                    <img id=boxer_pic src="./uploads/<?= $row['file_name'] ?>" alt="<?= $row['first_name'] ?> <?= $row['alias'] ?> <?= $row['last_name'] ?>">
                    <p><?= $row['file_name'] ?></p>
                    <input type="hidden" name="file_name" value="<?= $row['file_name'] ?>">
                    <input type="hidden" name="image_id" value="<?= $row['image_id'] ?>">
                    <input type="checkbox" id="delete_pic" name="delete_pic" value="yes">
                    <label for="delete_pic">delete picture?</label>
                <?php else: ?>
                    <label for='image'>Image Filename:</label>
                    <input type='file' name='image' id='image'>
                <?php endif ?>
                <p>
                    <label for="first_name">First Name:</label>
                    <input id="first_name" name="first_name" autofocus="autofocus" value="<?= $row['first_name'] ?>" required>
                </p>
                <p>
                    <label for="last_name">Last Name:</label>
                    <input id="last_name" name="last_name" value="<?= $row['last_name'] ?>" required>
                </p>
                <p>
                    <label for="alias">Alias:</label>
                    <input id="alias" name="alias" value="<?= $row['alias'] ?>">
                </p>
                <p>
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" min="1900-01-01" value="<?= $row['date_of_birth'] ?>" required>
                </p>
                <p>
                    <label for="height_cm">Height (cm)</label>
                    <input id="height_cm" type="number" name="height_cm" min="0" max="272" step="0.01" value="<?= $row['height_cm'] ?>" required>
                    <label for="reach_cm">Reach (cm):</label>
                    <input id="reach_cm" type="number" name="reach_cm" step="0.01" value="<?= $row['reach_cm'] ?>" required>
                </p>
                <fieldset>
                    <legend>Sex:</legend>

                    <input type="radio" id="male" name="sex" value="Male" <?= $row['sex'] == "Male" ? 'checked' : '' ?>>
                    <label for="male">Male</label>

                    <input type="radio" id="female" name="sex" value="Female" <?= $row['sex'] == "Female" ? 'checked' : '' ?>>
                    <label for="female">female</label>

                </fieldset>


                <fieldset>
                    <legend>Division:</legend>

                    <input type="radio" id="lightweight" name="division_id" value="1" <?= $row['division_id'] == "1" ? 'checked' : '' ?>>
                    <label for="lightweight">Lightweight</label>

                    <input type="radio" id="welterweight" name="division_id" value="2" <?= $row['division_id'] == "2" ? 'checked' : '' ?>>
                    <label for="welterweight">Welterweight</label>

                    <input type="radio" id="middleweight" name="division_id" value="3" <?= $row['division_id'] == "3" ? 'checked' : '' ?>>
                    <label for="middleweight">Middleweight</label>

                    <input type="radio" id="cruiserweight" name="division_id" value="4" <?= $row['division_id'] == "4" ? 'checked' : '' ?>>
                    <label for="cruiserweight">Cruiserweight</label>

                    <input type="radio" id="heavyweight" name="division_id" value="5" <?= $row['division_id'] == "5" ? 'checked' : '' ?>>
                    <label for="heavyweight">Heavyweight</label>


                </fieldset>


                <fieldset>
                    <legend>Nationality:</legend>
                    <select name="country_id" id="country_id">
                        <option value="1" <?= $row['country_id'] == "1" ? 'selected' : '' ?>>Philippines</option>
                        <option value="2" <?= $row['country_id'] == "2" ? 'selected' : '' ?>>United States</option>
                        <option value="3" <?= $row['country_id'] == "3" ? 'selected' : '' ?>>Mexico</option>
                        <option value="4" <?= $row['country_id'] == "4" ? 'selected' : '' ?>>United Kingdom</option>
                        <option value="5" <?= $row['country_id'] == "5" ? 'selected' : '' ?>>Japan</option>
                        <option value="6" <?= $row['country_id'] == "6" ? 'selected' : '' ?>>Canada</option>
                        <option value="7" <?= $row['country_id'] == "7" ? 'selected' : '' ?>>Ukraine</option>
                        <option value="8" <?= $row['country_id'] == "8" ? 'selected' : '' ?>>Cuba</option>
                        <option value="9" <?= $row['country_id'] == "9" ? 'selected' : '' ?>>Russia</option>
                        <option value="10" <?= $row['country_id'] == "10" ? 'selected' : '' ?>>Kazakhstan</option>
                        <option value="11" <?= $row['country_id'] == "11" ? 'selected' : '' ?>>Australia</option>
                        <option value="12" <?= $row['country_id'] == "12" ? 'selected' : '' ?>>Ireland</option>
                        <option value="13" <?= $row['country_id'] == "13" ? 'selected' : '' ?>>Puerto Rico</option>
                    </select>
                </fieldset>

                <fieldset>
                    <legend>Stance:</legend>

                    <input type="radio" id="orthodox" name="stance" value="Orthodox" <?= $row['stance'] == "Orthodox" ? 'checked' : '' ?>>
                    <label for="orthodox">Orthodox</label>

                    <input type="radio" id="southpaw" name="stance" value="Southpaw" <?= $row['stance'] == "Southpaw" ? 'checked' : '' ?>>
                    <label for="southpaw">Southpaw</label>

                    <input type="radio" id="switch" name="stance" value="Switch" <?= $row['stance'] == "Switch" ? 'checked' : '' ?>>
                    <label for="switch">Switch</label>
                </fieldset>

                <fieldset>
                    <legend>Current Record:</legend>
                    <p>
                        <label for="wins">Wins:</label>
                        <input id="wins" type="number" name="wins" min="0" value="<?= $row['wins'] ?>">
                    </p>
                    <p>
                        <label for="losses">Losses:</label>
                        <input id="losses" type="number" name="losses" min="0" value="<?= $row['losses'] ?>">
                    </p>
                    <p>
                        <label for="draws">Draws:</label>
                        <input id="draws" type="number" name="draws" min="0" value="<?= $row['draws'] ?>">
                    </p>
                    <p>
                        <label for="knockouts">Knockouts:</label>
                        <input id="knockouts" type="number" name="knockouts" min="0" value="<?= $row['knockouts'] ?>">
                    </p>
                    <p>
                        <label for="no_contests">No Contests:</label>
                        <input id="no_contests" type="number" name="no_contests" min="0" value="<?= $row['no_contests'] ?>">
                    </p>


                </fieldset>


                <fieldset>
                    <legend>Status:</legend>

                    <input type="radio" id="active" name="status" value="Active" <?= $row['status'] == "Active" ? 'checked' : '' ?>>
                    <label for="active">Active</label>

                    <input type="radio" id="inactive" name="status" value="Inactive" <?= $row['status'] == "Inactive" ? 'checked' : '' ?>>
                    <label for="inactive">Inactive</label>

                    <input type="radio" id="retired" name="status" value="Retired" <?= $row['status'] == "Retired" ? 'checked' : '' ?>>
                    <label for="retired">Retired</label>
                </fieldset>
                <p>
                    <input type="submit" name="action" value="Update Boxer">
                    <input type="submit" name="action" value="Delete Boxer" onclick="return confirm ('Delete Boxer?')">
                </p>

            </fieldset>
        </form>
    <?php else: ?>
        <p>No such post exists</p>
    <?php endif ?>
</body>

</html>