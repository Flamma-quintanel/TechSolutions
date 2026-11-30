<?php
// Les coordonnées de l'entreprise, écrites une seule fois
$entreprise = "TechSolutions";
$ville = "Brive-la-Gaillarde";
$telephone = "05 55 00 00 00";
$adresse = "zone d'activités, 19100 Brive-la-Gaillarde";
$creation =2012;
$experience = date("Y") - $creation;
?>

<?php
session_start();
// Page réservée aux personnes connectées...
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
// ... et, parmi elles, à l'administrateur
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}
