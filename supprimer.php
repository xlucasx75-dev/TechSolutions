<?php
session_start();

// Un client connecté n'a rien à faire ici : retour à son espace client
if (isset($_SESSION["client_id"]) && !isset($_SESSION["id"])) {
    header("Location: espace-client.php");
    exit;
}

// Seul l'administrateur peut supprimer un compte : la page se protège elle-même
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] !== "admin") {
    header("Location: espace.php");
    exit;
}

if (
    $_SERVER["REQUEST_METHOD"] !== "POST"
    || !isset($_POST["id"])
    || !is_string($_POST["id"])
    || !ctype_digit($_POST["id"])
) {
    header("Location: utilisateurs.php");
    exit;
}

$id = (int) $_POST["id"];
if ($id === (int) $_SESSION["id"]) {
    header("Location: utilisateurs.php?erreur=soi-meme");
    exit;
}

require "inc/bdd.php";

$requete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
$requete->execute([$id]);

header("Location: utilisateurs.php");
exit;