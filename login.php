<?php
session_start();
require_once("db.php");

if (isset($_POST['connexion'])) {
    $login = $_POST['login'];
    $mdp = sha1($_POST['mdp']); // SHA1

    $stmt = $connexion->prepare(
        "SELECT * FROM utilisateurs WHERE login=? AND mdp=?"
    );
    $stmt->execute([$login, $mdp]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['profil'] = $user['profil'];
        header("Location: index.php");
        exit();
    } else {
        $erreur = "Login ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Connexion</h3>
<?php if (!empty($erreur)): ?>
<p class="text-danger"><?= $erreur ?></p>
<?php endif; ?>

<form method="POST">
    <input class="form-control mb-2" name="login" placeholder="Login" required>
    <input class="form-control mb-2" type="password" name="mdp" placeholder="Mot de passe" required>
    <button name="connexion" class="btn btn-primary">Connexion</button>
</form>

</body>
</html>
