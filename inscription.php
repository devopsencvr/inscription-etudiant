<?php
session_start();
include 'db.php';

$message = '';
$alertClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_STRING);
    $prenom = filter_input(INPUT_POST, 'prenom', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if ($nom && $prenom && $email) {
        $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->rowCount() > 0) {
            $message = "Cet email est déjà utilisé.";
            $alertClass = "alert-warning";
        } else {
            $stmt = $pdo->prepare("INSERT INTO etudiants(nom, prenom, email, date_inscription) VALUES(:nom, :prenom, :email, NOW())");
            $stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'email' => $email]);
            $message = "Inscription réussie !";
            $alertClass = "alert-success";
        }
    } else {
        $message = "Veuillez remplir correctement tous les champs.";
        $alertClass = "alert-danger";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Étudiant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Formulaire d'inscription</h4>
                </div>
                <div class="card-body">
                    <?php if($message): ?>
                        <div class="alert <?= $alertClass ?>"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nom :</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prénom :</label>
                            <input type="text" name="prenom" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email :</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <a href="liste.php" class="btn btn-outline-secondary btn-sm">Voir la liste des étudiants</a>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
