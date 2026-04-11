<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../style/style.css" rel="stylesheet">
    <link href="../user/user.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Inscription au Tirage — Tirage Hadj</title>
</head>
<body class="user-page">

<?php
// Vérification session — sera activé quand PHP sera branché
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     header('Location: ../login.php');
//     exit;
// }

// Données fictives — remplacées par BDD plus tard
$user = [
    'nom'            => 'Benali',
    'prenom'         => 'Mohamed',
    'date_naissance' => '1990-05-15',
    'statut'         => 'valide',  // en_attente / valide / bloque
];

// Infos du tirage en cours — remplacées par BDD plus tard
$tirage = [
    'id'              => 1,
    'date_tirage'     => '2026-06-15',
    'date_ouverture'  => '2026-04-01',
    'date_fermeture'  => '2026-05-01',
    'nb_gagnants'     => 500,
    'statut'          => 'ouvert',  // en_preparation / ouvert / ferme / effectue
];

// Vérifications des conditions
$aujourd_hui     = date('Y-m-d');
$inscriptions_ouvertes = $tirage['statut'] === 'ouvert'
                      && $aujourd_hui >= $tirage['date_ouverture']
                      && $aujourd_hui <= $tirage['date_fermeture'];

// Calcul âge au jour du tirage
$date_tirage  = new DateTime($tirage['date_tirage']);
$date_naiss   = new DateTime($user['date_naissance']);
$age_au_tirage = $date_naiss->diff($date_tirage)->y;
$age_ok        = $age_au_tirage >= 18;

$compte_valide = $user['statut'] === 'valide';

// Déjà inscrit à ce tirage ? (simulé — sera vérifié en BDD)
$deja_inscrit = false;

// Peut s'inscrire ?
$peut_inscrire = $inscriptions_ouvertes && $age_ok && $compte_valide && !$deja_inscrit;

// Nombre de participations sans gain (pour les chances)
$nb_participations_sans_gain = 3;
?>

    <!-- NAVBAR -->
    <nav class="user-navbar">
        <div class="nav-logo">
            <span class="logo-icon">☪</span>
            <span class="logo-text">Tirage Hadj</span>
        </div>
        <div class="nav-links">
            <a href="profile.php">Mon Profil</a>
            <a href="inscription.php" class="active">Inscription</a>
            <a href="notification.php">Notifications <span class="notif-badge">3</span></a>
            <a href="../logout.php" class="btn-nav-logout">Déconnexion</a>
        </div>
    </nav>

    <main class="user-main">

        <h1 class="page-title">📝 Inscription au Tirage</h1>
        <p class="page-subtitle">Vérifiez les conditions et inscrivez-vous au tirage en cours</p>

        <!-- Message succès/erreur PHP -->
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="inscription-box">

            <!-- Infos du tirage -->
            <h2 class="inscription-title">Tirage #<?= $tirage['id'] ?></h2>
            <p class="inscription-subtitle">Informations sur le tirage en cours</p>

            <div class="tirage-info">
                <div class="tirage-info-row">
                    <span class="tirage-info-label">📅 Date du tirage</span>
                    <span class="tirage-info-value">
                        <?= date('d/m/Y', strtotime($tirage['date_tirage'])) ?>
                    </span>
                </div>
                <div class="tirage-info-row">
                    <span class="tirage-info-label">🟢 Ouverture des inscriptions</span>
                    <span class="tirage-info-value">
                        <?= date('d/m/Y', strtotime($tirage['date_ouverture'])) ?>
                    </span>
                </div>
                <div class="tirage-info-row">
                    <span class="tirage-info-label">🔴 Fermeture des inscriptions</span>
                    <span class="tirage-info-value">
                        <?= date('d/m/Y', strtotime($tirage['date_fermeture'])) ?>
                    </span>
                </div>
                <div class="tirage-info-row">
                    <span class="tirage-info-label">🏆 Nombre de gagnants</span>
                    <span class="tirage-info-value"><?= $tirage['nb_gagnants'] ?> places</span>
                </div>
                <div class="tirage-info-row">
                    <span class="tirage-info-label">📊 Statut</span>
                    <span class="tirage-info-value statut-<?= $tirage['statut'] ?>">
                        <?php
                            $labels_tirage = [
                                'en_preparation' => '⏳ En préparation',
                                'ouvert'         => '✅ Inscriptions ouvertes',
                                'ferme'          => '🔒 Inscriptions fermées',
                                'effectue'       => '🏁 Tirage effectué',
                            ];
                            echo $labels_tirage[$tirage['statut']];
                        ?>
                    </span>
                </div>
            </div>

            <!-- Vérification des conditions -->
            <h3 class="conditions-title">Vérification de vos conditions</h3>
            <div class="conditions-list">

                <div class="condition-item <?= $compte_valide ? 'ok' : 'nok' ?>">
                    <span class="condition-icon"><?= $compte_valide ? '✅' : '❌' ?></span>
                    <span>Compte validé par un administrateur</span>
                </div>

                <div class="condition-item <?= $inscriptions_ouvertes ? 'ok' : 'nok' ?>">
                    <span class="condition-icon"><?= $inscriptions_ouvertes ? '✅' : '❌' ?></span>
                    <span>Inscriptions ouvertes</span>
                </div>

                <div class="condition-item <?= $age_ok ? 'ok' : 'nok' ?>">
                    <span class="condition-icon"><?= $age_ok ? '✅' : '❌' ?></span>
                    <span>Âge minimum 18 ans le jour du tirage
                        (vous aurez <?= $age_au_tirage ?> ans)
                    </span>
                </div>

                <div class="condition-item <?= !$deja_inscrit ? 'ok' : 'nok' ?>">
                    <span class="condition-icon"><?= !$deja_inscrit ? '✅' : '❌' ?></span>
                    <span><?= $deja_inscrit ? 'Déjà inscrit à ce tirage' : 'Pas encore inscrit à ce tirage' ?></span>
                </div>

            </div>

            <!-- Chances -->
            <?php if ($nb_participations_sans_gain > 0): ?>
            <div class="chances-box">
                ⭐ Vous avez participé <strong><?= $nb_participations_sans_gain ?> fois</strong> sans gagner —
                vos chances sont multipliées par <strong class="gold-value">x<?= $nb_participations_sans_gain ?></strong>
            </div>
            <?php endif; ?>

            <!-- Bouton inscription -->
            <?php if ($deja_inscrit): ?>
                <div class="alert alert-success">✅ Vous êtes déjà inscrit à ce tirage !</div>

            <?php elseif ($peut_inscrire): ?>
                <form action="../traitement/inscription_traitement.php" method="POST" id="inscriptionForm">
                    <input type="hidden" name="tirage_id" value="<?= $tirage['id'] ?>">
                    <button type="submit" class="btn-inscrire" id="btnInscrire">
                        S'inscrire au tirage
                    </button>
                </form>

            <?php else: ?>
                <button class="btn-inscrire" disabled>
                    Inscription impossible
                </button>
                <?php if (!$inscriptions_ouvertes): ?>
                    <p class="condition-msg">Les inscriptions ne sont pas ouvertes actuellement.</p>
                <?php elseif (!$age_ok): ?>
                    <p class="condition-msg">Vous n'avez pas l'âge requis pour ce tirage.</p>
                <?php elseif (!$compte_valide): ?>
                    <p class="condition-msg">Votre compte n'est pas encore validé par un administrateur.</p>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </main>

    <script>
        // Confirmation avant inscription
        const form = document.getElementById('inscriptionForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const confirme = confirm('Confirmez-vous votre inscription au tirage ?');
                if (!confirme) e.preventDefault();
            });
        }
    </script>

</body>
</html>