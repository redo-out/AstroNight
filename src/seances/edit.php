<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/_validation.php';

// 1. Récupérer et vérifier l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// 2. Charger la séance existante
$stmt = $pdo->prepare('SELECT * FROM seances WHERE id = :id');
$stmt->execute([':id' => $id]);
$seance = $stmt->fetch();

if (!$seance) {
    $_SESSION['flash'] = 'Séance introuvable.';
    header('Location: index.php');
    exit;
}

$errors = [];
// Valeurs initiales du formulaire = valeurs en base
$old = [
    'titre'       => $seance['titre'],
    'description' => $seance['description'],
    'date_seance' => date('Y-m-d\TH:i', strtotime($seance['date_seance'])),
    'capacite'    => (string) $seance['capacite'],
    'prix'        => (string) $seance['prix'],
    'niveau'      => $seance['niveau'],
    'age_minimum' => (string) $seance['age_minimum'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    $errors = validerSeance($old);

    if (empty($errors)) {
        $sql = 'UPDATE seances
                SET titre = :titre, description = :description, date_seance = :date_seance,
                    capacite = :capacite, prix = :prix, niveau = :niveau, age_minimum = :age_minimum
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $old['titre'],
            ':description' => $old['description'],
            ':date_seance' => date('Y-m-d H:i:s', strtotime($old['date_seance'])),
            ':capacite'    => (int) $old['capacite'],
            ':prix'        => (float) $old['prix'],
            ':niveau'      => $old['niveau'],
            ':age_minimum' => (int) $old['age_minimum'],
            ':id'          => $id,
        ]);

        $_SESSION['flash'] = 'La séance a été modifiée avec succès.';
        header('Location: index.php');
        exit;
    }
}

$libelleBouton = 'Mettre à jour';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une séance - AstroNight</title>
</head>
<body>
 <h1>Modifier une séance</h1>
    <?php require __DIR__ . '/_form.php'; ?>
</body>
</html>
