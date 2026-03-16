<h2>Liste des Questionnaires</h2>
<p>Utilisateur connecté : <strong><?php echo htmlspecialchars($_SESSION['user']['pseudo']); ?></strong></p>

<table border="1" style="width:100%; border-collapse: collapse; text-align: left;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>Nom du Questionnaire</th>
            <th>Thème</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($questionnaires as $q): ?>
        <tr>
            <td><?php echo htmlspecialchars($q['nom']); ?></td>
            <td><?php echo htmlspecialchars($q['appellation']); ?></td>
            <td>
                <a href="index.php?page=voir_questionnaire&id=<?php echo $q['id']; ?>">Ouvrir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>
<a href="index.php?action=logout">Se déconnecter</a>