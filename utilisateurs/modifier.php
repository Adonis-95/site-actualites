<?php 
    include "../entete.php";
    
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../connexion.php');
        exit;
    }
    if ($_SESSION['user_role'] != 'administrateur') {
        header('Location: ../accueil.php');
        exit;
    }
    
    $id = $_GET['id'];
    
    $query = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
    $query->execute([':id' => $id]);
    $utilisateur = $query->fetch(PDO::FETCH_ASSOC);
    
    if (!$utilisateur) {
        die("Utilisateur non trouvé !");
    }
    
    $message = "";
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';
        
        if (empty($nom) || empty($prenom) || empty($login) || empty($role)) {
            $message = "Nom, Prénom, Login et Rôle sont obligatoires !";
        } else {
            // Si un nouveau mot de passe est entré, le hasher
            if (!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $queryUpdate = $pdo->prepare("UPDATE utilisateurs SET nom = :nom, prenom = :prenom, login = :login, mot_de_passe = :password, role = :role WHERE id = :id");
                $queryUpdate->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':login' => $login,
                    ':password' => $hashedPassword,
                    ':role' => $role,
                    ':id' => $id
                ]);
            } else {
                // Sinon, garder l'ancien mot de passe
                $queryUpdate = $pdo->prepare("UPDATE utilisateurs SET nom = :nom, prenom = :prenom, login = :login, role = :role WHERE id = :id");
                $queryUpdate->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':login' => $login,
                    ':role' => $role,
                    ':id' => $id
                ]);
            }
            $message = "Utilisateur modifié avec succès !";
            header('Location: liste.php');
            exit;
        }
    }
?>

<div class="container">
    <h2>Modifier l'utilisateur</h2>

    <?php if ($message) { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="nom" value="<?php echo $utilisateur['nom']; ?>" required>
        <input type="text" name="prenom" value="<?php echo $utilisateur['prenom']; ?>" required>
        <input type="text" name="login" value="<?php echo $utilisateur['login']; ?>" required>
        <input type="password" name="password" placeholder="Laisser vide pour garder le mot de passe actuel">
        
        <select name="role" required>
            <option value="">-- Sélectionner un rôle --</option>
            <option value="visiteur" <?php echo ($utilisateur['role'] == 'visiteur') ? 'selected' : ''; ?>>Visiteur</option>
            <option value="editeur" <?php echo ($utilisateur['role'] == 'editeur') ? 'selected' : ''; ?>>Éditeur</option>
            <option value="administrateur" <?php echo ($utilisateur['role'] == 'administrateur') ? 'selected' : ''; ?>>Administrateur</option>
        </select>
        
        <button type="submit">Modifier</button>
    </form>

    <a href="liste.php"><button>Retour à la liste</button></a>
</div>