<?php

$conn = mysqli_connect("localhost", "root", "", "Base_Client");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$prenom = $_POST['prenom'];
$nom = $_POST['nom'];
$age = $_POST['age'];
$wilaya = $_POST['wilaya'];
$tel = $_POST['phone'];
$mail = $_POST['mail'];
$adresse = $_POST['address'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];
$sexe = $_POST['gender'];

if ($password != $confirm) {
    echo "Password not match!";
    exit();
}


$sql = "INSERT INTO Client 
(No_Clt, Pno_Clt, Age_Clt, Wi_Clt, TEL_Clt, Mail_Clt, Adr_Clt, Mot_Clt, Sexe_Clt)
VALUES 
('$nom', '$prenom', '$age', '$wilaya', '$tel', '$mail', '$adresse', '$password', '$sexe')";

if (mysqli_query($conn, $sql)) {
    echo "Registration successful!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);

?>