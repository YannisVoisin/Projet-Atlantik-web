<br><br><br>
<?php
if ($clientAjoute) { // true (1) si ajout, false (0) sinon
    echo 'Les informations sur votre compte ont bien été modifier.';
} else {
    echo 'Échec lors de la modification des informations.';
}
?>
<br><br><br>
<p><a href="<?php echo site_url('accueil') ?>">Retour à l'accueil</a></p>