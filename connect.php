<?php
define('DB_DSN', 'mysql:host=localhost;dbname=serverside');
define('DB_USER', 'serveruser');
define('DB_PASS', 'gorgonzola7!');
// define('DB_DSN', 'mysql:host=YOUR_HOST;dbname=YOUR_DATABASE;charset=utf8mb4');
// define('DB_USER', 'YOUR_USERNAME');
// define('DB_PASS', 'YOUR_PASSWORD');

// $db = new PDO(DB_DSN, DB_USER, DB_PASS);

try {
    $db = new PDO(DB_DSN, DB_USER, DB_PASS);
} catch (PDOException $e) {
    print "Error: " . $e->getMessage();
    die(); // Force execution to stop on errors.
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css" />
    <title></title>
</head>

<body>

</body>

</html>