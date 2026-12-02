<h1>TechSolutions : ajouter un <compte></compte>
<h1>Ajouter un compte</h1>
<h1>un nouveau salarié rejoint l'entreprise</h1>
<form class="formulaire" method="post" action="creer.php">
  <p>
    <label for="prenom">Prénom</label><br>
    <input class="input" type="text" id="prenom" name="prenom" required>
  </p>
  <p>
    <label for="nom">Nom</label><br>
    <input class="input" type="text" id="nom" name="nom" required>
  </p>
  <p>
    <label for="service">Service</label><br>
    <input class="input" type="text" id="service" name="service" required>
  </p>
  <p>
     <label for="motdepasse">Mot de passe</label><br>
    <input class="input" type="password" id="motdepasse" name="motdepasse" required>
  </p>
  <p>
    <label for="identifiant">Identifiant</label><br>
    <input class="input" type="text" id="identifiant" name="identifiant" required>
  </p>
  <p>
    <label for="role">Rôle</label><br>
    <select class="input" id="role" name="role">
      <option value="salarié">Salarié</option>
      <option value="admin">Administrateur</option>
    </select>
  </p>
  <p>
    <button type="submit" class="button">Créer le compte</button>
    <p><a href="utilisateurs.php">Retour à la liste des comptes</a></p>
  </p>