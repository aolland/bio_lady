<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "base_client");

if (!$conn) {
    die("Connexion échouée: " . mysqli_connect_error());
}

if (!isset($_SESSION['Id_Clt'])) {
    echo "Vous devez vous connecter d'abord !";
    exit();
}

$id_client = $_SESSION['Id_Clt'];
$vendeur  = $_POST['vendeur'] ?? '';
$price    = $_POST['price'] ?? '';
$ref      = $_POST['ref'] ?? '';
$size     = $_POST['size'] ?? '';
$quantity = $_POST['quantity'] ?? '';

if ($vendeur == '' || $price == '' || $ref == '' || $size == '' || $quantity == '') {
    echo "Tous les champs sont obligatoires !";
    exit();
}

$sql = "INSERT INTO commande_produit 
(Id_client, Vendeur_prod, Prix_prod, Ref_prod, Size_prod, Qant_prod)
VALUES 
('$id_client', '$vendeur', '$price', '$ref', '$size', '$quantity')";

if (mysqli_query($conn, $sql)) {
    echo "Commande enregistrée avec succès ✔";
} else {
    echo "Erreur SQL: " . mysqli_error($conn);
}

mysqli_close($conn);
?>