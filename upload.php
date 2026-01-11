<?php   
function upload_file($file)
{
    $file_tmp = $file['tmp_name'];
    if (!$file_tmp) return false;

    // Get extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Clean filename (remove spaces & special chars)
    $clean_name = preg_replace('/[^a-zA-Z0-9-_]/', '', pathinfo($file['name'], PATHINFO_FILENAME));

    // Generate unique name
    $file_name = uniqid() . '_' . $clean_name . '.' . $ext;

    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/mizuproj/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $destination = $upload_dir . $file_name;

    if (move_uploaded_file($file_tmp, $destination)) {
        return 'uploads/' . $file_name; // RELATIVE PATH
    }

    return false;
}
?>