<?php
session_start();
include 'connect.php';


if (isset($_POST['delete_account'])) {
    $id = $_SESSION['client']['id_client'];

 
    $stmt = $conn->prepare("DELETE FROM client WHERE id_client = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

   
    session_destroy();
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['client'])) {
    header("Location: login.php");
    exit();
}

$client = $_SESSION['client'];
$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $tel = $_POST['tel'];
    $email = $_POST['email'];

    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    try {
        // Password change logic
        if (!empty($old_password) || !empty($new_password) || !empty($confirm_password)) {
            if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
                $error = "Veuillez remplir tous les champs pour changer le mot de passe.";
            } elseif (!password_verify($old_password, $client['password'])) {
                $error = "Ancien mot de passe incorrect.";
            } elseif ($new_password !== $confirm_password) {
                $error = "Les nouveaux mots de passe ne correspondent pas.";
            } else {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $query = "UPDATE client SET nom = :nom, prenom = :prenom, adresse = :adresse, tel = :tel, email = :email, password = :password WHERE id_client = :id";
            }
        } else {
            $query = "UPDATE client SET nom = :nom, prenom = :prenom, adresse = :adresse, tel = :tel, email = :email WHERE id_client = :id";
        }

        if (!$error) {
            $update = $conn->prepare($query);
            $update->bindParam(':nom', $nom);
            $update->bindParam(':prenom', $prenom);
            $update->bindParam(':adresse', $adresse);
            $update->bindParam(':tel', $tel);
            $update->bindParam(':email', $email);
            if (isset($hashed)) {
                $update->bindParam(':password', $hashed);
            }
            $update->bindParam(':id', $client['id_client']);
            $update->execute();

            // Refresh session
            $stmt = $conn->prepare("SELECT * FROM client WHERE id_client = :id");
            $stmt->bindParam(':id', $client['id_client']);
            $stmt->execute();
            $_SESSION['client'] = $stmt->fetch(PDO::FETCH_ASSOC);

            $success = "Informations mises à jour avec succès.";
        }

    } catch (PDOException $e) {
        $error = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}
include 'session_check.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Compte</title>
    <link rel="stylesheet" href="account.css">
</head>
<body>

<div class="account-container">
    <h2>Mon Compte</h2>

    <?php if ($success): ?>
        <div class="msg success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Nom</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($_SESSION['client']['nom']) ?>" required>

        <label>Prénom</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($_SESSION['client']['prenom']) ?>" required>

        <label>Adresse</label>
        <textarea name="adresse" rows="3"><?= htmlspecialchars($_SESSION['client']['adresse']) ?></textarea>

        <label>Téléphone</label>
        <input type="tel" name="tel" value="<?= htmlspecialchars($_SESSION['client']['tel']) ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['client']['email']) ?>" required>

        <h4>Changer le mot de passe (facultatif)</h4>
        <label>Ancien mot de passe</label>
        <input type="password" name="old_password">

        <label>Nouveau mot de passe</label>
        <input type="password" name="new_password">

        <label>Confirmer le nouveau mot de passe</label>
        <input type="password" name="confirm_password">

        <input type="submit" value="Mettre à jour">
        <button type="submit" name="delete_account" class="delete-btn" onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')">
            Supprimer mon compte
        </button>
        <a href="index.php" class="back-home">← Retour à l’accueil</a>

    </form>
</div>

</body>
</html>
