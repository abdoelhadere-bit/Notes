<?php
// Étape 1: Inclure la connexion
require 'config.php';

// Étape 2: Vérifier si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Étape 3: Récupérer les données du formulaire
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category = $_POST['category'];
        $Priority = $_POST['Priority'];
    try{
        // Étape 4: Insérer dans la base de données
        $stmt = $pdo->query("INSERT INTO notes (title, content, category, Priority) VALUEs ('$title', '$content', '$category', '$Priority')");
    }catch(PDOexception $e){
        die("Erreur lors de l'insertion : " .$e->getmessage());
    }
    
    // Étape 5: Rediriger vers index.php
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une note</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-cancel {
            background: #6c757d;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Ajouter une note</h1>
        
        <!-- Étape 6: Créer le formulaire -->
        <form method="POST">
            
            <label>Titre :</label>
            <!-- TODO: Input type text pour le titre -->
             <input type="text" name="title" placeholder="Title" required>
            <!-- name="title" required -->
            
            <label>Contenu :</label>
            <!-- TODO: Textarea pour le contenu -->
             <input type="text" name="content" placeholder="Content" required>
            <!-- name="content" required -->
            
            <label>Catégorie :</label>
            <!-- TODO: Select pour la catégorie -->
            <!-- name="category" -->
            <!-- Options: Personnel, Travail, Idées -->
             <select name="category" id="">
                <option value="Personnel">Personnel</option>
                <option value="Travail">Travail</option>
                <option value="Idée">Idées</option>
             </select>
            
            <label>Priorité :</label>
            <!-- TODO: Select pour la priorité -->
            <!-- name="priority" -->
            <!-- Options: Basse, Moyenne (selected), Haute -->
             <select name="Priority">
                <option value="Basse">Basse</option>
                <option value="Moyenne">Moyenne</option>
                <option value="Haute">Haute</option>
             </select>
            
            <div class="btn-group">
                <!-- TODO: Bouton de soumission -->
                <button class="" type="submit">Enregistrer</button>
                <!-- TODO: Lien pour annuler et retourner à index.php -->
                 <a href="index.php">Retourner Vers L'acceuil</a>
            </div>
            
        </form>
    </div>
</body>
</html>