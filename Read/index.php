<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <!-- Définit l'affichage pour différentes tailles d'écran, optimisant l'affichage mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Database</title>
    <!-- Intégration de Bootstrap pour utiliser ses composants et styles préconçus -->
      <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css"/> -->
</head>

<body class='bg-green-300 text-white font-[verdana]'>
    <div>
        <div class= 'bg-violet-500 flex justify-center'>
        <h1 class='font-bold text-3xl'>Restaurant Database</h1>
        </div>
        <!-- Formulaire pour permettre à l'utilisateur de choisir une entité à afficher -->
                   <form class="flex justify-center mt-4" method="POST">
                <button name="entity" value="clients" class="bg-yellow-500 mx-4 p-5 rounded-lg w-28 hover:bg-yellow-700 hover:cursor-pointer">Clients</button>
                <button name="entity" value="plats" class="bg-yellow-500 mx-4 p-5 rounded-lg w-28 hover:bg-yellow-700 hover:cursor-pointer">Plats</button>
                <button name="entity" value="categories" class="bg-yellow-500 mx-4 p-5 rounded-lg w-28 transition hover:bg-yellow-700 hover:cursor-pointer">Categories</button>
            </form>
        <div id="results" class="bg-blue-500  m-10 p-8 gap-6 md:p-8 grid md:grid-cols-2 gap-6 lg:p-8 grid lg:grid-cols-3 gap-6 rounded">
            <?php
            // Gestion des requêtes POST pour récupérer les données choisies par l'utilisateur
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $entity = $_POST['entity'];  // Capture de l'entité sélectionnée par l'utilisateur

                // Paramètres de connexion à la base de données
                $hostname = 'localhost';
                $dbname = 'restaurant';
                $username = 'dev';  // Remplacez par votre nom d'utilisateur de la base de données
                $password = 'saxonbouh';  // Remplacez par votre mot de passe de la base de données

                try {
                    // Établissement de la connexion avec la base de données via PDO
                    $dsn = "mysql:host=$hostname;dbname=$dbname;charset=utf8mb4";
                    $options = [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Activation des exceptions pour les erreurs
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"  // Assure l'encodage UTF-8
                    ];

                    $dbh = new PDO($dsn, $username, $password, $options);

                    // Sélection et affichage des données basées sur l'entité choisie
                    if ($entity === 'clients') {
                        $stmt = $dbh->prepare('SELECT * FROM client');
                        $stmt->execute();
                        $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($clients as $client) {
                            /* Ici, chaque élément HTML est généré par des appels à echo, et les valeurs PHP sont intégrées en concaténant des chaînes. 
                            Cette méthode peut rendre le code un peu lourd visuellement et difficile à suivre en raison de l'utilisation fréquente de la concaténation.*/
                            echo '<div class="card mb-3 ">';
                            echo '<div class="bg-cyan-400 p-5 rounded-full ">';
                            echo '<h5 class="bg-rose-500 flex justify-center rounded-full p-5 mx-10 mb-5">' . htmlspecialchars($client['prenom'] . ' ' . $client['nom']) . '</h5>';
                            echo '<p class="flex justify-center bg-yellow-900 rounded-full p-5 mx-10">Email: ' . htmlspecialchars($client['email']) . '</p>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } elseif ($entity === 'plats') {
                        $stmt = $dbh->prepare('SELECT plat.nom_plat, plat.prix, categorie.nom_categorie FROM plat JOIN categorie ON plat.id_categorie = categorie.id_categorie');
                        $stmt->execute();
                        $plats = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($plats as $plat) { 
                        /* Cette syntaxe ouvre et ferme les balises PHP autour d'un bloc de HTML pur. 
                         Les données PHP sont intégrées directement dans le HTML à l'aide de la balise courte <?= ?>, qui est équivalente à <?php echo ?>. 
                         Cela rend le code plus lisible et facile à éditer, en particulier pour ceux qui travaillent fréquemment avec HTML. */
                         ?>
                            <div>
                                <div class='bg-cyan-400 p-5 rounded-full'>
                                    <h5 class="bg-rose-500  flex justify-center rounded-full p-5 mx-10 mb-5"><?= htmlspecialchars($plat['nom_plat']) ?></h5>
                                    <p class="flex justify-center p-5 bg-yellow-900 rounded-full mx-10 mb-5">Category: <?= htmlspecialchars($plat['nom_categorie']) ?></p>
                                    <p class="flex justify-center p-5 bg-green-900 mx-10 rounded-full">Price: $<?= htmlspecialchars($plat['prix']) ?> </p>
                                </div>
                            </div>
                        <?php
                        }
                    } elseif ($entity === 'categories') {
                        $stmt = $dbh->prepare('SELECT * FROM categorie');
                        $stmt->execute();
                        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($categories as $categorie) { ?>
                        <!-- Une approche intermédiaire, ce bloc mélange des balises PHP ouvertes/fermées et des commandes echo pour injecter des valeurs PHP.
                         Cette méthode combine les avantages de la clarté HTML et de la flexibilité du PHP pour le contenu dynamique. -->
                            <div class=" flex flex-col mr-10 ">
                                <div class="bg-cyan-400 p-5 rounded-full">
                                    <h5 class="bg-rose-500 flex justify-center p-5 mx-10 rounded-full"><?php echo (htmlspecialchars($categorie['nom_categorie'])) ?></h5>
                                </div>
                            </div>
                        <?php
                        }
                    }
                } catch (PDOException $e) {
                    // Affichage d'un message en cas d'erreur de connexion
                    echo 'Erreur de connexion à la base de données: ' . $e->getMessage();
                }
            }
            ?>
        </div>
    </div>
    <!-- Script Bootstrap pour le support des composants interactifs -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>