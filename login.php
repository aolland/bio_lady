<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "base_client");

if (!$conn) {
    die("Connexion échouée");
}

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = mysqli_prepare($conn, "SELECT * FROM Client WHERE Mail_Clt=? AND Mot_Clt=?");
mysqli_stmt_bind_param($stmt, "ss", $email, $password);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {

    $client = mysqli_fetch_assoc($result);

    $_SESSION['Id_Clt'] = $client['Id_Clt'];

    header("Location: index.html");
    exit();

} else {
    echo "Email ou mot de passe incorrect";
}

mysqli_close($conn);
?>