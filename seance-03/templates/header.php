
 <?php
    $current_path = chemin_courant();
 ?>
 <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Prêt Matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?= $current_path === '/' ? 'active' : '' ?>" href=<?= url('/') ?> >Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $current_path === '/equipements' ? 'active' : '' ?>" href=<?= url('/equipements') ?>>Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $current_path === '/prets/nouveau' ? 'active' : '' ?>"  href=<?= url('/prets/nouveau') ?>>Nouveau prêt</a>
                        </li>
                    </ul>
                    <button
                        type="button"
                        id="theme-toggle"
                        class="btn btn-outline-secondary ms-auto btn-sm ms-md-2 mt-2 mt-md-0"
                        aria-pressed="false"
                    >
                        Mode sombre
                    </button>
                </div>
            </div>
        </nav>
    </header>