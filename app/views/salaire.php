<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Salaire des chauffeurs</title>
</head>

<body>
    
    <h1>Salaire journalier des chauffeurs</h1>
    <table border="1">
        <tr>
            <th>Date</th>
            <th>Chauffeur</th>
            <th>Recette</th>
            <th>Minimum</th>
            <th>Salaire</th>
        </tr>
        <?php foreach ($lignes as $ligne) { ?>
            <tr>
                <td><?= htmlspecialchars($ligne['date_jour']) ?></td>
                <td><?= htmlspecialchars($ligne['chauffeur']) ?></td>
                <td><?= number_format($ligne['recette_journaliere'], 0, ',', ' ') ?></td>
                <td><?= number_format($ligne['recette_min'], 0, ',', ' ') ?></td>
                <td><?= number_format($ligne['salaire'], 0, ',', ' ') ?></td>
            </tr>
        <?php } ?>
    </table>
    <h2>Modifier les pourcentages</h2>
    <?php if ($erreur != '') { ?>
    <p style="color: red"><?= htmlspecialchars($erreur) ?></p>
<?php } ?>
    <form method="post" action="/salaire/pourcentages">
        <label for="date_effet">Date d'effet</label>
        <input type="date" name="date_effet" id="date_effet" required>
        <br>
        <label for="taux_inferieur">Taux sous le minimum (%)</label>
        <input type="number" name="taux_inferieur" id="taux_inferieur" min="0" max="100" step="0.1" required>
        <br>
        <label for="taux_superieur">Taux si le minimum est atteint (%)</label>
        <input type="number" name="taux_superieur" id="taux_superieur" min="0" max="100" step="0.1" required>
        <br>
        <button type="submit">Enregistrer les taux</button>
    </form>
</body>

</html>