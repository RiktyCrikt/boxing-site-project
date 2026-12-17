<?php

/**
 * Name: Christopher Tabios
 * Date: 12-14-2026
 * Description:
 *  This will be the landing page after the admin signs in. It will
 *  be a directory things the admin can do. 
 */
require('connect.php');
include('header.php');
require('authenticate.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css" />
    <title>Welcome back!</title>
</head>

<body>

    <h2>Welcome, Admin! (input username here)</h2>
    <main class="admin-page">
        <h3>What would you like to do?</h3>
        <section id="admin-options">
            <a href="newBoxer.php">
                <h3>Add profiles</h3>
            </a>
            <a href="boxers_admin.php">
                <h3>Update/Delete Profiles</h3>
            </a>
            <a href="">
                <h3>Create Post</h3>
            </a>
            <a href="">
                <h3>Update/Delete Post</h3>
            </a>
        </section>
    </main>


</body>

</html>