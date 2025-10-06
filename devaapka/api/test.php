<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'fname' => $_POST['fname'],
        'lname' => $_POST['lname'],
        'DOB'   => $_POST['DOB'],
        'sex'   => $_POST['sex'],
        'email' => $_POST['email']
    ];

    $token = 'Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiJlSklpTUYyX0xMUVlleHNRaXROQ0l4QW1XTUpHU1FTeEpEd1ZJMG1tNG5zIiwianRpIjoiNjk2ZDUzMzc2Y2VlYjcxNTFiOWRhNmU1NDFjNmMxMWMyZDA2NjI0NTBiZDUzOGVmZTI0MTQ2OGIwN2NkNzFmNDljMDA5YzdmNTQ0MTQ0MDYiLCJpYXQiOjE3NDY1MzI3ODEuNDE5NDI0LCJuYmYiOjE3NDY1MzI3ODEuNDE5NDI2LCJleHAiOjE3NDY1MzYzODEuMzk3NzYsInN1YiI6IjlkMjFkZDA0LTAxYzItNDgzNy1hM2FhLTRjOTM0YzM2M2I1YSIsInNjb3BlcyI6WyJhcGk6b2VtciIsIm9mZmxpbmVfYWNjZXNzIiwidXNlci9hbGxlcmd5LnJlYWQiLCJ1c2VyL2FsbGVyZ3kud3JpdGUiLCJ1c2VyL2FwcG9pbnRtZW50LnJlYWQiLCJ1c2VyL2FwcG9pbnRtZW50LndyaXRlIiwidXNlci9kZW50YWxfaXNzdWUucmVhZCIsInVzZXIvZGVudGFsX2lzc3VlLndyaXRlIiwidXNlci9kb2N1bWVudC5yZWFkIiwidXNlci9kb2N1bWVudC53cml0ZSIsInVzZXIvZHJ1Zy5yZWFkIiwidXNlci9lbmNvdW50ZXIucmVhZCIsInVzZXIvZW5jb3VudGVyLndyaXRlIiwidXNlci9mYWNpbGl0eS5yZWFkIiwidXNlci9mYWNpbGl0eS53cml0ZSIsInVzZXIvaW1tdW5pemF0aW9uLnJlYWQiLCJ1c2VyL2luc3VyYW5jZS5yZWFkIiwidXNlci9pbnN1cmFuY2Uud3JpdGUiLCJ1c2VyL2luc3VyYW5jZV9jb21wYW55LnJlYWQiLCJ1c2VyL2luc3VyYW5jZV9jb21wYW55LndyaXRlIiwidXNlci9pbnN1cmFuY2VfdHlwZS5yZWFkIiwidXNlci9saXN0LnJlYWQiLCJ1c2VyL21lZGljYWxfcHJvYmxlbS5yZWFkIiwidXNlci9tZWRpY2FsX3Byb2JsZW0ud3JpdGUiLCJ1c2VyL21lZGljYXRpb24ucmVhZCIsInVzZXIvbWVkaWNhdGlvbi53cml0ZSIsInVzZXIvbWVzc2FnZS53cml0ZSIsInVzZXIvcGF0aWVudC5yZWFkIiwidXNlci9wYXRpZW50LndyaXRlIiwidXNlci9wcmFjdGl0aW9uZXIucmVhZCIsInVzZXIvcHJhY3RpdGlvbmVyLndyaXRlIiwidXNlci9wcmVzY3JpcHRpb24ucmVhZCIsInVzZXIvcHJvY2VkdXJlLnJlYWQiLCJ1c2VyL3NvYXBfbm90ZS5yZWFkIiwidXNlci9zb2FwX25vdGUud3JpdGUiLCJ1c2VyL3N1cmdlcnkucmVhZCIsInVzZXIvc3VyZ2VyeS53cml0ZSIsInVzZXIvdHJhbnNhY3Rpb24ucmVhZCIsInVzZXIvdHJhbnNhY3Rpb24ud3JpdGUiLCJ1c2VyL3ZpdGFsLnJlYWQiLCJ1c2VyL3ZpdGFsLndyaXRlIiwic2l0ZTpkZWZhdWx0Il19.b4TPD_p92zJ5NyfT-CKHobLpNNi3UdIhkafwIPi94ckgwosDHY3hGVofH2PiYHzMr11u4p9eSW3kfVoX5iF1EVFJkrNeGLLnbEYunWYvLARj6n2iqANEpccrMQjRV3Mbp--VuYGnKrjRGOpDvLgFgQhXfhoEEGfot_1sB95PO3Id4kanPEXeXrxskMWbV16SP0eWLXy0cSRrun209Y2AGw7LVJgcsa1p5Bts5H54gk2wB-YfYOk6xgIjL5ess0QPEiFEPw-Hx5KNdXdaBC6f0rk1G8UAyZahIuNyn8fHUCUR8EH8zwLMvFBSNuqERlplh2wVn4lgp4qkaeUv1GpDvQ'; // shorten if needed

    $ch = curl_init('http://13.233.181.193/openemr/apis/default/api/patient');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: $token",
        "Content-Type: application/json"
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo "<p style='color:red;'>cURL Error: $error</p>";
    } else {
        echo "<h3>API Response:</h3>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Patient - OpenEMR</title>
</head>
<body>
  <h2>Create New Patient</h2>
  <form method="POST">
    <label>First Name: <input type="text" name="fname" required></label><br><br>
    <label>Last Name: <input type="text" name="lname" required></label><br><br>
    <label>Date of Birth: <input type="date" name="DOB" required></label><br><br>
    <label>Sex:
      <select name="sex" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
    </label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <button type="submit">Create Patient</button>
  </form>
</body>
</html>
