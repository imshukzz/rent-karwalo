<?php
include 'connection.php';
require_admin();

$carname=trim($_POST['carname'] ?? '');
$carbrand=trim($_POST['carbrand'] ?? '');
$carquan=(int)($_POST['quantity'] ?? 0);
$carrate=(int)($_POST['rate'] ?? 0);
$category=$_POST['category'] ?? '';
$cardetail=trim($_POST['details'] ?? '');

$target_dir = "car_images/";
$imageFileType = strtolower(pathinfo($_FILES["carimg"]["name"] ?? '', PATHINFO_EXTENSION));
$target_file = $target_dir . bin2hex(random_bytes(8)) . '.' . $imageFileType;
$uploadOk = 1;
if (empty($_FILES["carimg"]["tmp_name"]) || @getimagesize($_FILES["carimg"]["tmp_name"]) === false) {
    $imageFileType = '';
}

if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {
    echo "Only JPG, JPEG, PNG & GIF files are allowed.";
    $uploadOk = 0;
}   
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    echo "Retry, your file was not uploaded.";
    header("Refresh:3;url=admin_add_car_details.php");
// if everything is ok, try to upload file
} 
else
 {
    if (move_uploaded_file($_FILES["carimg"]["tmp_name"], $target_file)) {
        
        $add=$pdo->prepare("INSERT INTO car (car_name, brand, category, quantity, rental_rate, details, car_img) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $add->execute([$carname, $carbrand, $category, $carquan, $carrate, $cardetail, $target_file]);

        header("Refresh:0;url=admin_add_car_details.php");

    } 
    else {
        echo "Retry, there was an error uploading your file.";
    }
}




?>