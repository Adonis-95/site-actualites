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
    
    // recuperer l'ID de la categorie
    $id = $_GET['id'];
    
    // recuperer la categorie
    $query = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $query->execute([':id' => $id]);
    $categorie = $query->fetch(PDO::FETCH_ASSOC);
    
    // verifier que la categorie existe
    if (!$categorie) {
        die("Catégorie non trouvée !");
    }
    
    $message = "";
    
    // traiter le formulaire
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom_categorie'] ?? '';
        
        // validation
        if (empty($nom)) {
            $message = "Le nom de la catégorie est obligatoire !";
        } else {
            // mettre a jour dans la BD
            $queryUpdate = $pdo->prepare("UPDATE categories SET nom_categorie = :nom WHERE id = :id");
            $queryUpdate->execute([
                ':nom' => $nom,
                ':id' => $id
            ]);
            $message = "Catégorie modifiée avec succès !";
            header('Location: liste.php');
            exit;
        }
    }
?>

<!-- AJOUT DE LA CLASSE CONTAINER -->
<div class="container">
    <h2>Modifier la catégorie</h2>

    <?php if ($message) { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="nom_categorie" value="<?php echo $categorie['nom_categorie']; ?>" required>
        <button type="submit">Modifier</button>
    </form>

    <a href="liste.php"><button>Retour</button></a>
</div>