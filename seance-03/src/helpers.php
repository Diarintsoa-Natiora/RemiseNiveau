<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function erreur(int $code, array $erreurs): void
{
    http_response_code($code);
    ob_start();
    require __DIR__ . '/../templates/erreur.php';
    $content = ob_get_clean();
    require __DIR__ . '/../templates/layout.php';
}

function classe_etat(string $etat): string {
    return match ($etat) {
        'Disponible' => 'success',
        'En panne' => 'danger',
        'Prêté' => 'warning',
        default => 'success',
    };
}

function url(string $path = ''){
    return BASE_URL . '/' . ltrim($path, '/');
}

function vue($gabarit, $donnees, $title){
    
    extract($donnees);

    ob_start();

    require __DIR__ . '/../templates/' . $gabarit . '.php';
    
    $content = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}

function rediriger(string $path = ''){
    header('Location: ' . url($path));
    exit;
}