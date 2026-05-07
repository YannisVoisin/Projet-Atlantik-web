<div class="d-flex">
<div class="col-1">
<ul class="navbar-nav me-auto flex-column bg-dark p-3 min-vh-100">
    <?php
    foreach($Secteur as $uneLigne)
    {
        echo '<li class="nav-link"><a class="text-decoration-none text-secondary" href="http://localhost:8080/visualiserhorairestraversees/'. $uneLigne->NOM .'">'. $uneLigne->NOM .'</a></li>';
    }
    ?>
</ul>
</div>
<div>
<?php
$url = service('uri');
if($url->getPath() == "/visualiserhorairestraversees")
{
    echo '<h3>Veuillez selectionner un secteur</h3>';
}elseif(!$listeLiaison)
{
    echo '<h3>Ce secteur ne possède pas de liaison</h3>';
}
else
{
    $options = [];
    foreach($listeLiaison as $uneLigne)
    {
        $options[$uneLigne->noliaison] = $uneLigne->nomport_depart . ' - ' . $uneLigne->nomport_arrivee;
    }
    echo '<p>Sélectionner la liaison, et la date souhaitée</p>';
    echo form_open($url->getPath());
    echo csrf_field();
    
    echo '<div class="row">';
    echo '<div class="col-4">';
    echo form_dropdown('liaison', $options);
    echo '</div>';
    echo '<div class="col-4">';
    echo form_input(['type'  => 'date', 'name'  => 'date']);
    echo '</div>';
    echo '<div class="col-4">';
    echo form_submit('submit', 'Afficher les traversées');
    echo '</div>';
    echo '</div>';
    echo form_close();
    if($infos != "Tous les champs n'ont pas été remplies." &&  $infos != "Pas de traversées pour cette date." && $infos != null)
    {
        echo '<p>' . $infos . '<br>Traversées pour le ' . $date . '. Sélectionner la traversée souhaitée :</p>';
        echo '<table class="table table-striped">
        <tr>
            <th>N°</th>
            <th>Heure</th>
            <th>Bateau</th>';

            foreach($Categorie as $uneLigne)
            {
                echo '<th>' . $uneLigne->LETTRECATEGORIE . ' ' . $uneLigne->LIBELLE . '</th>';
            }

        echo '</tr>';
        foreach($Traversee as $uneLigneT)
        {
            echo '<TR><TD><a href="' . site_url('reservertraversee/'.$infos. '/' .$uneLigneT->notraversee) . '">' . $uneLigneT->notraversee . '</a></TD><TD>'. $uneLigneT->heures . ':' . $uneLigneT->minutes . '</TD><TD>' . $uneLigneT->bateau . '';
            foreach($Categorie as $uneLigneC)
            {
                echo '</TD><TD>' . $Places["" .$uneLigneT->notraversee. "" .$uneLigneC->LETTRECATEGORIE] . '';
            }
            echo '</TD></TR>';
        }
        echo '</table>';
        echo '<p class="text-danger">Pour réserver, cliquez sur le numéro de la traversée !</p>';
    }
    else
    {
        echo '<p>' . $infos . '</p>';
    }
}
?>
</div>
</div>