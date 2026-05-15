<?php
$session = session();
echo '<p>Liaison ' . $noliaison . '<br>';
echo 'Traversée n°' . $notraversee . ' le ' . $dateheure . '<br>';

echo '<p>Réservation enregistrée sous le n° ' . $noreservation . '<br>'
. $session->get('NOM') . ' ' . $session->get('ADRESSE') . ' ' . $session->get('CODEPOSTAL') . ' ' . $session->get('VILLE');

foreach($TraverseeTarifs as $uneLigne)
{
    if($donneesAInserer[$uneLigne->lettrecategorie . $uneLigne->notype] != null)
    {
        echo '<br>' . $uneLigne->libelle . ' : ' . $donneesAInserer[$uneLigne->lettrecategorie . $uneLigne->notype];
    }
}
echo '</p>';
echo '</p>Montant total à régler : ' . $montanttotal . '€';
echo '<br>Modalités de règlement : Carte Bancaire';
?>