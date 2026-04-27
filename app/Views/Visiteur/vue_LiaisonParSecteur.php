<h3><?php echo $TitreDeLaPage ?></h3>
<table class="table table-striped">
<tr>
    <th>Secteur</th>
    <th>Code Liaison</th>
    <th>Distance en milles marin</th>
    <th>Port de départ</th>
    <th>Port d'arrivée</th>
</tr>
<?php
    $secteur_courant = "";
    foreach ($lesLiaisons as $uneLigne) :
    // Tant qu'on est sur le même nom de region, on met la première cellule (colonne) à vide
    if ($uneLigne->nomsecteur==$secteur_courant)
    {
        echo '<TR><TD></TD><TD>' .anchor('afficherlestarifs/'.$uneLigne->noliaison,$uneLigne->noliaison). '</TD><TD>' . $uneLigne->distance . '</TD><TD>' . $uneLigne->nomport_depart . '</TD><TD>' . $uneLigne->nomport_arrivee . '</TD></TR>';
    }
    else
    {// On change de nom region, on met ce nom dans la première cellule (colonne)
        echo '<TR><TD>' . $uneLigne->nomsecteur . '</TD><TD>'.anchor('afficherlestarifs/'.$uneLigne->noliaison,$uneLigne->noliaison).'</TD><TD>' . $uneLigne->distance . '</TD><TD>' . $uneLigne->nomport_depart . '</TD><TD>' . $uneLigne->nomport_arrivee . '</TD></TR>';
    }
    $secteur_courant = $uneLigne->nomsecteur;
    endforeach
?>
</table>