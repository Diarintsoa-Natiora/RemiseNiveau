<?php 
  require __DIR__ . '/db.php';

 function action_accueil() {
      vue('accueil', ['titre' => 'Accueil'], 'Accueil');
 }

 function action_liste() {
    $search = trim($_GET['q'] ?? '');
    $pdo = connecter();
    if($search !== '') {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
        $stmt->execute(["%$search%"]);
        $equipements = $stmt->fetchAll();

    } else {
       $stmt = $pdo->query('SELECT * FROM equipements  ORDER BY reference');
       $equipements = $stmt->fetchAll();
    }
    $message = $_GET['message'] ?? '';

    vue('liste', ['equipements' => $equipements, 'message' => $message, 'search' => $search], 'Liste des équipements');
 }

 function action_detail(int $id) {
   $pdo = connecter();

    if (!isset($id)) {
        erreur(400, ['Équipement non spécifié.']);
    }

    $equipementId = $id;
    $equipement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $equipement->execute([$equipementId]);
    $equipement = $equipement->fetch();

    if (!$equipement) {
        erreur(404, ['Équipement introuvable.']);
        exit;
    }

    $historique = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $historique->execute([$equipementId]);
    $historique = $historique->fetchAll();

    vue('detail', ['equipement' => $equipement, 'historique' => $historique], 'Détail de l\'équipement');
 }

 function action_formulaire() {
    $pdo = connecter();
    $message ='';
    $erreurs = [];
    $equipements = $pdo->query("SELECT * FROM equipements where etat = 'Disponible' ORDER BY reference")->fetchAll() ;
    $equipementSelectionne = $_GET['equipement'] ?? '';
    
    vue('formulaire', ['titre' => 'Nouveau prêt','equipements' => $equipements,'message' => $message, 'erreurs' => $erreurs, 'equipementSelectionne' => $equipementSelectionne], 'Nouveau prêt');
 }

 function action_enregistrer() {
    $pdo = connecter();
    $message ='';
    $erreurs = [];

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement = $_POST['equipement'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

        $equipementSelectionne = $equipement ;

        if (empty($emprunteur)) {
            $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Une adresse e-mail valide est obligatoire.';
        }

        if (empty($date_sortie) || empty($date_retour)) {
            $erreurs[] = 'Les deux dates (sortie et retour prévu) sont obligatoires.';
        } elseif ($date_retour < $date_sortie) {
            $erreurs[] = 'La date de retour prévu ne peut pas être antérieure à la date de sortie.';
        }

        if (empty($equipement)) {
            $erreurs[] = 'Veuillez sélectionner un équipement.';
        } else {
            $check = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
            $check->execute([$equipement]);
            
            if (!$check->fetch()) {
                $erreurs[] = 'L\'équipement sélectionné n\'est pas disponible.';
            }
        }

        if (empty($erreurs)) {
            try {
                $pdo->beginTransaction();
            
                $stmt = $pdo->prepare(
                    'INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) 
                    VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques]);

                $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")->execute([$equipement]);

                $message = 'Prêt enregistré avec succès !';
                $pdo->commit();
                definir_flash($message);

                rediriger('/equipements/' . urlencode($equipement));
                exit;
            } catch (PDOException $e) {
                $erreurs[] = 'Une erreur s\'est produite lors de la transaction.';
            }
        } else{
            $equipements = $pdo->query("SELECT * FROM equipements where etat = 'Disponible' ORDER BY reference")->fetchAll() ;
            vue('formulaire', ['titre' => 'Nouveau prêt','equipements' => $equipements,'message' => $message, 'erreurs' => $erreurs, 'equipementSelectionne' => $equipementSelectionne], 'Nouveau prêt');
        }
 }

 function action_retour_formulaire(){
    $pdo = connecter();
    $message ='';
    $erreurs = [];
    
    $id = $_POST['id'] ?? '';
    $date_retour_effective = $_POST['date_retour_effective'] ?? '';
    $equipement_id = $_POST['equipement'] ?? '';

    $prets = $pdo->prepare("SELECT * FROM prets WHERE id = ? and date_retour_effective IS NULL");
    $prets->execute([$id]);
    $pret = $prets->fetch();

    if(!$pret) {
        erreur(404, ['Prêt introuvable ou déjà retourné.']);
        exit;
    }

    if (empty($date_retour_effective)) {
        $erreurs[] = 'La date de retour effectif est obligatoire.';
    } elseif ($date_retour_effective < $pret['date_sortie']) {
        $erreurs[] = 'La date de retour effectif ne peut pas être antérieure à la date de sortie.';
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();
            
            $stmt =$pdo->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL");
            $stmt->execute([$date_retour_effective, $id]);

            $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")->execute([$equipement_id]);

            $message = 'Retour de prêt enregistré avec succès !';
            $pdo->commit();

            definir_flash($message);

            rediriger('/equipements/' . urlencode($equipement_id));

            exit;
        } catch (PDOException $e) {
            $erreurs[] = 'Une erreur s\'est produite lors de la transaction.';
        }
    }
    vue('retour', ['titre' => 'Retour d\'un prêt','pret' => $pret,'message' => $message, 'erreurs' => $erreurs], 'Retour d\'un prêt');
 }

 function action_retour(int $pretId) {
    $pdo = connecter();
    $message ='';
    $erreurs = [];
  
    $id = $pretId;
    $pret = $pdo->prepare("SELECT * FROM prets where id = ? ");
    $pret->execute([$id]);
    $pret = $pret->fetch();

    if (!$pret) {
        erreur(404, ['Prêt introuvable.']);
        exit;
    }
    
    vue('retour', ['titre' => 'Retour d\'un prêt','pret' => $pret,'message' => $message, 'erreurs' => $erreurs], 'Retour d\'un prêt');
 }

 
