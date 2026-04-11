<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="style/style.css" rel="stylesheet">
    <link href="style/login.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Connexion — Tirage Hadj</title>
</head>
<body class="auth-page">

    <!-- Fond avec image -->
    <div class="auth-bg"></div>

    <!-- Lien retour accueil -->
    <a href="index.php" class="back-link">← Retour à l'accueil</a>

    <!-- Conteneur principal -->
    <div class="auth-container">

        <!-- Côté gauche : décoratif -->
        <div class="auth-left">
            <div class="auth-left-content">
                <span class="auth-symbol">☪</span>
                <h2 class="auth-left-title">Tirage au Sort<br>Hadj</h2>
                <p class="auth-left-sub">Ministère des Affaires Religieuses et du Waqf</p>
                <div class="auth-divider"></div>
                <p class="auth-left-desc">
                    Connectez-vous à votre espace personnel pour gérer votre participation au tirage au sort.
                </p>
            </div>
        </div>

        <!-- Côté droit : formulaire -->
        <div class="auth-right">
            <div class="auth-form-box">
                <h1 class="auth-title">Connexion</h1>
                <p class="auth-subtitle">Accédez à votre espace personnel</p>

                <!-- Message d'erreur PHP (sera affiché si erreur) -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <!-- Formulaire -->
                <form action="traitement/login_traitement.php" method="POST" id="loginForm" novalidate>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="exemple@email.com"
                            autocomplete="email"
                            required
                        >
                        <span class="form-error" id="emailError"></span>
                    </div>

                    <!-- Mot de passe -->
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <div class="input-password-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Votre mot de passe"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword()">👁</button>
                        </div>
                        <span class="form-error" id="passwordError"></span>
                    </div>

                    <!-- Bouton connexion -->
                    <button type="submit" class="btn-submit">Se connecter</button>

                </form>

                <!-- Lien vers inscription -->
                <p class="auth-switch">
                    Pas encore de compte ?
                    <a href="register.php">Créer un compte</a>
                </p>

            </div>
        </div>

    </div>

    <script src="js/validation.js"></script>
    <script>
        // Afficher/cacher le mot de passe
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // Validation côté client
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            let valid = true;

            // Reset erreurs
            document.getElementById('emailError').textContent = '';
            document.getElementById('passwordError').textContent = '';

            const email    = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();

            // Validation email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === '') {
                document.getElementById('emailError').textContent = 'L\'email est obligatoire.';
                valid = false;
            } else if (!emailRegex.test(email)) {
                document.getElementById('emailError').textContent = 'Format d\'email invalide.';
                valid = false;
            }

            // Validation mot de passe
            if (password === '') {
                document.getElementById('passwordError').textContent = 'Le mot de passe est obligatoire.';
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    </script>

</body>
</html>