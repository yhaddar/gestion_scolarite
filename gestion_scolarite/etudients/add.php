<?php

require_once "../config/connexion.php";

$db = new Connexion();
$cnx = $db->connexion();

$success = false;

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $preapre = $cnx->prepare("INSERT INTO etudient(`nom`, `prenom`, `email`, `id_module`) VALUES(?,?,?,?) ");
    $add = $preapre->execute([$_POST["nom"], $_POST["prenom"], $_POST["email"], $_POST["id_module"]]);
    if($add){
        $success = true;
    }
}

$module = $cnx->prepare("SELECT * FROM module");
$module->execute([]);
$modules = $module->fetchAll(PDO::FETCH_OBJ);

?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">

    <div class=" mb-6">
        <a href="./list.php" class="flex items-center text-indigo-600 hover:text-indigo-800">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
            Retour
        </a>
        <h1 class="text-2xl font-semibold ml-4 text-center mx-auto">Ajouter un Etudient</h1>
    </div>

    <?php if($success): ?>
        <div class="w-full bg-green-300 rounded-md border border-green-700 mb-10 flex items-center justify-center">
            <p class="text-center first-letter:capitalize py-[18px]">etudient added with success</p>
        </div>
    <?php endif; ?>

    <form id="userForm" class="space-y-5" method="POST">
        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
            <input id="nom" name="nom" type="text" required class="mt-1 block w-full py-4 rounded-md border-gray-300 shadow-sm px-2 focus:out focus:border-none" placeholder="Entrez le Nom" />
        </div>

        <div>
            <label for="prenom" class="block text-sm font-medium text-gray-700">Prenom</label>
            <input id="prenom" name="prenom" type="text" required class="mt-1 block w-full py-4 rounded-md border-gray-300 shadow-sm px-2 focus:out focus:border-none" placeholder="Entrez le Prenom" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="text" required class="mt-1 block w-full py-4 rounded-md border-gray-300 shadow-sm px-2 focus:out focus:border-none" placeholder="Entrez le Email" />
        </div>

        <div>
            <label for="id_module" class="block text-sm font-medium text-gray-700">Module</label>
            <select id="id_module" name="id_module" required class="mt-1 block w-full py-4 rounded-md border-gray-300 shadow-sm px-2 focus:out focus:border-none">
                <option selected disabled>Choisir un module</option>
                <?php foreach ($modules as $m): ?>
                    <option value="<?= $m->id ?>" ><?= $m->code ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="pt-4 flex justify-end">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">Enregistrer</button>
        </div>
    </form>
</div>
</body>
</html>