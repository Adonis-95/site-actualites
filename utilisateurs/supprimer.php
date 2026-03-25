<?php 
    include "../entete.php";
    
    // verifier que l'utilisateur est connecté
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../connexion.php');
        exit;
    }
    
    // verifier que c'est un administrateur 
    if ($_SESSION['user_role'] != 'administrateur') {
        header('Location: ../accueil.php');
        exit;
    }
    
    // verifier que l'ID est présent
    if(!isset($_GET['id']) || empty($_GET['id'])){
        die("ID utilisateur manquant !");
    }
    
    $id = (int)$_GET['id'];
    
    // verifier que l'utilisateur existe
    $query = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
    $query->execute([':id' => $id]);
    $utilisateur = $query->fetch(PDO::FETCH_ASSOC);
    
    if (!$utilisateur) {
        die("Utilisateur non trouvé !");
    }
    
    // empecher de supprimer son propre compte
    if ($_SESSION['user_id'] == $id) {
        die("Vous ne pouvez pas supprimer votre propre compte !");
    }
    
    // Traitement de la suppression
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $queryDel = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
        $queryDel->execute([':id' => $id]);
        
        header("Location: liste.php");
        exit;
    }
?>

<div class="container">
    <h2>Supprimer l'utilisateur</h2>

    <p>Êtes-vous sûr de vouloir supprimer l'utilisateur 
        "<strong><?php 
            echo htmlspecialchars($utilisateur['nom'] . ' ' . $utilisateur['prenom']); 
        ?></strong>" ?
    </p>
    <p>Cette action est irréversible !</p>

    <form method="POST">
        <button type="submit" style="background-color: red; color: white;">Oui, supprimer</button>
        <a href="liste.php"><button type="button">Annuler</button></a>
    </form>
</div>