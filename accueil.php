<?php 
    include "entete.php";
    
    $articlesParPage = 5;
    
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page = max(1, $page);
    $offset = ($page - 1) * $articlesParPage;
    
    $totalQuery = $pdo->query("SELECT COUNT(*) FROM articles");
    $totalArticles = $totalQuery->fetchColumn();
    $totalPages = ceil($totalArticles / $articlesParPage);
    
    $query = $pdo->prepare("SELECT a.*, c.nom_categorie FROM articles a 
                            LEFT JOIN categories c ON a.categorie_id = c.id 
                            ORDER BY a.date_publication DESC 
                            LIMIT :limit OFFSET :offset");
    $query->bindValue(':limit', $articlesParPage, PDO::PARAM_INT);
    $query->bindValue(':offset', $offset, PDO::PARAM_INT);
    $query->execute();
    $articles = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2> Derniers articles</h2>
    
    <?php if (count($articles) == 0): ?>
        <div class="message" style="text-align: center;">
            Aucun article disponible pour le moment.
        </div>
    <?php endif; ?>
    
    <!-- Utilisation de la classe CSS originale "article" -->
    <?php foreach ($articles as $article) { ?>
        <div class="article">
            <h3>
                <a href="./articles/detail.php?id=<?php echo $article['id']; ?>">
                    <?php echo htmlspecialchars($article['titre']); ?>
                </a>
            </h3>
            
            <div class="article-meta">
                <span> <?php echo date('d/m/Y', strtotime($article['date_publication'])); ?></span>
                <span> <?php echo htmlspecialchars($article['nom_categorie'] ?? 'Non catégorisé'); ?></span>
            </div>
            
            <p>
                <?php echo htmlspecialchars($article['description_courte']); ?>
            </p>
            
            <p><strong>Catégorie:</strong> <?php echo htmlspecialchars($article['nom_categorie'] ?? $article['categorie_id']); ?></p>
            <p><strong>Date:</strong> <?php echo date('d/m/Y H:i', strtotime($article['date_publication'])); ?></p>
            
            <a href="./articles/detail.php?id=<?php echo $article['id']; ?>">
                <button>Lire la suite</button>
            </a>
        </div>
    <?php } ?>

    <!-- Pagination améliorée -->
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            
            <!-- Bouton Précédent -->
            <?php if ($page > 1): ?>
                <a href="accueil.php?page=<?php echo $page - 1; ?>">‹ Précédent</a>
            <?php endif; ?>
            
            <!-- Pages numérotées -->
            <?php
            // Calculer les pages à afficher
            $startPage = max(1, $page - 2);
            $endPage = min($totalPages, $page + 2);
            
            if ($startPage > 1) {
                echo '<span>...</span>';
            }
            
            for ($i = $startPage; $i <= $endPage; $i++):
            ?>
                <?php if ($i == $page): ?>
                    <span class="current"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="accueil.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($endPage < $totalPages): ?>
                <span>...</span>
            <?php endif; ?>
            
            <!-- Bouton Suivant -->
            <?php if ($page < $totalPages): ?>
                <a href="accueil.php?page=<?php echo $page + 1; ?>">Suivant ›</a>
            <?php endif; ?>
            
        </div>
        
        <div style="text-align: center; margin-top: 10px; color: #666;">
            Page <?php echo $page; ?> sur <?php echo $totalPages; ?> 
            (<?php echo $totalArticles; ?> articles au total)
        </div>
    <?php endif; ?>
</div>
<!-- Bouton flottant pour ajouter un article (visible pour éditeurs et admins) -->
<?php if(isset($_SESSION['user_role']) && ($_SESSION['user_role'] == 'editeur' || $_SESSION['user_role'] == 'administrateur')): ?>
    <a href="./articles/ajouter.php" class="add-article-fab" title="Ajouter un article">
        +
    </a>
<?php endif; ?>