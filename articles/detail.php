<?php 
    include "../entete.php";
    
    // recupérer l'ID de l'article depuis l'URL
    $id = $_GET['id'];
    
    // Requête SQL pour trouver l'article
    $query = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $query->execute([':id' => $id]);
    $article = $query->fetch(PDO::FETCH_ASSOC);
    
    // verifier que l'article existe
    if (!$article) {
        die("Article non trouvé !");
    }
    
    // récupérer le nom de l'auteur
    $queryAuteur = $pdo->prepare("SELECT nom, prenom FROM utilisateurs WHERE id = :id");
    $queryAuteur->execute([':id' => $article['auteur_id']]);
    $auteur = $queryAuteur->fetch(PDO::FETCH_ASSOC);
    
    // récupérer le nom de la catégorie
    $queryCategorie = $pdo->prepare("SELECT nom_categorie FROM categories WHERE id = :id");
    $queryCategorie->execute([':id' => $article['categorie_id']]);
    $categorie = $queryCategorie->fetch(PDO::FETCH_ASSOC);
?>

<div class="container">
    <article class="article">
        <h2><?php echo htmlspecialchars($article['titre']); ?></h2>
        
        <div style="color: #666; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
            <span> Publié le : <?php echo date('d/m/Y à H:i', strtotime($article['date_publication'])); ?></span><br>
            <span> Auteur : <?php echo htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']); ?></span><br>
            <span> Catégorie : <?php echo htmlspecialchars($categorie['nom_categorie']); ?></span>
        </div>
        
        <div style="line-height: 1.8; font-size: 1.1em;">
            <?php echo nl2br(htmlspecialchars($article['contenu_integral'])); ?>
        </div>
        
        <?php 
            // afficher modifier/supprimer SEULEMENT si c'est l'auteur ou un admin
            if( isset($_SESSION['user_id']) && 
                (($_SESSION['user_id'] == $article['auteur_id']) || 
                ($_SESSION['user_role'] === 'administrateur')) ) {
        ?>
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <a href="modifier.php?id=<?php echo $article['id']; ?>">
                    <button> Modifier</button>
                </a>
                <a href="supprimer.php?id=<?php echo $article['id']; ?>">
                    <button style="background-color: red;"> Supprimer</button>
                </a>
            </div>
        <?php } ?>
        
        <div style="margin-top: 20px;">
            <a href="../accueil.php">
                <button>← Retour à l'accueil</button>
            </a>
        </div>
    </article>
</div>