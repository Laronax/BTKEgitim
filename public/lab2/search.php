<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 2: Reflected XSS</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="form-container">
            <h1>Lab 2: OWASP Top 10 Arama</h1>
            <p class="subtitle">Search parametresi ile Reflected XSS saldırısı gerçekleştirin</p>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="search">Arama Terimi:</label>
                    <input type="text" id="search" name="search" 
                           value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : (isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''); ?>" 
                           placeholder="OWASP Top 10'da ara...">
                </div>
                
                <button type="submit" class="btn">Ara</button>
            </form>
            
            <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 5px; border-left: 4px solid #ffc107;">
                <h3 style="margin-bottom: 10px; color: #856404;">💡 İpucu:</h3>
                <p style="color: #856404;">
                    Form POST ile gönderilir, ancak backend hem GET hem POST isteklerini kabul eder. 
                    URL'de <code>?search=&lt;script&gt;alert('XSS')&lt;/script&gt;</code> şeklinde XSS payload'ı deneyin.
                </p>
            </div>
        </div>
        
        <?php
        // Get search parameter from either POST or GET
        require_once __DIR__ . '/../../src/db.php';
        $search = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            $search = $_POST['search'];
        } elseif (isset($_GET['search'])) {
            $search = $_GET['search'];
        }
        
        if (!empty($search)) {
            $conn = getDBConnection();
            
            // Search in database
            $searchTerm = '%' . $search . '%';
            $stmt = $conn->prepare("SELECT id, title, description, category FROM owasp_top10 WHERE title LIKE ? OR description LIKE ?");
            $stmt->bind_param("ss", $searchTerm, $searchTerm);
            $stmt->execute();
            $result = $stmt->get_result();
            
            echo '<div style="margin-top: 30px; padding: 0 40px 40px;">';
            echo '<h2>Arama Sonuçları</h2>';
            
            // VULNERABILITY: Direct output without HTML escaping
            // The search term is reflected directly in the page, allowing XSS
            echo '<p>Arama terimi: <strong>' . $search . '</strong></p>';
            
            if ($result->num_rows > 0) {
                echo '<div class="search-results">';
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="result-item">';
                    // VULNERABILITY: Highlighting search term without escaping
                    // If search contains HTML/JS, it will be executed
                    $highlightedTitle = str_ireplace($search, '<span class="highlight">' . $search . '</span>', $row['title']);
                    $highlightedDesc = str_ireplace($search, '<span class="highlight">' . $search . '</span>', $row['description']);
                    
                    echo '<h3>' . $highlightedTitle . '</h3>';
                    echo '<p><strong>Kategori:</strong> ' . htmlspecialchars($row['category']) . '</p>';
                    echo '<p>' . $highlightedDesc . '</p>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo '<p>Arama sonucu bulunamadı.</p>';
            }
            
            echo '</div>';
            
            $stmt->close();
            $conn->close();
        }
        ?>
    </div>
</body>
</html>

