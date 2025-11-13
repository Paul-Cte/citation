<?php
session_start(); // Démarre la session pour utiliser les variables de session

require_once 'connexionbdd.php'; // Connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $citation = trim($_POST['texte']); // Récupère et nettoie la citation

    if (!empty($citation)) {
        $sql1 = "INSERT INTO CITATION (texte) VALUES (?)";
        $stmt = $conn->prepare($sql1); // Prépare la requête SQL

        if ($stmt) {
            $stmt->bind_param("s", $citation); // Lie le paramètre

            if ($stmt->execute()) {
                $_SESSION['message'] = "Citation ajoutée avec succès."; // Message de succès
                header('Location: pageadmin.php'); // Redirige vers la page avec les citations
                exit();
            } else {
                $_SESSION['error'] = "Erreur lors de l'ajout de la citation : " . $stmt->error; // Message d'erreur
            }

            $stmt->close(); // Ferme la requête préparée
        } else {
            $_SESSION['error'] = "Erreur lors de la préparation de la requête : " . $conn->error; // Message d'erreur
        }
    } else {
        $_SESSION['error'] = "Le champ de la citation est vide. Veuillez le remplir."; // Message si le champ est vide
    }

    // Redirige à la même page pour afficher l'erreur
    header('Location: pageadmin.php');
    exit();
}
