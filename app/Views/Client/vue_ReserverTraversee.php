<?php
$session = session();
echo '<p>Liaison ' . $noliaison . '<br>';
echo 'Traversée n°' . $notraversee . ' le ' . $dateheure . '<br>';
echo 'Saisir les informations relatives à la réservation</p>';

if(!is_null($session->get('NOM')))
{
    echo '<p>Nom : ' . $session->get('NOM') . '<br>';
    echo 'Adresse : ' . $session->get('ADRESSE') . '<br>';
    echo 'CP : ' . $session->get('CODEPOSTAL') . ' Ville : ' . $session->get('VILLE') . '</p>';
}

echo form_open('reservertraversee/' . $noliaison . '/' . $notraversee);
echo csrf_field();
echo '<table class="table table-striped">
    <tr>
    <th></th>
    <th>Tarif en €</th>
    <th>Quantité</th>
</tr>';

foreach($TraverseeTarifs as $uneLigne)
{
    echo '<TR><TD>' . $uneLigne->libelle . '</TD><TD>' . $uneLigne->tarif . '</TD><TD>' . form_input('txt' . $uneLigne->lettrecategorie . $uneLigne->notype, set_value('txt' . $uneLigne->lettrecategorie . $uneLigne->notype)) . '</TD></TR>';
}
echo '</table>';

if($infos != null)
{
    echo $infos;
}
echo '<div class="mb-3 mt-3">';
echo form_submit('submit', 'Valider-Acheter');
echo form_close();
echo '</div>';
?>