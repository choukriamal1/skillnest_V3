<?php
require_once __DIR__ . '/config/database.php';

$erreurs =[];

$nom ='';
$email ='';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if($nom === ''){
        $erreurs[] = "Le nom est obligatoire";
    }

    if($email === ''){
        $erreurs[] = "L'email est obligatoire";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erreurs[] = "L'email n'est pas valide";
    }

    if(strlen($mdp)<8){
        $erreurs[] ="Le mot de passe doit contenir au moins 8 caractères";
    }

    if(empty($erreurs)){
        $motDePasseHash = password_hash($mdp, PASSWORD_DEFAULT);
        try{
            $requete = $pdo->prepare( "INSERT INTO users (nom, email, mot_de_passe)
                VALUES (:nom, :email, :mdp)"
                );
            
            $requete->execute([
                'nom' => $nom,
                'email' => $email,
                'mdp' => $motDePasseHash
            ]);

            header('Location: login.php?inscription=success');
            exit;
        }catch(PDOException $e){
            if($e->errorInfo[1] == 1062){
                $erreurs[] = "Cet email est déjà utilisé";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillNest | Inscription</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-color: #FCF7DF;
            color: #3E3630;
        }
    </style>
</head>

<body>

    <div class="min-h-screen flex justify-center items-center px-4">

        <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">

            <h1 class="text-3xl font-bold text-center mb-2">
                Skill<span class="text-[#A79A8A]">Nest.</span>
            </h1>

            <h2 class="text-xl font-semibold text-center mb-6">
                Créer un compte
            </h2>

            <?php if(!empty($erreurs)) { ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                    <?php foreach ($erreurs as $erreur){ ?>
                        <p>
                            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php } ?>
                </div>
            <?php } ?>
            <form method="POST" action="register.php">
                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Nom
                    </label>

                    <input
                        type="text"
                        name="nom"
                        value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full border rounded-lg px-4 py-3"
                        placeholder="Votre nom"
                        required
                    >
                </div>

                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full border rounded-lg px-4 py-3"
                        placeholder="exemple@email.com"
                        required
                    >
                </div>
                 <div class="mb-6">

                    <label class="block mb-2 font-medium">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        name="mdp"
                        class="w-full border rounded-lg px-4 py-3"
                        placeholder="Minimum 8 caractères"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="w-full bg-[#3E3630] text-white py-3 rounded-lg hover:bg-[#A79A8A]"   >
                    Créer mon compte
                </button>

            </form>

            <p class="text-center mt-6 text-gray-600">

                Vous avez déjà un compte ?

                <a href="login.php" class="font-semibold text-[#A79A8A]">
                    Se connecter
                </a>

            </p>

        </div>

    </div>

</body>
</html>
        

