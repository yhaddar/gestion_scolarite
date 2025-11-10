<?php
    session_start();

    require_once "../config/connexion.php";

    $db = new Connexion();
    $cnx = $db->connexion();

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $password = $_POST["password"];

        $login = $cnx->prepare("SELECT * FROM users WHERE `username` = ?");
        $login->execute([$username]);
        if($login->fetch() > 0){
            $_SESSION["username"] = $username;
            $_SESSION["isLogin"] = true;
            header("Location: ../index.php");
        }
        else {
            $add = $cnx->prepare("INSERT INTO users(`username`, `password`) VALUES(?,?)");
            $add->execute([$username, md5($password)]);
            $_SESSION["username"] = $username;
            $_SESSION["isLogin"] = true;
            header("Location: ../index.php");
        }


    }



?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-white to-indigo-50 min-h-screen flex items-center justify-center">

<div class="bg-white rounded-2xl shadow-lg p-10 max-w-md w-full">
    <h1 class="text-3xl font-bold text-indigo-700 mb-6 text-center">Connexion</h1>

    <form method="POST" class="space-y-5">
        <div>
            <label for="username" class="block text-gray-700 font-semibold mb-1">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="password" class="block text-gray-700 font-semibold mb-1">Mot de passe</label>
            <input type="password" id="password" name="password" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700 transition">
                Se connecter
            </button>
        </div>
    </form>
</div>

</body>
</html>
