<?php 
    include "../entete.php";
    
    // verifier que l'utilisateur est connecte et qu'il est admin
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../connexion.php');
        exit;
    }
    if ($_SESSION['user_role'] != 'administrateur') {
        header('Location: ../accueil.php');
        exit;
    }
    
    // recuperer tous les utilisateurs
    $query = $pdo->prepare("SELECT * FROM utilisateurs");
    $query->execute();
    $utilisateurs = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2>Gestion des utilisateurs</h2>
    
    <a href="ajouter.php"><button>Ajouter un utilisateur</button></a>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Login</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['nom']); ?></td>
                <td><?php echo htmlspecialchars($user['prenom']); ?></td>
                <td><?php echo htmlspecialchars($user['login']); ?></td>
                <td><?php echo $user['role']; ?></td>
                <td>
                    <a href="modifier.php?id=<?php echo $user['id']; ?>"><button>Modifier</button></a>
                    <a href="supprimer.php?id=<?php echo $user['id']; ?>"><button class="danger">Supprimer</button></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <a href="../accueil.php"><button>Retour à l'accueil</button></a>
</div>