<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 8 - Formulaire Email</title>
</head>
<body>
    <h1>Entrez votre email</h1>
    <form action="traitement_email.php" method="POST">
        <label for="email">Votre email :</label>
        <input type="email" id="email" name="email" placeholder="exemple@mail.com">
        <button type="submit">Envoyer</button>
    </form>

    <?php
    // Exercice 8 : Traitement du formulaire POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        echo "<p>Votre adresse email est : <strong>$email</strong></p>";
    }
    ?>
</body>
</html>