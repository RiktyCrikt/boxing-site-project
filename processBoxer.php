<?php

/*******w******** 
    
    Name: Christopher Tabios
    Date: 09-30-2026
    Description:
        Handles the the processing of actions for the webpages
 ****************/

require('connect.php');
include('header.php');
$success = null;

if ($_POST['action'] === 'Add Boxer') {
    if ($_POST && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {

        // santizing...
        $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $alias = filter_input(INPUT_POST, 'alias', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $date_of_birth = $_POST['date_of_birth'];
        $height_cm = filter_input(INPUT_POST, 'height_cm', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $reach_cm = filter_input(INPUT_POST, 'reach_cm', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $sex = filter_input(INPUT_POST, 'sex', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $division_id = filter_input(INPUT_POST, 'division_id', FILTER_SANITIZE_NUMBER_INT);
        $country_id = filter_input(INPUT_POST, 'country_id', FILTER_SANITIZE_NUMBER_INT);
        $stance = filter_input(INPUT_POST, 'stance', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $wins = filter_input(INPUT_POST, 'wins', FILTER_SANITIZE_NUMBER_INT);
        $losses = filter_input(INPUT_POST, 'losses', FILTER_SANITIZE_NUMBER_INT);
        $draws = filter_input(INPUT_POST, 'draws', FILTER_SANITIZE_NUMBER_INT);
        $knockouts = filter_input(INPUT_POST, 'knockouts', FILTER_SANITIZE_NUMBER_INT);
        $no_contests = filter_input(INPUT_POST, 'no_contests', FILTER_SANITIZE_NUMBER_INT);
        $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_FULL_SPECIAL_CHARS);



        // building query...
        $query = "INSERT INTO boxers (
    first_name,
    last_name,
    alias,
    date_of_birth,
    height_cm,
    reach_cm,
    sex,
    division_id,
    country_id,
    stance,
    wins,
    losses,
    draws,
    knockouts,
    no_contests,
    status
) VALUES (
    :first_name,
    :last_name,
    :alias,
    :date_of_birth,
    :height_cm,
    :reach_cm,
    :sex,
    :division_id,
    :country_id,
    :stance,
    :wins,
    :losses,
    :draws,
    :knockouts,
    :no_contests,
    :status
)";
        $statement = $db->prepare($query);

        // binding values...
        $statement->bindValue(':first_name', $first_name);
        $statement->bindValue(':last_name', $last_name);
        $statement->bindValue(':alias', $alias);
        $statement->bindValue(':date_of_birth', $date_of_birth);
        $statement->bindValue(':height_cm', $height_cm);
        $statement->bindValue(':reach_cm', $reach_cm);
        $statement->bindValue(':sex', $sex);
        $statement->bindValue(':division_id', $division_id, PDO::PARAM_INT);
        $statement->bindValue(':country_id', $country_id, PDO::PARAM_INT);
        $statement->bindValue(':stance', $stance);
        $statement->bindValue(':wins', $wins, PDO::PARAM_INT);
        $statement->bindValue(':losses', $losses, PDO::PARAM_INT);
        $statement->bindValue(':draws', $draws, PDO::PARAM_INT);
        $statement->bindValue(':knockouts', $knockouts, PDO::PARAM_INT);
        $statement->bindValue(':no_contests', $no_contests, PDO::PARAM_INT);
        $statement->bindValue(':status', $status);

        // execute INSERT
        $statement->execute();
        $success = 1;
    }
} elseif ($_POST['action'] === 'Update') {
    if ($_POST && isset($_POST['title']) && isset($_POST['content']) && isset($_POST['id'])) {


        // Sanitize user input to escape HTML entities and filter out dangerous characters.
        $title  = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $content = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $id      = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);

        if (strlen($title) > 0 && strlen($content > 0)) {


            echo trim($title);
            echo strlen($_POST['content']);

            // Build the parameterized SQL query and bind to the above sanitized values.
            $query     = "UPDATE posts SET title = :title, content = :content WHERE id = :id";
            $statement = $db->prepare($query);
            $statement->bindValue(':title', $title);
            $statement->bindValue(':content', $content);
            $statement->bindValue(':id', $id, PDO::PARAM_INT);

            // Execute the INSERT
            $statement->execute();
            $success = 1;
        }
    }
} else if ($_POST['action'] === "Delete") {
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $query = "DELETE FROM posts WHERE id = :id LIMIT 1";
    $statement = $db->prepare($query);
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    $success = 1;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>Process Post</title>
</head>

<body>
    <!-- Remember that alternative syntax is good and html inside php is bad -->
    <div class="submit-message">

        <?php if (isset($success)): ?>

            <?php header("Location: boxers.php");
            exit;
            ?>
        <?php else: ?>
            <h3>Error submitting post!</h3>
            <p>Please ensure the following fields are filled out:</p>
            <ul>
                <li>Title</li>
                <li>Content</li>
            </ul>
        <?php endif ?>
    </div>
    <a href="index.php">Back Home</a>

</body>

</html>