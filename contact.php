<?php include "inc/infos.php"; ?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>TechSolutions : contact</title>
     <link rel="stylesheet" href="css/style.css">
   </head>
   <body>
    <?php include "inc/menu.php"; ?>
      <p><h3>Une question ? Appelez-nous</h3></p>
      <p>Nos coordonnées</p>
      <p><strong>Téléphone :</strong> <?php echo $telephone; ?></p>
    <p><strong>Adresse :</strong> <?php echo $adresse; ?></p>
      <p>Nos horaires</p>
<table width="100%" border="1">
        <tr class="gris"> <th width="50%" valign=top>Jours</th>
        <th width="50%" valign=top>Horaires</th>
    </tr>
    <tr><td width="50%" valign=top>Du Lundi au Vendredi</td>
        <td width="50%" valign=top>8h30 - 18h00</td>
    </tr>
    <tr><td width="50%" valign=top>Samedi</td>
        <td width="50%" valign=top>9h00 - 12h00</td>
    </tr>
</table>
<p>Pour nous contacter, vous pouvez également utiliser le formulaire ci-dessous :</p>
<form class="formulaire" action="contact.php" method="post">
  <p>
    <label for="nom">Nom</label><br>
    <input class="input" type="text" id="nom" name="nom" required>
  </p>
  <p>
    <label for="email">Email</label><br>
    <input class="input" type="email" id="email" name="email" required>
  </p>
  <p>
    <label for="message">Message</label><br>
    <textarea class="input" id="message" name="message" rows="5" required></textarea>
  </p>
  <p><p><a href="message.php">Accéder aux messages</a></p>
    <button type="submit" class="button1">Envoyer</button>
  </p>
</form>
<?php include "inc/pied.php"; ?>
</body>
</html>