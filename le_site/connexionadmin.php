<?php
session_start();  // Démarrer la session pour utiliser $_SESSION

require_once 'connexionbdd.php';  // Connexion à la base de données

// Récupération des valeurs soumises par l'utilisateur via POST
$emailsoumis = $_POST['email'];
$mdpsoumis = $_POST['mdp'];

// Requête pour récupérer tous les utilisateurs (email et mdp)
$sql = "SELECT email, mdp FROM admin";  // Récupère l'email et le mot de passe pour tous les admins

// Exécution de la requête
$result = $conn->query($sql);

// Vérification si la requête a retourné des résultats
if ($result) {
    $is_valid_user = false;  // Flag pour savoir si un utilisateur valide est trouvé

    // Parcourir chaque ligne du résultat
    while ($row = $result->fetch_assoc()) {
        // Vérification si l'email et le mot de passe soumis correspondent à l'un des utilisateurs
        if ($row['email'] == $emailsoumis && $row['mdp'] == $mdpsoumis) {
            // Si les informations sont correctes, rediriger vers la page admin
            header('Location: pageadmin.php');
            exit;  // Arrêter l'exécution du script après la redirection
        }
    }
    
    // Si aucun utilisateur valide n'est trouvé
    if (!$is_valid_user) {
        // Enregistrer un message d'erreur dans la session
        $_SESSION['error'] = 'Email ou mot de passe invalide.';
        header('Location: seconnecter.php');
        exit;  // Arrêter l'exécution après la redirection
    }

} else {
    // En cas d'erreur dans l'exécution de la requête SQL
    $_SESSION['error'] = 'Erreur lors de la connexion à la base de données.';
    header('Location: seconnecter.php');
    exit;
}
?>

