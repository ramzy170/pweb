<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../style/style.css" rel="stylesheet">
    <link href="../user/user.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Notifications — Tirage Hadj</title>
</head>
<body class="user-page">

<?php
// Vérification session — sera activé quand PHP sera branché
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     header('Location: ../login.php');
//     exit;
// }

// Notifications fictives — remplacées par BDD plus tard
$notifications = [
    [
        'id'      => 1,
        'icon'    => '📋',
        'message' => 'Les inscriptions au tirage Hadj 2026 sont maintenant ouvertes. Connectez-vous pour vous inscrire.',
        'date'    => '2026-04-01 09:00:00',
        'lu'      => false,
    ],
    [
        'id'      => 2,
        'icon'    => '📅',
        'message' => 'Le tirage au sort aura lieu le 15 juin 2026. Assurez-vous d\'être inscrit avant le 01 mai 2026.',
        'date'    => '2026-04-01 09:05:00',
        'lu'      => false,
    ],
    [
        'id'      => 3,
        'icon'    => '✅',
        'message' => 'Votre compte a été validé par un administrateur. Vous pouvez maintenant participer aux tirages.',
        'date'    => '2026-03-25 14:30:00',
        'lu'      => false,
    ],
    [
        'id'      => 4,
        'icon'    => '🏆',
        'message' => 'Résultats du tirage Hadj 2025 : vous n\'avez pas été sélectionné cette fois. Vos chances augmentent pour le prochain tirage !',
        'date'    => '2025-06-20 10:00:00',
        'lu'      => true,
    ],
    [
        'id'      => 5,
        'icon'    => '📋',
        'message' => 'Les inscriptions au tirage Hadj 2025 sont maintenant ouvertes.',
        'date'    => '2025-04-01 09:00:00',
        'lu'      => true,
    ],
];

// Compter non lus
$nb_non_lus = count(array_filter($notifications, fn($n) => !$n['lu']));
?>

    <!-- NAVBAR -->
    <nav class="user-navbar">
        <div class="nav-logo">
            <span class="logo-icon">☪</span>
            <span class="logo-text">Tirage Hadj</span>
        </div>
        <div class="nav-links">
            <a href="profile.php">Mon Profil</a>
            <a href="inscription.php">Inscription</a>
            <a href="notification.php" class="active">
                Notifications
                <?php if ($nb_non_lus > 0): ?>
                    <span class="notif-badge"><?= $nb_non_lus ?></span>
                <?php endif; ?>
            </a>
            <a href="../logout.php" class="btn-nav-logout">Déconnexion</a>
        </div>
    </nav>

    <main class="user-main">

        <!-- EN-TÊTE -->
        <div class="notif-header">
            <div>
                <h1 class="page-title">🔔 Notifications</h1>
                <p class="page-subtitle">
                    <?php if ($nb_non_lus > 0): ?>
                        Vous avez <strong><?= $nb_non_lus ?></strong> notification(s) non lue(s)
                    <?php else: ?>
                        Toutes vos notifications ont été lues
                    <?php endif; ?>
                </p>
            </div>
            <?php if ($nb_non_lus > 0): ?>
                <a href="../traitement/marquer_lu_traitement.php" class="btn-mark-all">
                    Tout marquer comme lu
                </a>
            <?php endif; ?>
        </div>

        <!-- LISTE DES NOTIFICATIONS -->
        <?php if (empty($notifications)): ?>
            <div class="notif-empty">
                <p>🔕 Aucune notification pour le moment.</p>
            </div>

        <?php else: ?>
            <div class="notif-list">
                <?php foreach ($notifications as $notif): ?>
                    <div class="notif-item <?= !$notif['lu'] ? 'non-lu' : '' ?>">

                        <div class="notif-icon"><?= $notif['icon'] ?></div>

                        <div class="notif-content">
                            <p class="notif-message">
                                <?= htmlspecialchars($notif['message']) ?>
                            </p>
                            <span class="notif-date">
                                🕐 <?= date('d/m/Y à H:i', strtotime($notif['date'])) ?>
                            </span>
                        </div>

                        <?php if (!$notif['lu']): ?>
                            <span class="notif-new">Nouveau</span>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>