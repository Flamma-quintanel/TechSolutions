
<button type="submit" class="button">Créer le compte</button>
<input type="text" id="prenom" name="prenom" required>
<input type="text" id="nom" name="nom" required>
<input type="text" id="service" name="service" required>
<input type="text" id="identifiant" name="identifiant" required>
<input type="password" id="motdepasse" name="motdepasse" required>
<input type="text" id="role" name="role" required>
<button type="submit">Créer le compte</button>
// Cet identifiant est-il déjà pris ?
$requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$existant = $requete->fetch();

// S'il est libre : on range le compte, avec l'empreinte du mot de passe, et on revient à la liste
if (!$existant) {
    $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
    $requete = $pdo->prepare("INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, service, role) VALUES (?, ?, ?, ?, ?, ?)");
    $requete->execute([$identifiant, $empreinte, $prenom, $nom, $service, $role]);
    header("Location: utilisateurs.php");
    exit;
}
?>