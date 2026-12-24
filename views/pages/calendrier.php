<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier de tâches</title>
</head>

<body>
    <h1>Mon Calendrier de Tâches</h1>

    <div class="calendar-navigation">
        <!-- Année précédente -->
        <form method="POST" action="/calendrier">
            <input type="hidden" name="mois" value="<?= $moisActuel ?>">
            <input type="hidden" name="annee" value="<?= $anneeActuelle - 1 ?>">
            <button type="submit">◄◄ Année</button>
        </form>

        <!-- Mois précédent -->
        <form method="POST" action="/calendrier">
            <input type="hidden" name="mois" value="<?= $moisPrecedent ?>">
            <input type="hidden" name="annee" value="<?= $anneePrecedente ?>">
            <button type="submit">◄ Mois</button>
        </form>

        <!-- Aujourd'hui -->
        <a href="/calendrier">
            <button type="button">🏠 Aujourd'hui</button>
        </a>

        <!-- Mois suivant -->
        <form method="POST" action="/calendrier">
            <input type="hidden" name="mois" value="<?= $moisSuivant ?>">
            <input type="hidden" name="annee" value="<?= $anneeSuivante ?>">
            <button type="submit">Mois ►</button>
        </form>

        <!-- Année suivante -->
        <form method="POST" action="/calendrier">
            <input type="hidden" name="mois" value="<?= $moisActuel ?>">
            <input type="hidden" name="annee" value="<?= $anneeActuelle + 1 ?>">
            <button type="submit">Année ►►</button>
        </form>
    </div>

    <br>

    <a href="/update-task">
        <button type="button" class="confirm-button">Déclarer une activité sur une tâche existante</button>
    </a>

    <br><br>

    <!-- 🔹 LÉGENDE DES PROJETS -->
    <?= $legende ?>

    <!-- 🔹 CALENDRIER -->
    <?= $calendrier ?>

</body>

</html>