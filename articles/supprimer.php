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
    
    // traiter la suppression
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Supprimer l'article
        $queryDelete = $pdo->prepare("DELETE FROM articles WHERE id = :id");
        $queryDelete->execute([':id' => $id]);
        
        header('Location: ../accueil.php');
        exit;
    }
?>

<div class="container">
    <h2>Supprimer l'article</h2>

    <div class="message" style="background-color: #f8d7da; color: #721c24;">
        <p>⚠️ <strong>Attention :</strong> Cette action est irréversible !</p>
    </div>

    <p>Êtes-vous sûr de vouloir supprimer l'article :</p>
    
    <div class="article" style="background-color: #f5f5f5; padding: 15px; margin: 15px 0;">
        <h3><?php echo htmlspecialchars($article['titre']); ?></h3>
        <p><?php echo htmlspecialchars($article['description_courte']); ?></p>
    </div>

    <form method="POST">
        <button type="submit" style="background-color: red; color: white;">Oui, supprimer définitivement</button>
        <a href="detail.php?id=<?php echo $id; ?>"><button type="button">Annuler</button></a>
    </form>
</div>