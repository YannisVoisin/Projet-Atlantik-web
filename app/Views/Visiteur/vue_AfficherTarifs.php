<h3><?php echo $TitreDeLaPage ?></h3>
<table class="table table-striped">
<tr>
    <th rowspan="2">Categorie</th>
    <th rowspan="2">Type</th>
    <th colspan="3">Période</th>
</tr>
<?php
$premiereligne = '';
    foreach ($Tableau as $uneLigne) :
    if ($uneLigne->LIBELLE_CATEGORIE == $premiereligne)
    {
        $i = 1;
    }
    else
    {
        $i += 1;
    }
    endforeach
?>
echo '<TR><TD rowspan="3">' .$uneLigne->LETTRECATEGORIE_CATEGORIE. ' ' . $uneLigne->LIBELLE_CATEGORIE. '</TD><TD>' .$uneLigne->LETTRECATEGORIE_TYPE. ' ' .$uneLigne->NOTYPE. ' ' .$uneLigne->LIBELLE_TYPE. '</TD><TD>' . $uneLigne->DATEDEBUT . '</TD><TD>' . $uneLigne->DATEFIN . '</TD><TD>' . $uneLigne->TARIF . '</TD></TR>';