<?php

// Connexion à la base de données
require_once 'connexion.php';

// Démarrage de session
session_start();

// Valeurs par défaut en session
if(!isset($_SESSION['pseudo']))
{
	$_SESSION['pseudo']='';
}
if(!isset($_SESSION['nb']))
{
	$_SESSION['nb']=5;
}

// Choix du nombre de messages à afficher (entre 1 et 100)
if(isset($_GET['nb']))
{
	$nbDemande = (int) $_GET['nb'];
	if($nbDemande >= 1 && $nbDemande <= 100)
	{
		$_SESSION['nb'] = $nbDemande;
	}
}
$nb = $_SESSION['nb'];
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="utf-8" />
		<title>Mini-chat amélioré</title>
		<link rel="stylesheet" href="css/style.css">
	</head>
	<body>
		<p class="info"> Identifiez-vous </p>
		<form id="formulaire" action="traitementTchat.php" method="post">
			<table id="champs">
				<tr class="lignes"><td> <label for="pseudo"> Pseudo (25 caractères max) : </label></td> <td> <input type="text" name="pseudo" id="pseudo" value="<?php echo htmlspecialchars($_SESSION['pseudo']); ?>" maxlength="25" onClick="this.value=''" required /> </td></tr>
				<tr class="lignes"><td> <label for="message"> Message (255 caractères max) : </label></td> <td> <input type="text" name="message" id="message" maxlength="255" required/> </td></tr>
				<tr class="lignes" id="bouton"><td colspan="2"> <input type="submit" value="Envoyer" /> </td></tr>
			</table>
		</form>

		<form id="choixNombre" action="miniTchat.php" method="get">
			<p class="info">
				<label for="nb"> Nombre de messages à afficher : </label>
				<input type="number" name="nb" id="nb" min="1" max="100" value="<?php echo $nb; ?>" />
				<input type="submit" value="Afficher" />
			</p>
		</form>

<?php
// Récupération des derniers messages
$reponse = $bdd->query('SELECT messages_id, messages_pseudo, DATE_FORMAT(messages_dateM, \'%d/%m/%Y\') AS date, DATE_FORMAT(messages_dateM, \'%Hh%imin%ss\') AS heure, DATE_FORMAT(messages_dateModif, \'%d/%m/%Y à %Hh%imin%ss\') AS dateModif, messages_contenu FROM messages ORDER BY messages_dateM DESC LIMIT 0, ' . $nb);
?>

		<p class="info"> Liste des <?php echo $nb; ?> derniers messages </p>
		<div id="messages">
<?php while ($donnees = $reponse->fetch()) { ?>
			<p>
				Le <span class="date"><?php echo $donnees['date']; ?></span> à <span class="heure"><?php echo $donnees['heure']; ?></span>
				- <strong><?php echo htmlspecialchars($donnees['messages_pseudo']); ?></strong> a posté : <?php echo htmlspecialchars($donnees['messages_contenu']); ?>
<?php if ($donnees['dateModif'] != null) { ?>
				<em>(modifié le <?php echo $donnees['dateModif']; ?>)</em>
<?php } ?>
			</p>
			<p>
				<a href="modifierTchat.php?id=<?php echo $donnees['messages_id']; ?>">Modifier</a>
				<form action="supprimerTchat.php" method="post" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer ce message ?');">
					<input type="hidden" name="id" value="<?php echo $donnees['messages_id']; ?>" />
					<input type="submit" value="Supprimer" />
				</form>
			</p>
<?php }

// Fin de tâche de la requête
$reponse->closeCursor();
?>
		</div>
	</body>
</html>
