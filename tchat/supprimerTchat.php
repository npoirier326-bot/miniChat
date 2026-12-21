<?php

require_once 'connexion.php';

// Suppression du message dont l'id est envoyé en POST
if(isset($_POST['id']))
{
	$id = (int) $_POST['id'];

	$req = $bdd->prepare('DELETE FROM messages WHERE messages_id = ?');
	$req->execute(array($id));
}

header('Location: miniTchat.php');
exit;
?>
