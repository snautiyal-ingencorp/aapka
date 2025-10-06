<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
include_once('includes/crud.php');
$db = new Database();
$db->connect();

if (isset($_GET['username'])) {
    $username = $db->escapeString($_GET['username']);
    $sql = "SELECT id FROM hospitals WHERE username = '$username'";
    $db->sql($sql);
    $res = $db->getResult();
    if (!empty($res)) {
        echo json_encode(['status' => 'exists']);
    } else {
        echo json_encode(['status' => 'available']);
    }
}
?>
