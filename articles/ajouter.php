<?php 
    include "../entete.php";
    
    // verifier que l'utilisateur est connecter ET qu'il est éditeur ou admin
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
        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description_courte'] ?? '';
        $contenu = $_POST['contenu_integral'] ?? '';
        $categorie = $_POST['categorie_id'] ?? '';
        
        // validation
        if (empty($titre) || empty($description) || empty($contenu) || empty($categorie)) {
            $message = "Tous les champs sont obligatoires !";
        } else {
            // inserer dans la BD
            $query = $pdo->prepare("INSERT INTO articles (titre, description_courte, contenu_integral, categorie_id, auteur_id) VALUES (:titre, :desc, :contenu, :cat, :auteur)");
            $query->execute([
                ':titre' => $titre,
                ':desc' => $description,
                ':contenu' => $contenu,
                ':cat' => $categorie,
                ':auteur' => $_SESSION['user_id']
            ]);
            $message = "Article ajouté avec succès !";
            header('Location: ../accueil.php');
            exit;
        }
    }
    
    // recuperer les categories pour le formulaire
    $queryCat = $pdo->prepare("SELECT * FROM categories");
    $queryCat->execute();
    $categories = $queryCat->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2>Ajouter un article</h2>

    <?php if ($message) { ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="titre" placeholder="Titre de l'article" required>
        
        <input type="text" name="description_courte" placeholder="Description courte (résumé)" required>
        
        <textarea name="contenu_integral" placeholder="Contenu complet de l'article" rows="10" required></textarea>
        
        <select name="categorie_id" required>
            <option value="">-- Sélectionner une catégorie --</option>
            <?php foreach ($categories as $cat) { ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nom_categorie']); ?></option>
            <?php } ?>
        </select>
        
        <button type="submit">Ajouter l'article</button>
    </form>

    <a href="../accueil.php"><button>Retour à l'accueil</button></a>
</div>