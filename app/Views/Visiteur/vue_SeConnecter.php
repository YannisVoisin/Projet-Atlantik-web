<div class="container d-flex justify-content-center">
  <div class="mb-3 mt-3">
    <h2><?php echo $TitreDeLaPage ?></h2>
    <?php
    if ($TitreDeLaPage=='Saisie incorrecte')
    echo service('validation')->listErrors();

    echo form_open('seconnecter');
    echo csrf_field();
    
    echo '<div class="mb-3 mt-3">';
    echo form_label('Mail :','txtmel');
    echo form_input('txtmel', set_value('txtmel'));
    echo '</div>';
    
    echo '<div class="mb-3 mt-3">';
    echo form_label('Mot de passe :','txtmotdepasse');
    echo form_password('txtmotdepasse', set_value('txtmotdepasse'));
    echo '</div>';
    
    echo '<div class="mb-3 mt-3">';
    echo form_submit('submit', 'Se connecter');
    echo '</div>';
    
    echo form_close();
    ?>
    </div>
</div>