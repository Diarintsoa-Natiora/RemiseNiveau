<?php $flash = recuperer_flash(); ?>
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
<a href=<?= url('/equipements') ?> class="btn btn-outline-secondary btn-sm mb-3">← Retour à la liste</a>

<div class="card mb-4">
    <div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
        <h1 class="h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
            <?php
            $etatClass = $equipement['etat'] === 'Disponible'? 'success' : ($equipement['etat'] ==='En panne'? 'danger' : 'warning');
            ?>
        <span class="badge rounded-pill text-bg-<?= $etatClass ?>"><?= e($equipement['etat']) ?></span>
    </div>

    <p class="text-body-secondary mb-3">Salle B12 · acheté en 2023</p>
    <?php if($equipement['etat'] === 'Disponible'): ?>
        <a href=<?= url('/prets/nouveau?equipement='. (int) $equipement['id'])?>  class="btn btn-primary">Emprunter</a>
    <?php else: ?>
        <button type="button" class="btn btn-secondary" disabled>L'Équipement n'est pas disponible</button>
    <?php endif; ?>
    </div>
</div>

<section aria-labelledby="titre-historique">
    <h2 id="titre-historique" class="h5 mb-3">Historique des prêts</h2>
    <ul class="list-group">
        <?php if(empty($historique)): ?>
            <li class="list-group-item">Aucun prêt enregistré pour cet équipement.</li>
        <?php else: ?>
            <?php foreach($historique as $pret): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue'] ?? 'Non précisé') ?>
                    </span>
                    <?php if ($pret['date_retour_effective'] === null): ?>
                        <a href=<?= url('/prets/'.(int) $pret['id'].'/retour') ?> class="btn btn-sm btn-outline-success ms-2">Retour</a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</section>
