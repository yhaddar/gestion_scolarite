<?php

session_start();


?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1"/>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<nav class="">
    <div class="container mx-auto flex items-center justify-between py-4 px-6">
        <p class="font-bold text-xl">Gestion Scolaire</p>
        <div class="space-x-4">
            <?php if(empty($_SESSION["username"])): ?>
                <a href="./auth/login.php" class="px-4 py-2 bg-white font-semibold rounded hover:bg-red-100 transition">Login</a>
            <?php else: ?>
                <a href="./auth/logout.php" class="px-4 py-2 bg-white font-semibold rounded hover:bg-red-100 transition">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="bg-gradient-to-br from-indigo-100 via-white to-indigo-50 min-h-screen flex flex-col items-center justify-center text-gray-800 font-sans">
    <header class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold text-indigo-700 mb-2">Gestion Scolaire</h1>
        <p class="text-gray-500 text-lg">Bienvenue dans votre espace de gestion</p>
    </header>

    <?php if (isset($_SESSION["isLogin"]) && $_SESSION["isLogin"]): ?>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 max-w-5xl w-full px-6">
            <a href="enseignants/list.php"
               class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8 text-center border border-transparent hover:border-indigo-500 hover:-translate-y-1">
                <div class="flex flex-col items-center gap-3">
                    <div class="bg-indigo-100 text-indigo-600 rounded-full p-4 text-3xl font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        👨‍🏫
                    </div>
                    <h2 class="text-2xl font-semibold mb-2">Enseignants</h2>
                    <p class="text-gray-500 text-sm">Gérer les informations et les spécialités des enseignants.</p>
                </div>
            </a>

            <a href="etudients/list.php"
               class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8 text-center border border-transparent hover:border-indigo-500 hover:-translate-y-1">
                <div class="flex flex-col items-center gap-3">
                    <div class="bg-indigo-100 text-indigo-600 rounded-full p-4 text-3xl font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        🎓
                    </div>
                    <h2 class="text-2xl font-semibold mb-2">Étudiants</h2>
                    <p class="text-gray-500 text-sm">Consulter et gérer les données des étudiants inscrits.</p>
                </div>
            </a>

            <a href="modules/list.php"
               class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8 text-center border border-transparent hover:border-indigo-500 hover:-translate-y-1">
                <div class="flex flex-col items-center gap-3">
                    <div class="bg-indigo-100 text-indigo-600 rounded-full p-4 text-3xl font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        📚
                    </div>
                    <h2 class="text-2xl font-semibold mb-2">Modules</h2>
                    <p class="text-gray-500 text-sm">Ajouter, modifier ou supprimer les modules d’enseignement.</p>
                </div>
            </a>
        </div>

    <?php else: ?>
        <div class="max-w-md mx-auto mt-10 p-6 bg-red-200 text-red-700 rounded shadow text-center">
            <p class="font-semibold text-lg">You need to be log in</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>