<?php
session_start();
// ay 7aja bghit n recupperiha
require_once __DIR__ . '/config/database.php';

$erreurs =[];
$email='';


if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    
    if($email === ''){
        $erreurs[] = "L'email est obligatoire";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erreurs[] = "L'email n'est pas valide";
    }

    if(empty($erreurs)){
        try{
            $requete = $pdo->prepare( "select * from users where email= :email");
            
            $requete->execute([
                'email' => $email
            ]);

            $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);


            echo json_encode($utilisateur);
            $password =$utilisateur["mot_de_passe"];
            echo $password;
            echo $mdp;
            if($utilisateur && password_verify($mdp, $utilisateur['mot_de_passe']))
                {
                    session_regrate_id(true);

                    $_SESSION['use_id'] = $utilisateur['id'];
                    $_SESSION['nom'] = $utilisateur['nom'];
                    $_SESSION['role'] = $utilisateur['role'];
                }
                else{
                    header("Location: index.php");
                    exit;
                }

            //header('Location: login.php?inscription=success');
            // exit; 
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
             log in 
            </h2>

       
            <form method="POST" action="login.php">
          

            

                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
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
                   log in 
                </button>

            </form>

            <p class="text-center mt-6 text-gray-600">

                Vous n' avez pas un compte ?

                <a href="register.php" class="font-semibold text-[#A79A8A]">
                    inscription
                </a>

            </p>

        </div>

    </div>

</body>
</html>
        

