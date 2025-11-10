<?php

require_once "../config/connexion.php";

$id = $_GET["id"];

$db = new Connexion();
$cnx = $db->connexion();


$select = $cnx->prepare("SELECT * FROM enseignant WHERE id = ?");
$select->execute([$id]);
$enseignant = $select->fetch();

$success = false;


if($_SERVER["REQUEST_METHOD"] === "POST"){

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];

    $prepare = $cnx->prepare("UPDATE enseignant SET nom = ? , prenom = ?, email = ? WHERE id = ?");
    $add = $prepare->execute([$nom, $prenom, $email, $id]);
    if($add){
        $success = true;
        header("Location: list.php");
    }
}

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
        <h1 class="text-2xl font-semibold ml-4 mt-4 text-center mx-auto">Modifier les donnees de l'Enseignant <?= $enseignant["nom"] ?> <?= $enseignant["prenom"] ?> </h1>
    </div>

    <?php if($success): ?>
        <div class="w-full bg-green-300 rounded-md border border-green-700 mb-10 flex items-center justify-center">
            <p class="text-center first-letter:capitalize py-[18px]">enseignant modified with success</p>
        </div>
    <?php endif; ?>

    <form id="userForm" class="space-y-5" method="POST">
        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
            <input id="nom" name="nom" type="text" value="<?= $enseignant["nom"] ?>" class="mt-1 block w-full py-4 rounded-md border-gray-300 shadow-sm px-2 focus:out focus:border-none" placeholder="Entrez le Nom" />
        </div>

        <div>
            <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
            <input id="prenom" name="prenom" type="text" value="<?= $enseignant["prenom"] ?>" class="mt-1 block w-full py-4 rounded-md border-gray-300 shadow-sm px-2 focus:out focus:border-none" placeholder="Entrez le Prenom" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="text" value="<?= $enseignant["email"] ?>"  class="mt-1 block w-full py-4 rounded-md border-gray-300 shadow-sm px-2 focus:out focus:border-none" placeholder="Entrez l'email" />
        </div>

        <div class="pt-4 flex justify-end">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">Modifier </button>
        </div>
    </form>
</div>
</body>
</html>