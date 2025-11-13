<?php
session_start(); // Démarre la session pour récupérer les messages

require_once 'connexionbdd.php'; // Connexion à la base de données

// Vérifie si l'id de la citation est passé
if (isset($_POST['id'])) {
    $id = intval($_POST['id']);  // Récupère et sécurise l'id

    // Requête pour supprimer la citation de la base de données
    $sql = "DELETE FROM citation WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id); // Lie l'id en tant qu'entier
        if ($stmt->execute()) {
            $_SESSION['message'] = "Citation supprimée avec succès."; // Message de succès
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression de la citation."; // Message d'erreur
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Erreur lors de la préparation de la requête."; // Message d'erreur
    }
}

// Redirige l'utilisateur vers la page admin
header('Location: pageadmin.php');
exit();
