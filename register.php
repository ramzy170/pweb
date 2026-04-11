<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="style/style.css" rel="stylesheet">
    <link href="style/register.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Créer un compte — Tirage Hadj</title>
</head>
<body class="auth-page">

    <!-- Lien retour -->
    <a href="index.php" class="back-link">← Retour à l'accueil</a>

    <div class="register-container">

        <!-- En-tête -->
        <div class="register-header">
            <span class="auth-symbol">☪</span>
            <h1 class="auth-title">Créer un compte</h1>
            <p class="auth-subtitle">Remplissez le formulaire ci-dessous pour vous inscrire</p>
        </div>

        <!-- Message erreur/succès PHP -->
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form action="traitement/register_traitement.php" method="POST" id="registerForm" novalidate>

            <!-- ===== SECTION 1 : Identité ===== -->
            <div class="form-section">
                <h3 class="form-section-title">👤 Identité</h3>
                <div class="form-grid">

                    <div class="form-group">
                        <label for="nom">Nom <span class="required">*</span></label>
                        <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
                        <span class="form-error" id="nomError"></span>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom <span class="required">*</span></label>
                        <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>
                        <span class="form-error" id="prenomError"></span>
                    </div>

                    <div class="form-group">
                        <label for="prenom_pere">Prénom du père <span class="required">*</span></label>
                        <input type="text" id="prenom_pere" name="prenom_pere" placeholder="Prénom du père" required>
                        <span class="form-error" id="prenomPereError"></span>
                    </div>

                    <div class="form-group">
                        <label for="prenom_grandpere">Prénom du grand-père <span class="required">*</span></label>
                        <input type="text" id="prenom_grandpere" name="prenom_grandpere" placeholder="Prénom du grand-père" required>
                        <span class="form-error" id="prenomGrandpereError"></span>
                    </div>

                    <div class="form-group full-width">
                        <label for="nom_mere">Nom et prénom de la mère <span class="required">*</span></label>
                        <input type="text" id="nom_mere" name="nom_mere" placeholder="Nom et prénom de la mère" required>
                        <span class="form-error" id="nomMereError"></span>
                    </div>

                </div>
            </div>

            <!-- ===== SECTION 2 : Informations personnelles ===== -->
            <div class="form-section">
                <h3 class="form-section-title">🪪 Informations personnelles</h3>
                <div class="form-grid">

                    <div class="form-group">
                        <label for="nin">Numéro d'identification national (NIN) <span class="required">*</span></label>
                        <input type="text" id="nin" name="nin" placeholder="Ex: 123456789012345678" maxlength="18" required>
                        <span class="form-error" id="ninError"></span>
                    </div>

                    <div class="form-group">
                        <label for="date_naissance">Date de naissance <span class="required">*</span></label>
                        <input type="date" id="date_naissance" name="date_naissance" required>
                        <span class="form-error" id="dateNaissanceError"></span>
                    </div>

                </div>
            </div>

            <!-- ===== SECTION 3 : Coordonnées ===== -->
            <div class="form-section">
                <h3 class="form-section-title">📍 Coordonnées</h3>
                <div class="form-grid">

                    <div class="form-group full-width">
                        <label for="adresse">Adresse <span class="required">*</span></label>
                        <input type="text" id="adresse" name="adresse" placeholder="Votre adresse complète" required>
                        <span class="form-error" id="adresseError"></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Adresse email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
                        <span class="form-error" id="emailError"></span>
                    </div>

                    <div class="form-group">
                        <label for="telephone">Numéro de téléphone <span class="required">*</span></label>
                        <input type="tel" id="telephone" name="telephone" placeholder="Ex: 0555123456" required>
                        <span class="form-error" id="telephoneError"></span>
                    </div>

                </div>
            </div>

            <!-- ===== SECTION 4 : Mot de passe ===== -->
            <div class="form-section">
                <h3 class="form-section-title">🔒 Sécurité</h3>
                <div class="form-grid">

                    <div class="form-group">
                        <label for="password">Mot de passe <span class="required">*</span></label>
                        <div class="input-password-wrap">
                            <input type="password" id="password" name="password" placeholder="Minimum 8 caractères" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">👁</button>
                        </div>
                        <span class="form-error" id="passwordError"></span>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirmer le mot de passe <span class="required">*</span></label>
                        <div class="input-password-wrap">
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Répétez votre mot de passe" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁</button>
                        </div>
                        <span class="form-error" id="confirmPasswordError"></span>
                    </div>

                </div>
            </div>

            <!-- Bouton submit -->
            <button type="submit" class="btn-submit">Créer mon compte</button>

        </form>

        <!-- Lien vers login -->
        <p class="auth-switch">
            Déjà un compte ?
            <a href="login.php">Se connecter</a>
        </p>

    </div>

    <script>
        // Afficher/cacher mot de passe
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // ===== VALIDATION CÔTÉ CLIENT =====
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            let valid = true;

            // Reset tous les messages d'erreur
            document.querySelectorAll('.form-error').forEach(el => el.textContent = '');

            const nom              = document.getElementById('nom').value.trim();
            const prenom           = document.getElementById('prenom').value.trim();
            const prenomPere       = document.getElementById('prenom_pere').value.trim();
            const prenomGrandpere  = document.getElementById('prenom_grandpere').value.trim();
            const nomMere          = document.getElementById('nom_mere').value.trim();
            const nin              = document.getElementById('nin').value.trim();
            const dateNaissance    = document.getElementById('date_naissance').value;
            const adresse          = document.getElementById('adresse').value.trim();
            const email            = document.getElementById('email').value.trim();
            const telephone        = document.getElementById('telephone').value.trim();
            const password         = document.getElementById('password').value;
            const confirmPassword  = document.getElementById('confirm_password').value;

            // Regex
            const emailRegex     = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const telephoneRegex = /^(0)(5|6|7)[0-9]{8}$/;
            const ninRegex       = /^[0-9]{18}$/;
            const nomRegex       = /^[a-zA-ZÀ-ÿ\s\-']{2,}$/;

            // Nom
            if (nom === '') {
                document.getElementById('nomError').textContent = 'Le nom est obligatoire.';
                valid = false;
            } else if (!nomRegex.test(nom)) {
                document.getElementById('nomError').textContent = 'Le nom ne doit contenir que des lettres.';
                valid = false;
            }

            // Prénom
            if (prenom === '') {
                document.getElementById('prenomError').textContent = 'Le prénom est obligatoire.';
                valid = false;
            } else if (!nomRegex.test(prenom)) {
                document.getElementById('prenomError').textContent = 'Le prénom ne doit contenir que des lettres.';
                valid = false;
            }

            // Prénom père
            if (prenomPere === '') {
                document.getElementById('prenomPereError').textContent = 'Le prénom du père est obligatoire.';
                valid = false;
            } else if (!nomRegex.test(prenomPere)) {
                document.getElementById('prenomPereError').textContent = 'Lettres uniquement.';
                valid = false;
            }

            // Prénom grand-père
            if (prenomGrandpere === '') {
                document.getElementById('prenomGrandpereError').textContent = 'Le prénom du grand-père est obligatoire.';
                valid = false;
            } else if (!nomRegex.test(prenomGrandpere)) {
                document.getElementById('prenomGrandpereError').textContent = 'Lettres uniquement.';
                valid = false;
            }

            // Nom mère
            if (nomMere === '') {
                document.getElementById('nomMereError').textContent = 'Le nom et prénom de la mère sont obligatoires.';
                valid = false;
            }

            // NIN
            if (nin === '') {
                document.getElementById('ninError').textContent = 'Le NIN est obligatoire.';
                valid = false;
            } else if (!ninRegex.test(nin)) {
                document.getElementById('ninError').textContent = 'Le NIN doit contenir exactement 18 chiffres.';
                valid = false;
            }

            // Date de naissance
            if (dateNaissance === '') {
                document.getElementById('dateNaissanceError').textContent = 'La date de naissance est obligatoire.';
                valid = false;
            } else {
                const aujourd_hui = new Date();
                const naissance   = new Date(dateNaissance);
                let age = aujourd_hui.getFullYear() - naissance.getFullYear();
                const m = aujourd_hui.getMonth() - naissance.getMonth();
                if (m < 0 || (m === 0 && aujourd_hui.getDate() < naissance.getDate())) age--;
                if (age < 18) {
                    document.getElementById('dateNaissanceError').textContent = 'Vous devez avoir au moins 18 ans.';
                    valid = false;
                }
            }

            // Adresse
            if (adresse === '') {
                document.getElementById('adresseError').textContent = 'L\'adresse est obligatoire.';
                valid = false;
            }

            // Email
            if (email === '') {
                document.getElementById('emailError').textContent = 'L\'email est obligatoire.';
                valid = false;
            } else if (!emailRegex.test(email)) {
                document.getElementById('emailError').textContent = 'Format d\'email invalide.';
                valid = false;
            }

            // Téléphone
            if (telephone === '') {
                document.getElementById('telephoneError').textContent = 'Le téléphone est obligatoire.';
                valid = false;
            } else if (!telephoneRegex.test(telephone)) {
                document.getElementById('telephoneError').textContent = 'Format invalide. Ex: 0555123456';
                valid = false;
            }

            // Mot de passe
            if (password === '') {
                document.getElementById('passwordError').textContent = 'Le mot de passe est obligatoire.';
                valid = false;
            } else if (password.length < 8) {
                document.getElementById('passwordError').textContent = 'Minimum 8 caractères.';
                valid = false;
            }

            // Confirmation mot de passe
            if (confirmPassword === '') {
                document.getElementById('confirmPasswordError').textContent = 'Veuillez confirmer votre mot de passe.';
                valid = false;
            } else if (password !== confirmPassword) {
                document.getElementById('confirmPasswordError').textContent = 'Les mots de passe ne correspondent pas.';
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    </script>

</body>
</html>