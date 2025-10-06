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


if (isset($_POST['link_type'])) {
    $type = $_POST['link_type'];
    $selectedId = isset($_POST['selected_id']) ? $_POST['selected_id'] : '';
    $selectedId = (!empty($selectedId) && is_numeric($selectedId)) ? (int)$selectedId : -1;
    
    $options = "<option value=''>Select</option>";

    switch ($type) {
        case 'PRODUCT':
            $sql = "SELECT id, product_name as name FROM products ORDER BY product_name ASC";
            break;

        case 'CATEGORY':
            $sql = "SELECT id, name FROM categories WHERE status=1 ORDER BY name ASC";
            break;

        case 'HOSPITAL':
            $sql = "SELECT id, hospital_name as name FROM hospitals WHERE is_active=1 ORDER BY hospital_name ASC";
            break;
            
        case 'TEST':
            $sql = "SELECT id, name FROM tests ORDER BY name ASC";
            break;
            
        case 'DOCTOR':
            $sql = "SELECT id, name FROM doctors ORDER BY name ASC";
            break;

        default:
            $sql = "";
    }

    if (!empty($sql)) {
        $db->sql($sql);
        $res = $db->getResult();

        foreach ($res as $row) {
            if($row['id']==$selectedId){
                $options .= "<option value='" . $row['id'] . "' selected>" . htmlspecialchars($row['name']) . "</option>";
            }else{
               $options .= "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['name']) . "</option>"; 
            }
            
        }
    }

    echo $options;
} else {
    echo "<option value=''>Invalid Request</option>";
}
?>
