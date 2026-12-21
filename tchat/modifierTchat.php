<?php

require_once 'connexion.php';
session_start();

// Si le formulaire de modification est envoyé : on met à jour le message
if(isset($_POST['id']) && isset($_POST['message']))
{
	$id = (int) $_POST['id'];
	$message = strip_tags($_POST['message']);

	$req = $bdd->prepare('UPDATE messages SET messages_contenu = ?, messages_dateModif = NOW() WHERE messages_id = ?');
	$req->execute(array($message, $id));

	header('Location: miniTchat.php');
	exit;
}

// Sinon on affiche le formulaire : il faut un id dans l'adresse
if(!isset($_GET['id']))
{
	header('Location: miniTchat.php');
	exit;
}

$id = (int) $_GET['id'];

$req = $bdd->prepare('SELECT messages_id, messages_pseudo, messages_contenu FROM messages WHERE messages_id = ?');
$req->execute(array($id));
$donnees = $req->fetch();

// Si le message n'existe pas, retour à la page principale
if($donnees == false)
{
	header('Location: miniTchat.php');
	exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="utf-8" />
		<title>Modifier un message</title>
		<link rel="stylesheet" href="css/style.css">
	</head>
	<body>
		<p class="info"> Modifier le message de <?php echo htmlspecialchars($donnees['messages_pseudo']); ?> </p>
		<form id="formulaire" action="modifierTchat.php" method="post">
			<table id="champs">
				<tr class="lignes"><td> <label for="message"> Message (255 caractères max) : </label></td> <td> <input type="text" name="message" id="message" value="<?php echo htmlspecialchars($donnees['messages_contenu']); ?>" maxlength="255" required /> </td></tr>
				<tr class="lignes" id="bouton"><td colspan="2">
					<input type="hidden" name="id" value="<?php echo $donnees['messages_id']; ?>" />
					<input type="submit" value="Enregistrer" />
					<a href="miniTchat.php">Annuler</a>
				</td></tr>
			</table>
		</form>
	</body>
</html>
