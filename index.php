<?php
// index.php
session_start();
require_once 'config.php';
require_once 'models/user.php';
require_once 'models/questionnaire.php';

$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? '';

// --- ACTIONS (Logique métier sans affichage direct) ---

// Déconnexion
if ($action == 'logout') {
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

// Gestion de l'inscription (POST)
if ($action == 'doRegister') {
    if (isset($_POST['pseudo'], $_POST['email'], $_POST['mdp'])) {
        $success = inscrireUtilisateur($_POST['pseudo'], $_POST['email'], $_POST['mdp'], $pdo);
        if ($success) {
            header('Location: index.php?page=login&success=1');
            exit;
        }
    }
}

// Gestion de la connexion (POST)
if ($page == 'login' && isset($_POST['email'], $_POST['mdp'])) {
    $user = verifierIdentifiants($_POST['email'], $_POST['mdp'], $pdo);
    if ($user) {
        $_SESSION['user'] = $user;
        header('Location: index.php?page=questionnaires');
        exit;
    } else {
        $erreur = "Identifiants incorrects.";
    }
}

// --- ROUTAGE (Affichage des vues) ---

if ($page == 'register') {
    include 'views/register.php';

} elseif ($page == 'questionnaires') {
    // SPRINT 2 : Lister les questionnaires 
    if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
    
    $questionnaires = getAllQuestionnaires($pdo); 
    include 'views/list_questionnaires.php';

} elseif ($page == 'voir_questionnaire') {
    // SPRINT 2 : Ouvrir un Questionnaire et parcourir son contenu 
    if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
    
    $id = $_GET['id'] ?? null;
    if ($id) {
        $questions = getQuestionsByQuestionnaire($id, $pdo);
        include 'views/voir_questionnaire.php';
    } else {
        header('Location: index.php?page=questionnaires');
    }

} else {
    // Page par défaut : Login
    include 'views/login.php';
}