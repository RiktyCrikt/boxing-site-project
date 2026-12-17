<?php

/*******w******** 
    
    Name: Christopher Tabios
    Date: 09-30-2026
    Description:
        Handles the the processing of actions for the webpages
 ****************/

require('connect.php');
require('authenticate.php');
$success = null;

if ($_POST['action'] === 'Post') {
    if ($_POST && !empty($_POST['title']) && !empty($_POST['content'])) {
        if (strlen($_POST['title']) <= 30 && strlen($_POST['content']) <= 5000) {
            // santizing...
            $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $content = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            // building query...
            $query = "INSERT INTO posts (title, content) VALUES (:title, :content)";
            $statement = $db->prepare($query);

            // binding values...
            $statement->bindValue(':title', $title);
            $statement->bindValue(':content', $content);

            // execute INSERT
            $statement->execute();
            $success = 1;
        }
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

            <?php header("Location: index.php");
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