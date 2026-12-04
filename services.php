<?php
include "inc/infos.php";

// Les tarifs hors taxes et le taux de TVA, écrits une seule fois
$essentiel = 60;
$serenite = 150;
$premium = 290;
$tva = 20;
?>
<?php include "inc/infos.php"; ?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>TechSolutions : nos services</title>
     <link rel="stylesheet" href="css/Style.css">
    </head>
   <body>
       <?php include "inc/menu.php"; ?>
       <H3>Nos services</H3>
<p><span id="h4">Tout ce dont votre entreprise a besoin</span></p>
<H3>Ce que nous faisons</H3>
<p>La maintenance des postes de travail. L'installation et le suivi des réseaux. La sauvegarde des données. L'assistance aux utilisateurs par téléphone.</p>
       <table width="100%" border="1">
        <tr class="gris"> <th width="25%" valign=top>Formule</th>
        <th width="25%" valign=top>Ce qui est compris</th>
        <th width="35%" valign=top>Tarif HT</th>
        <th width="35%" valign=top>Tarif TTC</th>
      </tr>
         <tr>
        <td>Essentiel</td>
        <td>Intervention à la demande, prix de l'heure</td>
        <td><?php echo $essentiel; ?> euros</td>
        <td><?php echo $essentiel * (100 + $tva) / 100; ?> euros</td>
      </tr>
      <tr>
        <td>Sérénité</td>
        <td>Maintenance et sauvegarde</td>
        <td><?php echo $serenite; ?> euros</td>
        <td><?php echo $serenite * (100 + $tva) / 100; ?> euros</td>
      </tr>
      <tr>
        <td>Premium</td>
        <td>Tout compris, assistance illimitée</td>
        <td><?php echo $premium; ?> euros</td>
        <td><?php echo $premium * (100 + $tva) / 100; ?> euros</td>
      </tr>
      </table>
      <p>Les tarifs sont indiqués hors taxes et toutes taxes comprises (TVA à <?php echo $tva; ?> %).</p>
      <p>Pour plus d'informations, contactez-nous au <?php echo $telephone; ?>
       <?php include "inc/pied.php"; ?>
      </body>
   
