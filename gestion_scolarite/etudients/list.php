<?php

require_once "../config/connexion.php";

$db = new Connexion();
$cnx = $db->connexion();

$pdo = $cnx->prepare("SELECT e.*, m.code FROM etudient e INNER JOIN module m ON m.id = e.id_module");
$pdo->execute();

$etudients = $pdo->fetchAll(PDO::FETCH_OBJ);

?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
<div class="max-w-6xl mx-auto">
    <header class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Etudient</h1>
        <div>
            <a id="addBtn"
               href="./add.php"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">
                Ajouter
            </a>
        </div>
    </header>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prenom</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">module</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
                </th>
            </tr>
            </thead>
            <tbody id="usersTable" class="bg-white divide-y divide-gray-200">
            <?php foreach ($etudients as $etudient): ?>
                <tr data-id="1">
                    <td class="px-6 py-4 whitespace-nowrap"><?= $etudient->id ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= $etudient->nom ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= $etudient->prenom ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= $etudient->email ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= $etudient->code ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="inline-flex gap-2">
                            <a href="edit.php?id=<?= $etudient->id ?>" class="editBtn inline-flex items-center px-3 py-1.5 border border-indigo-600 text-indigo-600 rounded hover:bg-indigo-50 text-sm">
                                Edit
                            </a>
                            <a href="./delete.php?id=<?= $etudient->id ?>" class="deleteBtn inline-flex items-center px-3 py-1.5 border border-red-600 text-red-600 rounded hover:bg-red-50 text-sm">
                                Supprimer
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>
    </div>

</div>
</body>
</html>
