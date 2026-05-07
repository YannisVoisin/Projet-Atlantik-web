<?php
$session = session();
echo '<p>Liaison ' . $noliaison . '<br>';
echo 'Traversée n°' . $notraversee . ' le ' . $dateheure . '<br>';

echo '<p>Réservation enregistrée sous le n° ' . $session->get('NUMERO') . '<br>'
. $session->get('NOM') . ' ' . $session->get('ADRESSE') . ' ' . $session->get('CODEPOSTAL') . ' ' . $session->get('VILLE') . '</p>';


foreach($TraverseeTarifs as $uneLigne)
{
    if($donneesAInserer[$uneLigne->lettrecategorie . $uneLigne->notype] != 0)
    {
        echo '<br>' . $uneLigne->libelle . ' : ' . $donneesAInserer[$uneLigne->lettrecategorie . $uneLigne->notype];
    }
}