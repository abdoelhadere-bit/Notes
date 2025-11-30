<?php
require_once 'config.php';

// TODO: Récupérer l'ID de la note depuis l'URL
$id = $_GET['id'];

// TODO: Récupérer les données de cette note
// SELECT * FROM notes WHERE id = ?
$stmt = $pdo->query("SELECT * FROM notes WHERE id = $id");
$item = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO: Récupérer les nouvelles données du formulaire
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $priority = $_POST['priority'];
    // TODO: Mettre à jour la note dans la base de données
    $sql = $pdo->prepare("UPDATE notes set title = ?, content = ?, category = ?, Priority = ? WHERE id = ?");
    $sql->execute([$title, $content, $category, $priority, $id]);
    // UPDATE notes SET title = ?, content = ?, category = ?, priority = ? WHERE id = ?
    header('Location: index.php');
    exit;
    // TODO: Rediriger vers index.php
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la note</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; }
        input, textarea, select { width: 100%; padding: 10px; margin: 10px 0; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>✏️ Modifier la note</h1>
    
    <!-- TODO: Pré-remplir le formulaire avec les données existantes -->
    <form method="POST">
        <label>Titre :</label>
        <input type="text" name="title" value="<?php echo  $item[0]['title']// TODO: Afficher le titre actuel  ?>" required>
        
        <label>Contenu :</label>
        <textarea name="content" rows="5" required><?php echo  $item[0]['content']// TODO: Afficher le contenu actuel ?></textarea>
        
        <label>Catégorie :</label>
        <select name="category">
            <option value="Personnel">Personnel</option>
            <option value="Travail">Travail</option>
            <option value="Idées">Idées</option>
            <!-- TODO: Sélectionner la catégorie actuelle avec selected -->
        </select>
        
        <label>Priorité :</label>
        <select name="priority">
            <option value="Basse">Basse</option>
            <option value="Moyenne">Moyenne</option>
            <option value="Haute">Haute</option>
            <!-- TODO: Sélectionner la priorité actuelle avec selected -->
        </select>
        
        <button type="submit">Modifier</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>