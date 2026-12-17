<?php

/*******w******** 
    
    Name: Christopher Tabios
    Date: 09-30-2026
    Description:
        Webpage to create a blog post
 ****************/
include('header.php');
require('connect.php');
require('authenticate.php');


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>New Post</title>
</head>

<body>
    <!-- Remember that alternative syntax is good and html inside php is bad -->


    <form method="post" action="processPost.php" class="post-form">
        <fieldset>
            <legend>New Post:</legend>
            <p>
                <label for="title">Title:</label>
                <input id="title" name="title" placeholder="max: 30 characters..." autofocus="autofocus">

            </p>
            <p>
                <label for="Content">Content:</label>
                <textarea id="Content" name="content" placeholder="max: 5000 characters..." rows="10" cols="80"></textarea>
            </p>
            <p>
                <input type="submit" name="action" value="Post">
            </p>

        </fieldset>
    </form>
</body>

</html>