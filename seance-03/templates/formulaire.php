
        <?php if ($erreurs): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach($erreurs as $error):?>
                    <p><?= $error ?></p>
                <?php endforeach ?>
            </div>
        <?php endif; ?>
        <form action="" method="post">
            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($_POST['emprunteur'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" class="form-control" name="equipement" value="<?= e($_POST['equipement'] ?? '') ?>" required>
                <?php if(empty($equipements)): ?>
                    <option value="">Aucun équipement disponible</option>
                <?php endif; ?>
                <?php foreach ($equipements as $e): ?>
                    <option value="<?= $e['id'] ?>"
                    <?= ((int) $e['id'] === (int) $equipementSelectionne) ? 'selected' : '' ?>>
                        <?= e($e['reference']) ?> - <?= e($e['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($_POST['date_sortie'] ?? '') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($_POST['date_retour'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="remarques"class="form-label">Remarques</label>
                <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($_POST['remarques'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>
   