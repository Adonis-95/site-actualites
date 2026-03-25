<?php 
    include "../entete.php";
    
    // verifier que l'utilisateur est connecté
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../connexion.php');
        exit;
    }
    
    // recuperer l'ID de l'article
    $id = $_GET['id'];
    
    // recuperer l'article
    $query = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $query->execute([':id' => $id]);
    $article = $query->fetch(PDO::FETCH_ASSOC);
    
    // verifier que l'article existe
    if (!$article) {
        die("Article non trouvé !");
    }
    
    // verifier que c'est l'auteur ou un admin
    if ($_SESSION['user_id'] != $article['auteur_id'] && $_SESSION['user_role'] != 'administrateur') {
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
            // mise a jour BD
            $queryUpdate = $pdo->prepare("UPDATE articles SET titre = :titre, description_courte = :desc, contenu_integral = :contenu, categorie_id = :cat WHERE id = :id");
            $queryUpdate->execute([
                ':titre' => $titre,
                ':desc' => $description,
                ':contenu' => $contenu,
                ':cat' => $categorie,
                ':id' => $id
            ]);
            $message = "Article modifié avec succès !";
            header('Location: detail.php?id=' . $id);
            exit;
        }
    }
    
    // recuperer les categories pour le formulaire
    $queryCat = $pdo->prepare("SELECT * FROM categories");
    $queryCat->execute();
    $categories = $queryCat->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2>Modifier l'article</h2>

    <?php if ($message) { ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="titre" value="<?php echo htmlspecialchars($article['titre']); ?>" required>
        
        <input type="text" name="description_courte" value="<?php echo htmlspecialchars($article['description_courte']); ?>" required>
        
        <textarea name="contenu_integral" rows="10" required><?php echo htmlspecialchars($article['contenu_integral']); ?></textarea>
        
        <select name="categorie_id" required>
            <option value="">-- Sélectionner une catégorie --</option>
            <?php foreach ($categories as $cat) { ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $article['categorie_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['nom_categorie']); ?>
                </option>
            <?php } ?>
        </select>
        
        <button type="submit">Modifier l'article</button>
    </form>

    <a href="detail.php?id=<?php echo $id; ?>"><button>Annuler</button></a>
</div>