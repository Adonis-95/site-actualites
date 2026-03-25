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
    
    // recuper la categorie
    $query = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $query->execute([':id' => $id]);
    $categorie = $query->fetch(PDO::FETCH_ASSOC);
    
    // verifier que la categorie existe
    if (!$categorie) {
        die("Catégorie non trouvée !");
    }
    
    // traiter la suppression
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // supprimer la categorie
        $queryDelete = $pdo->prepare("DELETE FROM categories WHERE id = :id");
        $queryDelete->execute([':id' => $id]);
        
        header('Location: liste.php');
        exit;
    }
?>

<!-- AJOUT DE LA CLASSE CONTAINER -->
<div class="container">
    <h2>Supprimer la catégorie</h2>

    <p>Êtes-vous sûr de vouloir supprimer la catégorie "<strong><?php echo $categorie['nom_categorie']; ?></strong>" ?</p>
    <p>Cette action est irréversible !</p>

    <form method="POST">
        <button type="submit" style="background-color: red; color: white;">Oui, supprimer</button>
        <a href="liste.php"><button type="button">Annuler</button></a>
    </form>
</div>