<?php
header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json");
header("Expires: 0");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include_once('../includes/crud.php');
$db = new Database();
$db->connect();

$response = ['success' => false, 'message' => ''];

// ✅ Input validation
if (empty($_POST['cart_id'])) {
    $response['message'] = "Cart ID is required.";
    echo json_encode($response);
    return;
}

// ✅ Input validation
if (empty($_POST['user_id'])) {
    $response['message'] = "User ID is required.";
    echo json_encode($response);
    return;
}


$cart_id = $db->escapeString($_POST['cart_id']);
$user_id = $db->escapeString($_POST['user_id']);

// ✅ Check if cart item exists
$sql = "SELECT * FROM lab_carts WHERE id = '$cart_id' AND user_id='$user_id'";
$db->sql($sql);
$res = $db->getResult();

if (count($res) > 0) {
    // ✅ Delete cart item
    $sql = "DELETE FROM lab_carts WHERE id = '$cart_id'  AND user_id='$user_id'";
    $dd = $db->sql($sql);
  
    $response['success'] = true;
    $response['message'] = "Cart item removed successfully.";
} else {
    $response['message'] = "Cart item not found.";
}

echo json_encode($response);
?>
