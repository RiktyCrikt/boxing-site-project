<?php

/*******w******** 
    
    Name: Christopher Tabios
    Date: 09-30-2026
    Description:
        Handles the the processing of actions for the webpages
 ****************/


require_once __DIR__ . '/vendor/autoload.php';

use Gumlet\ImageResize;

require('authenticate.php');
require('connect.php');
include('header.php');
$success = null;
function Lets_Try()
{
    if (isset($_POST['delete_pic'])) {
        echo $_POST['image_id'];
    } else {
        echo '<script>alert("Not deleting pic")</script>';
    }
}

// Lets_try();

// Image Upload
function file_upload_path($original_filename, $upload_subfolder_name = 'uploads')
{
    $current_folder = dirname(__FILE__);

    // Build an array of paths segment names to be joins using OS specific slashes.
    $path_segments = [$current_folder, $upload_subfolder_name, basename($original_filename)];

    // The DIRECTORY_SEPARATOR constant is OS specific.
    return join(DIRECTORY_SEPARATOR, $path_segments);
}

// file_is_an_image() - Checks the mime-type & extension of the uploaded file for "image-ness".
function file_is_an_image($temporary_path, $new_path)
{
    $allowed_mime_types      = ['image/gif', 'image/jpeg', 'image/png', 'application/pdf'];
    $allowed_file_extensions = ['gif', 'jpg', 'jpeg', 'png', 'pdf'];

    $actual_file_extension   = pathinfo($new_path, PATHINFO_EXTENSION);
    $actual_mime_type = mime_content_type($temporary_path);

    $file_extension_is_valid = in_array($actual_file_extension, $allowed_file_extensions);
    $mime_type_is_valid      = in_array($actual_mime_type, $allowed_mime_types);

    return $file_extension_is_valid && $mime_type_is_valid;
}

$image_upload_detected = isset($_FILES['image']) && ($_FILES['image']['error'] === 0);
$upload_error_detected = isset($_FILES['image']) && ($_FILES['image']['error'] > 0);



if ($_POST['action'] === 'Add Boxer') {
    if ($_POST && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {

        // santizing...
        $first_name = trim(filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $last_name = trim(filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $alias = trim(filter_input(INPUT_POST, 'alias', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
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
        $boxer_id = $db->lastInsertId();

        if ($image_upload_detected) {
            $image_filename        = $_FILES['image']['name'];
            $temporary_image_path  = $_FILES['image']['tmp_name'];
            $new_image_path        = file_upload_path($image_filename);

            if (file_is_an_image($temporary_image_path, $new_image_path)) {
                move_uploaded_file($temporary_image_path, $new_image_path);

                if (mime_content_type($new_image_path) != 'application/pdf') {
                    $filename = pathinfo($new_image_path, PATHINFO_FILENAME);
                    $destination = __DIR__ . '/uploads/';
                    $image = new ImageResize($new_image_path);
                    $image
                        ->resizeToWidth(300)
                        ->save($destination . "" . $image_filename);
                }
                $query = "INSERT INTO images (boxer_id, file_name)
          VALUES (:boxer_id, :file_name)";

                $statement = $db->prepare($query);

                $statement->bindValue(':boxer_id', $boxer_id, PDO::PARAM_INT);
                $statement->bindValue(':file_name', $image_filename, PDO::PARAM_STR);

                $statement->execute();
            }
        }
        $success = 1;
    }
} elseif ($_POST['action'] === 'Update Boxer') {
    if ($_POST && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {

        // santizing...
        $first_name = trim(filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $last_name = trim(filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $alias = trim(filter_input(INPUT_POST, 'alias', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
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
        $boxer_id = filter_input(INPUT_POST, 'boxer_id', FILTER_SANITIZE_NUMBER_INT);


        // building query...
        $query = "UPDATE boxers
          SET first_name = :first_name,
              last_name = :last_name,
              alias = :alias,
              date_of_birth = :date_of_birth,
              height_cm = :height_cm,
              reach_cm = :reach_cm,
              sex = :sex,
              division_id = :division_id,
              country_id = :country_id,
              stance = :stance,
              wins = :wins,
              losses = :losses,
              draws = :draws,
              knockouts = :knockouts,
              no_contests = :no_contests,
              status = :status
          WHERE boxer_id = :boxer_id";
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
        $statement->bindValue(':boxer_id', $boxer_id, PDO::PARAM_INT);

        // execute INSERT
        $statement->execute();
        if (isset($_POST['delete_pic'])) {

            // Delete from file system
            $filePath = "uploads/{$_POST['file_name']}";
            if (is_file($filePath)) {
                if (unlink($filePath)) {
                    echo "File deleted successfully.";
                } else {
                    echo "Error deleting the file. Check folder permissions.";
                }
            } else {
                echo "File does not exist.";
            }


            $image_id = filter_input(INPUT_POST, 'image_id', FILTER_SANITIZE_NUMBER_INT);
            $query = "DELETE FROM images WHERE image_id = :image_id";
            $statement = $db->prepare($query);
            $statement->bindValue(':image_id', $image_id, PDO::PARAM_INT);
            $statement->execute();
        } else {
            if ($image_upload_detected) {
                $image_filename        = $_FILES['image']['name'];
                $temporary_image_path  = $_FILES['image']['tmp_name'];
                $new_image_path        = file_upload_path($image_filename);

                if (file_is_an_image($temporary_image_path, $new_image_path)) {
                    move_uploaded_file($temporary_image_path, $new_image_path);

                    if (mime_content_type($new_image_path) != 'application/pdf') {
                        $filename = pathinfo($new_image_path, PATHINFO_FILENAME);
                        $destination = __DIR__ . '/uploads/';
                        $image = new ImageResize($new_image_path);
                        $image
                            ->resizeToWidth(300)
                            ->save($destination . "" . $image_filename);
                    }
                    $query = "INSERT INTO images (boxer_id, file_name)
          VALUES (:boxer_id, :file_name)
          ON DUPLICATE KEY UPDATE
          file_name = VALUES(file_name)";

                    $statement = $db->prepare($query);

                    $statement->bindValue(':boxer_id', $boxer_id, PDO::PARAM_INT);
                    $statement->bindValue(':file_name', $image_filename, PDO::PARAM_STR);

                    $statement->execute();
                }
            }
        }



        $success = 1;
    }
} else if ($_POST['action'] === "Delete Boxer") {
    if (isset($_POST['file_name'])) {
        $filePath = "uploads/{$_POST['file_name']}";
        if (is_file($filePath)) {
            if (unlink($filePath)) {
                echo "File deleted from system.";
            } else {
                echo "Error deleting the file. Check folder permissions.";
            }
        } else {
            echo "File does not exist.";
        }
    }

    $boxer_id = filter_input(INPUT_POST, 'boxer_id', FILTER_SANITIZE_NUMBER_INT);
    $query = "DELETE FROM boxers WHERE boxer_id = :boxer_id LIMIT 1";
    $statement = $db->prepare($query);
    $statement->bindValue(':boxer_id', $boxer_id, PDO::PARAM_INT);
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
            <h1>Succesful Process!</h1>

        <?php else: ?>
            <h3>Error submitting data!</h3>
            <p>Please ensure all required fields are filled in and correct</p>
        <?php endif ?>
    </div>
    <a href="admin-hub.php">Back to Admin</a>

</body>

</html>