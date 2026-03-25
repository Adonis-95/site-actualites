<?php 
    include "../entete.php";
    
    // verifier que l'utilisateur est connecté ET qu'il est éditeur ou admin
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../connexion.php');
        exit;
    }
    if ($_SESSION['user_role'] != 'editeur' && $_SESSION['user_role'] != 'administrateur') {
        header('Location: ../accueil.php');
        exit;
    }
    
    // récupérer toutes les catégories
    $query = $pdo->prepare("SELECT * FROM categories");
    $query->execute();
    $categories = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2>Gestion des catégories</h2>

    <a href="ajouter.php"><button>Ajouter une catégorie</button></a>

    <table border="1" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat) { ?>
            <tr>
                <td><?php echo $cat['id']; ?></td>
                <td><?php echo $cat['nom_categorie']; ?></td>
                <td>
                    <a href="modifier.php?id=<?php echo $cat['id']; ?>"><button>Modifier</button></a>
                    <a href="supprimer.php?id=<?php echo $cat['id']; ?>"><button>Supprimer</button></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="../accueil.php"><button>Retour</button></a>
</div>