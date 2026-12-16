<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Saisie d'une intervention</title>
</head>

<body>
    <h1>Saisie d'une intervention</h1>
    <?php if ($erreur != '') { ?>
        <p style="color: red"><?= htmlspecialchars($erreur) ?></p>
    <?php } ?>

    <?php if ($succes) { ?>
        <p style="color: green">Intervention enregistrée.</p>
    <?php } ?>
    <form method="post">
        <label for="id_tracteur">Tracteur</label>
        <select name="id_tracteur" id="id_tracteur" required>
            <option value="">choisir</option>
            <?php foreach ($tracteurs as $t) { ?>
                <option value="<?= $t['id_tracteur'] ?>"><?= htmlspecialchars($t['nom']) ?></option>
            <?php } ?>
        </select>

        <br>
        <label for="id_chauffeur">Chauffeur</label>
        <select name="id_chauffeur" id="id_chauffeur" required>
            <option value="">choisir</option>
            <?php foreach ($chauffeurs as $c) { ?>
                <option value="<?= $c['id_chauffeur'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
            <?php } ?>
        </select>

        <br>
        <label for="id_parcelle">Parcelle</label>
        <select name="id_parcelle" id="id_parcelle" required>
            <option value="">choisir</option>
            <?php foreach ($parcelles as $p) { ?>
                <option value="<?= $p['id_parcelle'] ?>">
                    <?= htmlspecialchars($p['nom']) ?> (<?= $p['surface_ha'] ?> ha)
                </option>
            <?php } ?>
        </select>
        <br>
        <label for="date_jour">Date</label>
        <input type="date" name="date_jour" id="date_jour" required>

        <br>
        <label for="recette">Recette (Ar)</label>
        <input type="number" name="recette" id="recette" min="0" required>

        <br>
        <label for="gasoil">Gasoil (Ar)</label>
        <input type="number" name="gasoil" id="gasoil" min="0" required>

        <br>
        <button type="submit">Enregistrer</button>
    </form>
</body>

</html>