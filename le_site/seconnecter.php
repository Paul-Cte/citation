<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/seconnecter.css">
</head>
<body>
    <div id="btn-retour-accueil">
        <li><a href="index.html"><img src="../image/btn-retour-black" alt="">Accueil</a></li>
    </div>
    
    <main>  
        <form action="connexionadmin.php" method="POST" >
            <h1>Se connecter</h1>
            <ul>
                <?php
                session_start();
                // Vérifier si un message d'erreur est enregistré dans la session
                if (isset($_SESSION['error'])) {
                // Récupérer et afficher le message d'erreur
                echo "<p>" . $_SESSION['error'] . "</p>";
                // Effacer l'erreur après l'affichage
                unset($_SESSION['error']);  
                }
                ?>
                <li>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </li>

                <li>
                    <label for="mdp">Mot de passe:</label>
                    <input type="password" id="mdp" name="mdp" required>
                </li>
            </ul>
            <div>
                <button type="submit">Se connecter</button>
            </div>
        </form>
    </main>  
    
</body>
</html>