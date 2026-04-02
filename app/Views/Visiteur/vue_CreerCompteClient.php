<div class="container d-flex justify-content-center">
  <div class="mb-3 mt-3">
    <h2><?php echo $TitreDeLaPage ?></h2>
<?php
  if ($TitreDeLaPage=='Saisie incorrecte')
    echo service('validation')->listErrors();
 
  echo form_open('creeruncompte');
  echo csrf_field();
 
  echo '<div class="mb-3 mt-3">';
  echo form_label('nom','txtnom');
  echo form_input('txtnom', set_value('txtnom'));
  echo '</div>';

  echo '<div class="mb-3 mt-3">';
  echo form_label('prenom','txtprenom');
  echo form_input('txtprenom', set_value('txtprenom'));
  echo '</div>';

  echo '<div class="mb-3 mt-3">';
  echo form_label('adresse','txtadresse');
  echo form_input('txtadresse', set_value('txtadresse'));
  echo '</div>';
 
  echo '<div class="mb-3 mt-3">';
  echo form_label('codepostale','txtcodepostale');
  echo form_input('txtcodepostale', set_value('txtcodepostale'));
  echo '</div>';
  
  echo '<div class="mb-3 mt-3">';
  echo form_label('ville','txtville');
  echo form_input('txtville', set_value('txtville'));
  echo '</div>';

  echo '<div class="mb-3 mt-3">';
  echo form_label('telephonefixe','txttelephonefixe');
  echo form_input('txttelephonefixe', set_value('txttelephonefixe'));
  echo '</div>';
  
  echo '<div class="mb-3 mt-3">';
  echo form_label('telephonemobile','txttelephonemobile');
  echo form_input('txttelephonemobile', set_value('txttelephonemobile'));
  echo '</div>';
  
  echo '<div class="mb-3 mt-3">';
  echo form_label('mel','txtmel');
  echo form_input('txtmel', set_value('txtmel'));
  echo '</div>';
  
  echo '<div class="mb-3 mt-3">';
  echo form_label('motdepasse','txtmotdepasse');
  echo form_input('txtmotdepasse', set_value('txtmotdepasse'));
  echo '</div>';   
 
  echo '<div class="mb-3 mt-3">';
  echo form_submit('submit', 'Créer');
  echo form_close();
  echo '</div>';
?>
</div>
</div>