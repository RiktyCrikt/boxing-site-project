<?php

/**
 * Name: Christopher Tabios
 * Date: 12-14-2026
 * Description:
 *  This is the homepage where the admin will also update the user
 *  audience on all things concerning the boxing club.
 */
require('connect.php');
include('header.php');
$query = "SELECT * FROM posts ORDER By stamp DESC LIMIT 10";
$statement = $db->prepare($query);
$statement->execute();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - New Winnipeg Boxing Club</title>
    <link rel="stylesheet" href="main.css" />
</head>

<body>
    <h2>Newsfeed</h2>
    <div class="news-board">
        <ul>
            <?php while ($row = $statement->fetch()): ?>
                <li class="blog-post">
                    <h3 class="post-title"><a href='post.php?id=<?= (int)$row['id'] ?>'><?= $row['title'] ?></a></h3>
                    <small>
                        <?php
                        $date = date_create($row['stamp']);
                        echo date_format($date, "F j, Y, g:i a");
                        ?>
                    </small>

                    <?php if (strlen($row['content']) > 200): ?>
                        <p><?= substr($row['content'], 0, 199) ?> ... <a href='post.php?id=<?= $row['id'] ?>'>Read More</a></p>
                    <?php else: ?>
                        <p><?= $row['content'] ?></p>
                    <?php endif ?>



                </li>
            <?php endwhile ?>
        </ul>
    </div>
</body>

</html>