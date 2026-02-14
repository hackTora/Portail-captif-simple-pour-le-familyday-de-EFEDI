<?php 

    session_start();
    if (!isset($_SESSION['user_id']) && !isset($_COOKIE['logged_in'])) {
    header('Location: index.php');
    exit;
    }
    require '../config/database.php';
    $stmt = $pdo->prepare("SELECT * FROM familles");
    $stmt->execute();
    $results = $stmt->fetchAll();

// include_once('../middleware/auth.php'); 

// 1. Paramètres de pagination
$limit = 15; // Nombre de familles par page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// 2. Compter le total pour calculer le nombre de pages
$total_rows = $pdo->query("SELECT COUNT(*) FROM familles")->fetchColumn();
$total_pages = ceil($total_rows / $limit);

// 3. Récupérer les données avec pagination et recherche
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM familles 
        WHERE parent_name LIKE :search 
        ORDER BY parent_name ASC 
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$families = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include './head.php'; ?>
</head>
<body>
    <?php include './header.php'; ?>
    
    <section class="py-4">
        <div class="container">
    
            <h3 class="fw-bold mb-4" style="color: var(--color-primary);">
                Interface – Check-in
            </h3>
    
            <!-- BARRE RECHERCHE -->
            <div class="card shadow-sm border-0 p-4 mb-4">
                <form method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher partout..." value="<?= htmlspecialchars($search) ?>">
                        <button style="background-color: #004a99; color: white;" class="btn" type="submit">Rechercher</button>
                        <?php if($search): ?>
                            <a href="dashboard.php" class="btn btn-outline-secondary">Effacer</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

    
            <div class="card shadow-sm border-0 p-4">
    
                <?php if(count($families) > 0): ?>
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Parent</th>
                                <th>Métier</th>
                                <th>Statut</th>
                                <th>Code</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($families as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['parent_name']) ?></td>
                                <td><?= htmlspecialchars($row['metier']) ?></td>
                                <td>
                                    <?= $row['status'] == 'present' ? 
                                        '<span class="badge bg-success">Présent</span>' : 
                                        '<span class="badge bg-secondary">Absent</span>' ?>
                                </td>
                                <td><?= $row['unique_code'] ? htmlspecialchars($row['unique_code']) : '—' ?></td>
                                <td>
                                    <?php if($row['status'] == 'absent'): ?>
                                        <a href="checkin.php?id=<?= $row['id'] ?>"
                                           class="btn btn-sm btn-success">
                                           Valider & Générer Code
                                        </a>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning">
                        Aucune famille trouvée.
                    </div>
                <?php endif; ?>
    
            </div>
    
    
        </div>
    </section>
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                // On récupère le texte de toute la ligne
                let text = row.textContent.toLowerCase();
                // Si le texte contient la recherche, on affiche, sinon on cache
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>
</html>