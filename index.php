<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="style/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Tirage au Sort - Hadj</title>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <div class="nav-logo">
            <span class="logo-icon">☪</span>
            <span class="logo-text">Tirage Hadj</span>
        </div>
        <div class="nav-links">
            <a href="#modalites">Modalités</a>
            <a href="#regles">Règles</a>
            <a href="#resultats">Résultats</a>
            <a href="login.php" class="btn-nav-login">Connexion</a>
            <a href="register.php" class="btn-nav-register">Créer un compte</a>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <header class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Plateforme de Tirage au Sort</h1>
            <p class="hero-subtitle">Système officiel de sélection pour le pèlerinage du Hadj</p>
            <p class="hero-desc">
                Bienvenue sur la plateforme officielle de tirage au sort pour le Hadj,
                gérée par le Ministère des Affaires Religieuses et du Waqf.
                Inscrivez-vous, suivez les résultats et recevez vos notifications en toute transparence.
            </p>
            <div class="hero-btns">
                <a href="register.php" class="btn-primary">S'inscrire maintenant</a>
                <a href="login.php" class="btn-secondary">Se connecter</a>
            </div>
        </div>
    </header>

    <!-- ===== CARDS ===== -->
    <main>
        <section class="cards-section">
            <h2 class="section-title">Accès rapide</h2>
            <div class="cards-container">

                <div class="card">
                    <div class="card-icon">🔐</div>
                    <h3 class="card-title">Espace Personnel</h3>
                    <p class="card-desc">Connectez-vous ou créez votre compte pour participer au tirage.</p>
                    <div class="card-btns">
                        <a href="login.php" class="card-btn">Connexion</a>
                        <a href="register.php" class="card-btn card-btn-outline">Créer un compte</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon">📋</div>
                    <h3 class="card-title">Règles du Tirage</h3>
                    <p class="card-desc">Consultez les règles et conditions de participation au tirage au sort.</p>
                    <a href="#regles" class="card-btn">Voir les règles</a>
                </div>

                <div class="card">
                    <div class="card-icon">📝</div>
                    <h3 class="card-title">Modalités d'Inscription</h3>
                    <p class="card-desc">Découvrez comment vous inscrire et les pièces requises.</p>
                    <a href="#modalites" class="card-btn">Voir les modalités</a>
                </div>

                <div class="card">
                    <div class="card-icon">🏆</div>
                    <h3 class="card-title">Résultats Précédents</h3>
                    <p class="card-desc">Consultez les listes des gagnants des tirages passés.</p>
                    <a href="resultats.php" class="card-btn">Voir les résultats</a>
                </div>

            </div>
        </section>

        <!-- ===== SECTION MODALITES ===== -->
        <section class="info-section" id="modalites">
            <h2 class="section-title">Modalités d'Inscription</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-num">01</span>
                    <div>
                        <h4>Créer un compte</h4>
                        <p>Remplissez le formulaire avec vos informations personnelles. Votre compte sera validé par un administrateur.</p>
                    </div>
                </div>
                <div class="info-item">
                    <span class="info-num">02</span>
                    <div>
                        <h4>Attendre la validation</h4>
                        <p>Un administrateur vérifie et valide votre compte avant que vous puissiez participer.</p>
                    </div>
                </div>
                <div class="info-item">
                    <span class="info-num">03</span>
                    <div>
                        <h4>S'inscrire au tirage</h4>
                        <p>Pendant la période d'inscription ouverte, participez au tirage depuis votre espace personnel.</p>
                    </div>
                </div>
                <div class="info-item">
                    <span class="info-num">04</span>
                    <div>
                        <h4>Attendre les résultats</h4>
                        <p>Les résultats sont annoncés à la date fixée. Vous recevrez une notification par email.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== SECTION REGLES ===== -->
        <section class="info-section dark-section" id="regles">
            <h2 class="section-title light">Règles du Tirage</h2>
            <ul class="rules-list">
                <li>✅ Vous devez avoir au minimum <strong>18 ans</strong> le jour du tirage.</li>
                <li>✅ Votre compte doit être <strong>validé</strong> par un administrateur.</li>
                <li>✅ Vous ne devez pas être <strong>bloqué</strong> sur la plateforme.</li>
                <li>✅ Les inscriptions doivent être <strong>ouvertes</strong> au moment de votre participation.</li>
                <li>⭐ Si vous avez participé sans gagner, vos chances <strong>augmentent</strong> à chaque tirage suivant.</li>
                <li>⛔ Un gagnant ne peut pas participer aux <strong>5 tirages suivants</strong>.</li>
                <li>⛔ Chaque gagnant n'apparaît <strong>qu'une seule fois</strong> dans la liste des gagnants.</li>
            </ul>
        </section>
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <p>© 2026 — Ministère des Affaires Religieuses et du Waqf · Plateforme Tirage Hadj</p>
    </footer>

</body>
</html>