<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$isAdmin = ($_SESSION['profil'] === 'admin');

// ================== Déconnexion ==================
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// ================== TACHES ==================
// Ajouter tâche
if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];
    $user_id = $_SESSION['id'];

    $stmt = $connexion->prepare("INSERT INTO taches (nomTaches, descp, statu, user_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $description, $statut, $user_id]);
    header("Location: index.php");
    exit();
}

// Supprimer tâche
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];

    
    if ($isAdmin) {
        $stmt = $connexion->prepare("DELETE FROM taches WHERE id=?");
        $stmt->execute([$id]);
    } else {
        $stmt = $connexion->prepare("DELETE FROM taches WHERE id=? AND user_id=?");
        $stmt->execute([$id, $_SESSION['id']]);
    }
    header("Location: index.php");
    exit();
}

// ================== UTILISATEURS (ADMIN) ==================
if ($isAdmin) {

    
    if (isset($_POST['add_user'])) {
        $prenom = $_POST['prenom'];
        $nom = $_POST['nom'];
        $login = $_POST['login'];
        $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
        $profil = $_POST['profil'];

        $stmt = $connexion->prepare("INSERT INTO utilisateurs (prenom, nom, login, mdp, profil) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$prenom, $nom, $login, $mdp, $profil]);
        header("Location: index.php");
        exit();
    }

    // Supprimer utilisateur
    if (isset($_GET['delete_user'])) {
        $id = $_GET['delete_user'];

        // Ne pas permettre à l'admin de se supprimer lui-même
        if ($id != $_SESSION['id']) {
            $stmt = $connexion->prepare("DELETE FROM utilisateurs WHERE id=?");
            $stmt->execute([$id]);
        }
        header("Location: index.php");
        exit();
    }

    if (isset($_POST['edit_user'])) {
        $id = $_POST['id'];
        $prenom = $_POST['prenom'];
        $nom = $_POST['nom'];
        $login = $_POST['login'];
        $profil = $_POST['profil'];

        $sql = "UPDATE utilisateurs SET prenom=?, nom=?, login=?, profil=?";
        $params = [$prenom, $nom, $login, $profil];

    
        if (!empty($_POST['mdp'])) {
            $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
            $sql .= ", mdp=?";
            $params[] = $mdp;
        }

        $sql .= " WHERE id=?";
        $params[] = $id;

        $stmt = $connexion->prepare($sql);
        $stmt->execute($params);

        header("Location: index.php");
        exit();
    }
}
