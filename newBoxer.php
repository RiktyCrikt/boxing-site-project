<?php
include('header.php');

require_once __DIR__ . '/vendor/autoload.php';

use Gumlet\ImageResize;

/*******w******** 
    
    Name: Christopher Tabios
    Date: 09-30-2026
    Description:
        Webpage to create a blog post
 ****************/

require('connect.php');
require('authenticate.php');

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
                ->resizeToWidth(400)
                ->save($destination . "" . $filename . "" . "_medium" . "." . pathinfo($new_image_path, PATHINFO_EXTENSION));
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>New Boxer</title>
</head>

<body>
    <!-- Remember that alternative syntax is good and html inside php is bad -->

    <form method="post" action="processBoxer.php" class="boxer-form" enctype="multipart/form-data">
        <fieldset>
            <legend>New Boxer:</legend>

            <label for='image'>Image Filename:</label>
            <input type='file' name='image' id='image'>
            <p>
                <label for="first_name">First Name:</label>
                <input id="first_name" name="first_name" autofocus="autofocus" required>
            </p>
            <p>
                <label for="last_name">Last Name:</label>
                <input id="last_name" name="last_name" required>
            </p>
            <p>
                <label for="alias">Alias:</label>
                <input id="alias" name="alias">
            </p>
            <p>
                <label for="date_of_birth">Date of Birth:</label>
                <input type="date" id="date_of_birth" name="date_of_birth" min="1900-01-01" required>
            </p>
            <p>
                <label for="height_cm">Height (cm)</label>
                <input id="height_cm" type="number" name="height_cm" min="0" max="272" step="0.01" required>
                <label for="reach_cm">Reach (cm):</label>
                <input id="reach_cm" type="number" name="reach_cm" step="0.01" required>
            </p>
            <fieldset>
                <legend>Sex:</legend>

                <input type="radio" id="male" name="sex" value="Male" checked>
                <label for="male">Male</label>

                <input type="radio" id="female" name="sex" value="Female">
                <label for="female">female</label>

            </fieldset>


            <fieldset>
                <legend>Division:</legend>

                <input type="radio" id="lightweight" name="division_id" value="1" checked>
                <label for="lightweight">Lightweight</label>

                <input type="radio" id="welterweight" name="division_id" value="2">
                <label for="welterweight">Welterweight</label>

                <input type="radio" id="middleweight" name="division_id" value="3">
                <label for="middleweight">Middleweight</label>

                <input type="radio" id="cruiserweight" name="division_id" value="4">
                <label for="cruiserweight">Cruiserweight</label>

                <input type="radio" id="heavyweight" name="division_id" value="5">
                <label for="heavyweight">Heavyweight</label>


            </fieldset>


            <fieldset>
                <legend>Nationality:</legend>
                <select name="country_id" id="country_id">
                    <option value="1">Philippines</option>
                    <option value="2">United States</option>
                    <option value="3">Mexico</option>
                    <option value="4">United Kingdom</option>
                    <option value="5">Japan</option>
                    <option value="6">Canada</option>
                    <option value="7">Ukraine</option>
                    <option value="8">Cuba</option>
                    <option value="9">Russia</option>
                    <option value="10">Kazakhstan</option>
                    <option value="11">Australia</option>
                    <option value="12">Ireland</option>
                    <option value="13">Puerto Rico</option>
                </select>
            </fieldset>

            <fieldset>
                <legend>Stance:</legend>

                <input type="radio" id="orthodox" name="stance" value="Orthodox" checked>
                <label for="orthodox">Orthodox</label>

                <input type="radio" id="southpaw" name="stance" value="Southpaw">
                <label for="southpaw">Southpaw</label>

                <input type="radio" id="switch" name="stance" value="Switch">
                <label for="middleweight">Switch</label>
            </fieldset>

            <fieldset>
                <legend>Current Record:</legend>
                <p>
                    <label for="wins">Wins:</label>
                    <input id="wins" type="number" name="wins" min="0">
                </p>
                <p>
                    <label for="losses">Losses:</label>
                    <input id="losses" type="number" name="losses" min="0">
                </p>
                <p>
                    <label for="draws">Draws:</label>
                    <input id="draws" type="number" name="draws" min="0">
                </p>
                <p>
                    <label for="knockouts">Knockouts:</label>
                    <input id="knockouts" type="number" name="knockouts" min="0">
                </p>
                <p>
                    <label for="no_contests">No Contests:</label>
                    <input id="no_contests" type="number" name="no_contests" min="0">
                </p>


            </fieldset>


            <fieldset>
                <legend>Status:</legend>

                <input type="radio" id="active" name="status" value="Active" checked>
                <label for="active">Active</label>

                <input type="radio" id="inactive" name="status" value="Inactive" disabled>
                <label for="inactive">Inactive</label>

                <input type="radio" id="retired" name="status" value="Retired" disabled>
                <label for="retired">Retired</label>
            </fieldset>
            <p>
                <input type="submit" name="action" value="Add Boxer">
            </p>

        </fieldset>
    </form>
</body>

</html>