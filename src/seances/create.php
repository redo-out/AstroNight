<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/_validation.php';

$errors = [];
$old = [
    'titre' => '', 'description' => '', 'date_seance' => '',
    'capacite' => '', 'prix' => '', 'niveau' => 'debutant', 'age_minimum' => '0',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupération et nettoyage
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    // 2. Validation
    $errors = validerSeance($old);

    // 3. Insertion si aucune erreur
    if (empty($errors)) {
        $sql = 'INSERT INTO seances (titre, description, date_seance, capacite, prix, niveau, age_minimum)
                VALUES (:titre, :description, :date_seance, :capacite, :prix, :niveau, :age_minimum)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $old['titre'],
            ':description' => $old['description'],
            ':date_seance' => date('Y-m-d H:i:s', strtotime($old['date_seance'])),
            ':capacite'    => (int) $old['capacite'],
            ':prix'        => (float) $old['prix'],
            ':niveau'      => $old['niveau'],
            ':age_minimum' => (int) $old['age_minimum'],
        ]);

        $_SESSION['flash'] = 'La séance a été ajoutée avec succès.';
        header('Location: index.php');
        exit;
    }
}

$libelleBouton = 'Enregistrer';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une séance - AstroNight</title>
</head>
<body>
    <h1>Ajouter une séance</h1>
    <?php require __DIR__ . '/_form.php'; ?>
</body>
</html>

