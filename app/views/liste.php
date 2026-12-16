<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste par jour</title>
</head>
<body>
    <h1>Liste par jour</h1>

    <form method="get" action="/">
        <label>Date : <input type="date" name="date" value="<?= htmlspecialchars($date) ?>"></label>
        <button type="submit">Filtrer</button>
        <a href="/">Tout afficher</a>
    </form>

    <table border="1">
        <tr>
            <th>Date</th><th>Tracteur</th><th>Chauffeur</th>
            <th>Hectares</th><th>Recette</th><th>Gasoil</th>
        </tr>
        <?php foreach ($lignes as $ligne) { ?>
        <tr>
            <td><?= htmlspecialchars($ligne['date_jour']) ?></td>
            <td><?= htmlspecialchars($ligne['tracteur']) ?></td>
            <td><?= htmlspecialchars($ligne['chauffeur']) ?></td>
            <td><?= $ligne['hectares_travailles'] ?></td>
            <td><?= $ligne['montant_recette'] ?></td>
            <td><?= $ligne['montant_gasoil'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>