<?php 
require 'config.php';
try{
    $stmt = $pdo->query("SELECT * FROM  notes"); 
    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);  //FETCH_ASSOC ???
}catch(PDOException $e){
    die("Erreur lors de la récupération des notes : " . $e->getMessage());

}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📒 Mes Notes</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        
        .btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
            display: inline-block;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .notes-grid {
            display: grid;
            gap: 20px;
        }
        
        .note {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }
        
        .note:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        /* Bordures de couleur selon la priorité */
        .note.priority-haute {
            border-left: 5px solid #dc3545;
        }
        
        .note.priority-moyenne {
            border-left: 5px solid #ffc107;
        }
        
        .note.priority-basse {
            border-left: 5px solid #28a745;
        }
        
        .note h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1.4em;
        }
        
        .note-meta {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .category {
            background: #667eea;
            color: white;
        }
        
        .priority {
            color: white;
        }
        
        .priority-haute-badge {
            background: #dc3545;
        }
        
        .priority-moyenne-badge {
            background: #ffc107;
            color: #333;
        }
        
        .priority-basse-badge {
            background: #28a745;
        }
        
        .note-content {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .note-date {
            color: #999;
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        
        .note-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-edit {
            padding: 8px 16px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background 0.2s;
        }
        
        .btn-edit:hover {
            background: #0056b3;
        }
        
        .btn-delete {
            padding: 8px 16px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background 0.2s;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state svg {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        .empty-state h2 {
            color: #666;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #999;
            margin-bottom: 20px;
        }
        
        .stats {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📒 Mes Notes</h1>
        
        <div class="header">
            <div>
                <h2 style="color: #666;">Gestionnaire de notes</h2>
            </div>
            <a href="add.php" class="btn">➕ Nouvelle note</a>
        </div>

        <?php if(!empty($notes)):?> 

            <div class="notes-grid">
                <?php foreach($notes as $note): ?>
                    <div class="note priority-<?php echo strtolower($note['Priority']); ?>">
                        <h3><?php echo $note['title'] ?></h3>

                        <div class="note-meta">
                            <span class="badge category"><?php echo $note['category']; ?></span>
                            <span class="badge priority-<?php echo strtolower($note['Priority']); ?>-badge" ><?php echo $note['Priority']; ?></span>
                        </div>

                        <div class="note-content">
                            <?php echo nl2br($note['content']); ?>
                        </div>

                        <div class="note-actions">
                            <a href="edit.php?id=<?php echo $note['id']; ?>" class="btn-edit">✏️ Modifier</a>
                            <a href="delete.php?id=<?php echo $note['id'];?>" class="btn-delete">🗑️ Supprimer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h2>Aucune note pour le moment  </h2>
                <p>Commencez par créer votre première note !</p>
                <a href="add.php" class="btn">➕ Créer ma première note</a>
            </div>
        <?php endif; ?>
    </div>
        
</body>
</html>