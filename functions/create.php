<?php
require '../config/connectdb.php';
$data = [
    $fname = $_POST['fname'],
    $lname = $_POST['lname'],
    $phone = $_POST['phone'],
    $email = $_POST['email']
];
$query = $db_connect->prepare("INSERT INTO contacts (firstname, lastname, phone, email) VALUES (:firstname, :lastname, :phone, :email)");
$stmt = $query->execute([
    'firstname' => $fname,
    'lastname' => $lname,
    'phone' => $phone,
    'email' => $email
]);
header("Location: ../index.php");
?>
