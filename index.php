<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$isAdmin = ($_SESSION['profil'] === 'admin');

/* ================= DÉCONNEXION ================= */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

/* ================= AJOUT TÂCHE ================= */
if (isset($_POST['ajouter_tache'])) {
    $stmt = $connexion->prepare(
        "INSERT INTO taches (nomTaches, descp, statu, user_id)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['nom'],
        $_POST['description'],
        $_POST['statut'],
        $_SESSION['id']
    ]);
    header("Location: index.php");
    exit();
}

/* ================= MODIFIER TÂCHE ================= */
if (isset($_POST['modifier_tache'])) {
    if ($isAdmin) {
        $stmt = $connexion->prepare(
            "UPDATE taches SET nomTaches=?, descp=?, statu=? WHERE id=?"
        );
        $stmt->execute([
            $_POST['nom'],
            $_POST['description'],
            $_POST['statut'],
            $_POST['id']
        ]);
    } else {
        $stmt = $connexion->prepare(
            "UPDATE taches 
             SET nomTaches=?, descp=?, statu=? 
             WHERE id=? AND user_id=?"
        );
        $stmt->execute([
            $_POST['nom'],
            $_POST['description'],
            $_POST['statut'],
            $_POST['id'],
            $_SESSION['id']
        ]);
    }
    header("Location: index.php");
    exit();
}

/* ================= SUPPRIMER TÂCHE ================= */
if (isset($_GET['supprimer_tache'])) {
    if ($isAdmin) {
        $stmt = $connexion->prepare("DELETE FROM taches WHERE id=?");
        $stmt->execute([$_GET['supprimer_tache']]);
    } else {
        $stmt = $connexion->prepare(
            "DELETE FROM taches WHERE id=? AND user_id=?"
        );
        $stmt->execute([
            $_GET['supprimer_tache'],
            $_SESSION['id']
        ]);
    }
    header("Location: index.php");
    exit();
}

/* ================= UTILISATEURS (ADMIN) ================= */
if ($isAdmin && isset($_POST['add_user'])) {
    $stmt = $connexion->prepare(
        "INSERT INTO utilisateurs (prenom, nom, login, mdp, profil)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['prenom'],
        $_POST['nom'],
        $_POST['login'],
        sha1($_POST['mdp']),
        $_POST['profil']
    ]);
    header("Location: index.php");
    exit();
}

if ($isAdmin && isset($_GET['delete_user'])) {
    if ($_GET['delete_user'] != $_SESSION['id']) {
        $stmt = $connexion->prepare(
            "DELETE FROM utilisateurs WHERE id=?"
        );
        $stmt->execute([$_GET['delete_user']]);
    }
    header("Location: index.php");
    exit();
}

/* ================= AFFICHAGE TÂCHES ================= */
if ($isAdmin) {
    $taches = $connexion->query(
        "SELECT t.*, u.prenom 
         FROM taches t 
         JOIN utilisateurs u ON t.user_id=u.id"
    )->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $connexion->prepare(
        "SELECT * FROM taches WHERE user_id=?"
    );
    $stmt->execute([$_SESSION['id']]);
    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ================= AFFICHAGE USERS (ADMIN) ================= */
if ($isAdmin) {
    $users = $connexion->query(
        "SELECT * FROM utilisateurs"
    )->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des tâches</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h4>Bienvenue <?= $_SESSION['prenom'] ?> (<?= $_SESSION['profil'] ?>)</h4>
<a href="?logout=1" class="btn btn-danger btn-sm">Déconnexion</a>

<hr>
<h5>Mes tâches</h5>

<form method="POST" class="row g-2 mb-3">
    <input class="form-control col" name="nom" placeholder="Nom" required>
    <input class="form-control col" name="description" placeholder="Description" required>
    <select class="form-control col" name="statut">
        <option>en cours</option>
        <option>terminé</option>
    </select>
    <button name="ajouter_tache" class="btn btn-success col">Ajouter</button>
</form>

<table class="table table-bordered">
<tr>
    <th>Nom</th><th>Description</th><th>Statut</th>
    <?php if ($isAdmin): ?><th>User</th><?php endif; ?>
    <th>Actions</th>
</tr>
<?php foreach ($taches as $t): ?>
<tr>
    <td><?= $t['nomTaches'] ?></td>
    <td><?= $t['descp'] ?></td>
    <td><?= $t['statu'] ?></td>
    <?php if ($isAdmin): ?><td><?= $t['prenom'] ?></td><?php endif; ?>
    <td>
        <a href="?supprimer_tache=<?= $t['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php if ($isAdmin): ?>
<hr>
<h5>Gestion utilisateurs</h5>

<form method="POST" class="row g-2 mb-3">
    <input class="form-control col" name="prenom" placeholder="Prénom" required>
    <input class="form-control col" name="nom" placeholder="Nom" required>
    <input class="form-control col" name="login" placeholder="Login" required>
    <input class="form-control col" type="password" name="mdp" placeholder="Mot de passe" required>
    <select class="form-control col" name="profil">
        <option>user</option>
        <option>admin</option>
    </select>
    <button name="add_user" class="btn btn-primary col">Ajouter</button>
</form>

<table class="table table-bordered">
<tr><th>Prénom</th><th>Nom</th><th>Login</th><th>Profil</th><th>Action</th></tr>
<?php foreach ($users as $u): ?>
<tr>
<td><?= $u['prenom'] ?></td>
<td><?= $u['nom'] ?></td>
<td><?= $u['login'] ?></td>
<td><?= $u['profil'] ?></td>
<td>
<?php if ($u['id'] != $_SESSION['id']): ?>
<a href="?delete_user=<?= $u['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

</body>
</html>
