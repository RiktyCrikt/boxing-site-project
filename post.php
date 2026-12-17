<?php

/*******w******** 
    
    Name: Christopher Tabios
    Date: 09-30-2026
    Description:
        Viewing a full single post
 ****************/

require('connect.php');
include('header.php');
$query = "SELECT * FROM posts WHERE id = :id LIMIT 1";
$statement = $db->prepare($query);

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

$statement->bindValue('id', $id, PDO::PARAM_INT); // check datatypes match
$statement->execute();

$row = $statement->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title><?= $row['title'] ?> | New Winnipeg Boxing Club</title>
</head>

<body>
    <!-- Remember that alternative syntax is good and html inside php is bad -->
    <main class="post-page">
        <article class="full-post">
            <h2 class="post-title"><?= $row['title'] ?></h2>
            <small class="post-date">
                <?php
                $date = date_create($row['stamp']);
                echo date_format($date, "F j, Y, g:i a");
                ?>
            </small>

            <?php $content = nl2br($row['content']) ?>
            <div class="post-content">
                <p><?= $content ?></p>
            </div>
        </article>

    </main>


</body>

</html>