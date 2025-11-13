<?php
session_start(); // Démarre la session pour récupérer les messages
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des citations</title>
</head>
<body>
    <h1>Gestion des citations</h1>

    <!-- Affichage des messages d'erreur ou de succès -->
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div id='successMessage'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']); // Effacer le message de la session
    }

    if (isset($_SESSION['error'])) {
        echo "<div id='errorMessage'>" . $_SESSION['error'] . "</div>";
        unset($_SESSION['error']); // Effacer le message d'erreur de la session
    }
    ?>

    <form action="ajoutcitation.php" method="POST">
        <label for="texte">Ajouter une nouvelle citation:</label>
        <textarea name="texte" id="texte" placeholder="Entrez la citation ici...N'oubliez pas le nom de l'auteur"></textarea>
        <button type="submit">Ajouter</button>
    </form>

    <h2>Citations déjà sur le site</h2>
    <?php
        require_once 'connexionbdd.php';
        $sql1 = "SELECT id, texte FROM citation";  // Inclure l'id pour pouvoir supprimer la citation

        $resultat = $conn->query($sql1);

        if ($resultat) {
            while ($row = $resultat->fetch_assoc()) {
                echo "<p>" . $row['texte'] . " 
                        <form action='supprimercitation.php' method='POST' style='display:inline;'>
                            <input type='hidden' name='id' value='" . $row['id'] . "' />
                            <button type='submit'>Supprimer</button>
                        </form>
                    </p>";
            }
        }
    ?>

    <script>
        // Fonction pour cacher le message après 3 secondes
        window.onload = function() {
            // Cacher le message de succès après 3 secondes
            const successMessage = document.getElementById('successMessage');
            if (successMessage) {
                setTimeout(function() {
                    successMessage.style.display = 'none';
                }, 3000); // 3000ms = 3 secondes
            }

            // Cacher le message d'erreur après 3 secondes
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) {
                setTimeout(function() {
                    errorMessage.style.display = 'none';
                }, 3000); // 3000ms = 3 secondes
            }
        }
    </script>

</body>
</html>
