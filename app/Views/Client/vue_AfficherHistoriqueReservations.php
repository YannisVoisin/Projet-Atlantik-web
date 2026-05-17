<?php
if($nombrepagination == 0){
    echo 'Pas de Réservation effectué';
}else
{
    echo '<table class="table table-striped">
        <tr>
            <th>n° de réservation</th>
            <th>Date réservation</th>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Date départ</th>
            <th>Total</th>
            <th>Payé</th>
        </tr>';
    foreach ($listeretourne as $uneLigne)
    {
        echo '<TR><TD>' .$uneLigne->noreservation. '</TD><TD>' . $uneLigne->dateheure . '</TD><TD>' . $uneLigne->por_depart . '</TD><TD>' . $uneLigne->port_arrivee . '</TD><TD>' . $uneLigne->dateheuredepart . '</TD><TD>' . $uneLigne->montanttotal . '</TD><TD>' . $uneLigne->paye . '</TD></TR>';
    }

    echo '</table>';

    echo '<ul class="pagination">
    <li class="page-item"><a class="page-link" href="#">Previous</a></li>';
    $i = 0;
    while($i != $nombrepagination)
    {
        $i += 1;
        echo '<li class="page-item active"><a class="page-link" href="' . site_url('historiquereservation/' . $i . '') . '">' . $i . '</a></li>';
    }
    echo '<li class="page-item"><a class="page-link" href="#">Next</a></li>
    </ul>';
}
?>