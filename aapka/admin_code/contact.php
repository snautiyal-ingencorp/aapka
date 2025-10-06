<?php
include_once('includes/crud.php');
$db = new Database();
$db->connect();
$db->sql("SET NAMES 'utf8'");

include('includes/variables.php');
include_once('includes/custom-functions.php');
include_once('includes/functions.php');
$fn = new custom_functions;

$sql="SELECT name,mobile,email,address,whatsapp,facebook,twitter,instagram FROM settings WHERE id=1";
$db->sql($sql);
$res = $db->getResult();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo $res[0]['name']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
        }
        .contact-info {
            margin: 15px 0;
            font-size: 18px;
        }
        .contact-info a {
            text-decoration: none;
            color: #007bff;
        }
        .social-links a {
            display: inline-flex;
            align-items: center;
            margin: 10px;
            text-decoration: none;
            padding: 10px;
            border-radius: 5px;
        }
        .social-links a img {
            width: 30px;
            height: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Contact Us</h2>
        <p class="contact-info"><strong>Name:</strong> <?php echo $res[0]['name']; ?></p>
        <p class="contact-info"><strong>Address:</strong> <?php echo $res[0]['address']; ?></p>
        <p class="contact-info"><strong>Mobile:</strong> <a href="tel:+919667033044"><?php echo $res[0]['mobile']; ?></a></p>
        <p class="contact-info"><strong>Email:</strong> <a href="mailto:admin@smartgram.co"><?php echo $res[0]['email']; ?></a></p>
        <div class="social-links">
            <a href="<?php echo $res[0]['whatsapp']; ?>">
                <img src="https://cdn-icons-png.flaticon.com/512/124/124034.png" alt="WhatsApp">
            </a>
            <a href="<?php echo $res[0]['facebook']; ?>">
                <img src="https://cdn-icons-png.flaticon.com/512/124/124010.png" alt="Facebook">
            </a>
            <a href="<?php echo $res[0]['twitter']; ?>">
                <img src="https://cdn-icons-png.flaticon.com/512/124/124021.png" alt="Twitter">
            </a>
            <a href="<?php echo $res[0]['instagram']; ?>">
                <img src="https://cdn-icons-png.flaticon.com/512/124/124025.png" alt="Instagram">
            </a>
        </div>
    </div>
</body>
</html>
