<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../style/style.css" rel="stylesheet">
    <link href="../user/user.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Mon Profil — Tirage Hadj</title>
</head>
<body class="user-page">

<?php
// Vérification session — sera activé quand PHP sera branché
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     header('Location: ../login.php');
//     exit;
// }

// Données fictives pour l'instant (remplacées par BDD plus tard)
$user = [
    'nom'              => 'Benali',
    'prenom'           => 'Mohamed',
    'prenom_pere'      => 'Ahmed',
    'prenom_grandpere' => 'Hassen',
    'nom_mere'         => 'Fatima Zohra Boudali',
    'nin'              => '123456789012345678',
    'date_naissance'   => '1990-05-15',
    'adresse'          => '12 Rue des Martyrs, Alger',
    'email'            => '<a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="5a3735323b373f3e74383f343b36331a3f373b333674393537">[email&#160;protected]</a>',
    'telephone'        => '0555123456',
    'statut'           => 'valide', // en_attente / valide / bloque
];
?>

    <!-- NAVBAR UTILISATEUR -->
    <nav class="user-navbar">
        <div class="nav-logo">
            <span class="logo-icon">☪</span>
            <span class="logo-text">Tirage Hadj</span>
        </div>
        <div class="nav-links">
            <a href="profile.php" class="active">Mon Profil</a>
            <a href="inscription.php">Inscription</a>
            <a href="notification.php">Notifications <span class="notif-badge">3</span></a>
            <a href="../logout.php" class="btn-nav-logout">Déconnexion</a>
        </div>
    </nav>

    <main class="user-main">

        <!-- EN-TÊTE -->
        <div class="user-header">
            <div class="user-avatar">
                <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
            </div>
            <div class="user-header-info">
                <h1 class="user-name"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></h1>
                <p class="user-email"><?= htmlspecialchars($user['email']) ?></p>
                <span class="statut-badge statut-<?= $user['statut'] ?>">
                    <?php
                        $labels = [
                            'valide'     => '✅ Compte validé',
                            'en_attente' => '⏳ En attente de validation',
                            'bloque'     => '🚫 Compte bloqué',
                        ];
                        echo $labels[$user['statut']];
                    ?>
                </span>
            </div>
        </div>

        <!-- SECTIONS INFOS -->
        <div class="profil-grid">

            <!-- Identité -->
            <div class="profil-card">
                <h3 class="profil-card-title">👤 Identité</h3>
                <div class="profil-rows">
                    <div class="profil-row">
                        <span class="profil-label">Nom</span>
                        <span class="profil-value"><?= htmlspecialchars($user['nom']) ?></span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Prénom</span>
                        <span class="profil-value"><?= htmlspecialchars($user['prenom']) ?></span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Prénom du père</span>
                        <span class="profil-value"><?= htmlspecialchars($user['prenom_pere']) ?></span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Prénom du grand-père</span>
                        <span class="profil-value"><?= htmlspecialchars($user['prenom_grandpere']) ?></span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Nom et prénom de la mère</span>
                        <span class="profil-value"><?= htmlspecialchars($user['nom_mere']) ?></span>
                    </div>
                </div>
            </div>

            <!-- Infos personnelles -->
            <div class="profil-card">
                <h3 class="profil-card-title">🪪 Informations personnelles</h3>
                <div class="profil-rows">
                    <div class="profil-row">
                        <span class="profil-label">NIN</span>
                        <span class="profil-value nin-value"><?= htmlspecialchars($user['nin']) ?></span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Date de naissance</span>
                        <span class="profil-value">
                            <?= date('d/m/Y', strtotime($user['date_naissance'])) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Coordonnées -->
            <div class="profil-card">
                <h3 class="profil-card-title">📍 Coordonnées</h3>
                <div class="profil-rows">
                    <div class="profil-row">
                        <span class="profil-label">Adresse</span>
                        <span class="profil-value"><?= htmlspecialchars($user['adresse']) ?></span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Email</span>
                        <span class="profil-value"><?= htmlspecialchars($user['email']) ?></span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Téléphone</span>
                        <span class="profil-value"><?= htmlspecialchars($user['telephone']) ?></span>
                    </div>
                </div>
            </div>

            <!-- Statut participation -->
            <div class="profil-card">
                <h3 class="profil-card-title">🏆 Participation</h3>
                <div class="profil-rows">
                    <div class="profil-row">
                        <span class="profil-label">Tirages participés</span>
                        <span class="profil-value">3</span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Tirages gagnés</span>
                        <span class="profil-value">0</span>
                    </div>
                    <div class="profil-row">
                        <span class="profil-label">Chances actuelles</span>
                        <span class="profil-value gold-value">x3 (3 participations sans gain)</span>
                    </div>
                </div>
                <a href="inscri