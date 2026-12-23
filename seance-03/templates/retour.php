    <?php if ($erreurs): ?>
        <div class="alert alert-danger" role="alert">
            <?php foreach($erreurs as $error):?>
                <p><?= $error ?></p>
            <?php endforeach ?>
        </div>
    <?php endif; ?>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title"><?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> -> <?= e($pret['date_retour_prevue']) ?></h3>
            <p class="card-text">Équipement : <?= e($pret['equipement_id']) ?></p>
        </div>
    </div>
    <div class="mt-3 mb-3">
        <form action=<?= url('/prets/'.(int) $pret['id'].'/retour') ?> method="post">
            <input type="hidden" name="id" value="<?= e($pret['id']) ?>">
            <input type="hidden" name="equipement" value="<?= e($pret['equipement_id']) ?>">
            <div class="mb-3">
                <label for="date_retour_effective" class="form-label">Retour effectif</label>
                <input type="date" class="form-control" id="date_retour_effective" name="date_retour_effective" value="<?= e($_POST['date_retour_effective'] ?? '') ?>" required>
            </div>
        
            <button type="submit" class="btn btn-primary">Enregistrer le retour du prêt</button>
        </form>
    </div>
