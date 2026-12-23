 <div class="alert alert-danger" role="alert">
    <h1 class="alert-heading h3">Erreur <?= $code ?></h1>
    <?php foreach($erreurs as $error):?>
        <p><?= $error ?></p>
    <?php endforeach ?>
</div>