<?php 
    include "../entete.php";
    
    // verifier que l'utilisateur est connecte ET qu'il est editeur ou admin
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../connexion.php');
        exit;
    }
    if ($_SESSION['user_role'] != 'editeur' && $_SESSION['user_role'] != 'administrateur') {
        header('Location: ../accueil.php');
        exit;
    }
    
    $message = "";
    
    // traiter le formulaire
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom_categorie'] ?? '';
        
        // validation
        if (empty($nom)) {
            $message = "Le nom de la catégorie est obligatoire !";
        } else {
            // inserer dans la BD
            $query = $pdo->prepare("INSERT INTO categories (nom_categorie) VALUES (:nom)");
            $query->execute([':nom' => $nom]);
            $message = "Catégorie ajoutée avec succès !";
            header('Location: liste.php');
            exit;
        }
    }
?>

<!-- AJOUT DE LA CLASSE CONTAINER -->
<div class="container">
    <h2>Ajouter une catégorie</h2>

    <?php if ($message) { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="nom_categorie" placeholder="Nom de la catégorie" required>
        <button type="submit">Ajouter</button>
    </form>

    <a href="liste.php"><button>Retour</button></a>
</div>