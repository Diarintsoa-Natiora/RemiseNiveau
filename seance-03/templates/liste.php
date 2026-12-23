

<?php if ($message): ?>
    <div class="alert alert-success" role="alert">
        <?= e($message) ?>
    </div>
<?php endif; ?>
<?php if ($flash = recuperer_flash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
<div class="mt-4 mb-3">
    <form action="/equipements" method="get">
        <div class="input-group">
            <input type="text"  name="q" placeholder="Rechercher un équipement..." value="<?= e($_GET['search'] ?? '') ?>">
            <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
        </div>
    </form>
</div>
<table class="table table-striped table-hover">
<thead>
    <tr>
    <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
    </tr>
</thead>
<tbody>
    <?php if(empty($equipements)): ?>
        <tr>
            <td colspan="4" class="text-center">Aucun équipement disponible.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($equipements as $eq): ?>
            <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <?php
                $etatClass = $eq['etat'] === 'Disponible'? 'success' : ($eq['etat'] ==='En panne'? 'danger' : 'warning');
            ?>
            <td><span class="badge text-bg-<?= $etatClass ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href= <?= url('/equipements/' . (int) $eq['id']) ?>>Voir</a></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
</table>
