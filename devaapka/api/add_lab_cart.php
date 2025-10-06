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

$response = ['success' => false, 'message' => '', 'data' => []];

// Input validation
if (empty($_POST['user_id'])) {
    $response['message'] = "User ID, Lab ID, and Test ID are required.";
    echo json_encode($response);
    return;
}

$user_id = $db->escapeString($_POST['user_id']);
$lab_id = $db->escapeString($_POST['lab_id']);
$test_id = $db->escapeString($_POST['test_id']);
$otherlab = false;
$sametestlab = false;

if(!empty($_POST['lab_id']) AND !empty($_POST['test_id'])){
    // Check if same test already exists in cart
    $sql = "SELECT * FROM lab_carts WHERE user_id = '$user_id' AND lab_id = '$lab_id' AND test_id = '$test_id'";
    $db->sql($sql);
    if ($db->numRows($db->getResult()) == 0) {
        // Check if other lab's test exists in cart
        $sql = "SELECT * FROM lab_carts WHERE user_id = '$user_id'";
        $db->sql($sql);
        $cartItems = $db->getResult();

        if (!empty($cartItems)) {
            $existingLabId = $cartItems[0]['lab_id'];
            if ($existingLabId == $lab_id) {
                $sql = "INSERT INTO lab_carts(user_id, lab_id, test_id) VALUES('$user_id', '$lab_id', '$test_id')";
                $db->sql($sql);
            } else {
                $otherlab = true;
            }
        } else {
            $sql = "INSERT INTO lab_carts(user_id, lab_id, test_id) VALUES('$user_id', '$lab_id', '$test_id')";
            $db->sql($sql);
        }
    } else {
        $sametestlab = true;
    }
}

// Get user role
$sql = "SELECT type FROM users WHERE id = '$user_id' LIMIT 1";
$db->sql($sql);
$userRole = $db->numRows($db->getResult()) > 0 ? $db->getResult()[0]['type'] : '';

// Fetch cart details
$sql = "SELECT lab_carts.id AS cart_id,lab_id, tests.* FROM lab_carts 
        JOIN tests ON lab_carts.test_id = tests.id 
        WHERE lab_carts.user_id = '$user_id'";


$db->sql($sql);
$cartItems = $db->getResult();

if (!empty($cartItems)) {
    $total_price = 0;
    $items = [];

    foreach ($cartItems as $item) {
        $testId = $item['id'];
        $testlabId = $item['lab_id'];
        $testDetails = [
            'cart_id'=>$item['cart_id'],
            'test_id' => $testId,
            'test_name' => $item['name'],
            'description' => $item['description'],
            'image' => !empty($item['image']) ? DOMAIN_URL . $item['image'] : null
        ];

        // Get lab test pricing
        $sql = "SELECT * FROM lab_tests WHERE lab_id = '$testlabId' AND test_id = '$testId' LIMIT 1";
        $db->sql($sql);
        $labTest = $db->getResult();

        if (!empty($labTest)) {
            $labTest = $labTest[0];
            $testDetails['mrp'] = $labTest['mrp'];

            switch ($userRole) {
                case 'URBAN-MITRA':
                    $testDetails['price'] = $labTest['umitra_price'];
                    break;
                case 'RURAL-GRAMIN':
                    $testDetails['price'] = $labTest['rgramin_price'];
                    break;
                default:
                    $testDetails['price'] = $labTest['price'];
            }
        } else {
            $testDetails['price'] = 0;
            $testDetails['mrp'] = 0;
        }

        // Get lab details
        $sql = "SELECT * FROM labs WHERE id = '$testlabId' LIMIT 1";
        $db->sql($sql);
        $lab_data = $db->getResult();
        $lab_data[0]['image'] = !empty($lab_data[0]['image']) ? DOMAIN_URL . $lab_data[0]['image'] : null;
        $testDetails['lab_data'] =  $lab_data;

        $total_price += $testDetails['price'];
        $items[] = $testDetails;
    }

    $response['data'] = [
        'total_items' => count($items),
        'total_price' => $total_price,
        'data' => $items
    ];

    if ($otherlab) {
        $response['success'] = false;
        $response['message'] = "You can only add tests from the same lab. Please clear your cart to select tests from a different lab.";
    } else {
        if($sametestlab){
            $response['success'] = false;
            $response['message'] = "This test is already in your cart.";
        } else{
            $response['success'] = true;
            $response['message'] = "Cart updated successfully.";
        }
    }
} else {
    $response['message'] = "No tests found in the cart.";
}

echo json_encode($response);
?>
