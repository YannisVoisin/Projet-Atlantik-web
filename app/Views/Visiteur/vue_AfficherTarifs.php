<?php echo '<h3>' . $TitreDeLaPage . '</h3>';
if($TitreDeLaPage != "Il n'y a pas de tarif pour cette liaison.")
{
    $i = 0;
    $text_date = '';
    $periode = '';
        foreach($Dates as $uneLigne)
        {
            if($periode != $uneLigne->DATEDEBUT)
            {
                $text_date = $text_date . '<th>' . $uneLigne->DATEDEBUT . '</th>';
                $periode = $uneLigne->DATEDEBUT;
            }
        }
    echo '<table class="table table-bordered">
    <tr>
        <th rowspan="2">Categorie</th>
        <th rowspan="2">Type</th>
        <th colspan="' . $i . '">Période</th>
    </tr>
    ' . $text_date . '
    <tr>';
    echo '</tr>';
        foreach ($Categorie as $uneLigne1)
        {
            $i = 0;
            $text_type = '';
            foreach($Type as $uneLigne2)
            {
                if($uneLigne1->LETTRECATEGORIE_CATEGORIE == $uneLigne2->LETTRECATEGORIE_TYPE)
                {
                    $text_type = $text_type . '<TD>' . $uneLigne2->LETTRECATEGORIE_TYPE . ' - ' . $uneLigne2->LIBELLE_TYPE . '</TD>';
                    $i+=1;
                    foreach($Tarifs as $uneLigne3)
                    {
                        if($uneLigne2->LETTRECATEGORIE_TYPE == $uneLigne3->LETTRECATEGORIE_TYPE && $uneLigne2->NOTYPE == $uneLigne3->NOTYPE)
                        {
                            $text_type = $text_type . '<TD>' . $uneLigne3->TARIF . '</TD>';
                        }
                    }
                    $text_type = $text_type . '</TR><TR>';
                }
            }
            echo '<TR>';
            echo '<TD rowspan="' . $i . '">' .$uneLigne1->LETTRECATEGORIE_CATEGORIE. ' ' . $uneLigne1->LIBELLE_CATEGORIE. '</TD>';
            echo $text_type;
            echo '</TR>';
            
            
        }
        echo '</table>';
}
?>