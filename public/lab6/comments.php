<?php
session_start();

// Giriş kontrolü
if (!isset($_SESSION['user_id'])) {
    header('Location: /lab6/login.php');
    exit;
}

require_once __DIR__ . '/../../src/db.php';

$conn = getDBConnection();

// Yorum ekleme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];
    $userId = $_SESSION['user_id'];

    if (!empty($comment)) {
        $stmt = $conn->prepare("INSERT INTO comments (user_id, comment) VALUES (?, ?)");
        $stmt->bind_param("is", $userId, $comment);
        $stmt->execute();
        $stmt->close();
    }

    // POST-Redirect-GET
    header('Location: /lab6/comments.php');
    exit;
}

// Yorumları çek
$comments = [];
$stmt = $conn->prepare("
    SELECT c.id, c.comment, c.created_at, u.username
    FROM comments c
    JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC, c.id DESC
");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $comments[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 6: Stored XSS Yorumlar</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="dashboard-panel">
            <h2>💬 Lab 6: Stored XSS Yorum Sayfası</h2>
            <p>Bu sayfaya yalnızca giriş yapan kullanıcılar erişebilir. Yorumlar veritabanında kaydedilir ve sayfada filtrelenmeden görüntülenir.</p>
            
            <div style="margin-top: 15px; padding: 15px; background: #fff3cd; border-radius: 5px; border-left: 4px solid #ffc107;">
                <h3 style="margin-bottom: 10px; color: #856404;">💡 İpucu:</h3>
                <p style="color: #856404;">
                    Stored XSS için bir yorum olarak 
                    <code>&lt;script&gt;alert('XSS - Lab 6')&lt;/script&gt;</code> 
                    gibi bir payload ekleyin. Yorum kaydedilecek ve her görüntülemede çalışacaktır.
                </p>
            </div>

            <div style="margin-top: 25px;">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="comment">Yorumunuz:</label>
                        <textarea id="comment" name="comment" rows="3" required placeholder="Yorumunuzu (veya XSS payload'ınızı) yazın..."></textarea>
                    </div>
                    <button type="submit" class="btn">Yorumu Gönder</button>
                </form>
            </div>

            <div style="margin-top: 30px;">
                <h3>Son Yorumlar</h3>
                <?php if (count($comments) === 0): ?>
                    <p>Henüz yorum yok. İlk yorumu siz yapın.</p>
                <?php else: ?>
                    <div class="comment-list">
                        <?php foreach ($comments as $c): ?>
                            <div class="comment-item" style="margin-top: 15px; padding: 10px 15px; background: #f8f9fa; border-radius: 5px;">
                                <div style="font-size: 0.9em; color: #555;">
                                    <strong><?php echo htmlspecialchars($c['username']); ?></strong>
                                    <span style="margin-left: 10px;">
                                        <?php echo htmlspecialchars($c['created_at']); ?>
                                    </span>
                                </div>
                                <div class="comment-content" style="margin-top: 8px;">
                                    <?php
                                    // VULNERABILITY: Stored XSS
                                    // Yorum içeriği herhangi bir filtreleme veya escaping olmadan direkt basılıyor
                                    echo $c['comment'];
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div style="margin-top: 30px;">
                <a href="/lab6/login.php?logout=1" class="btn" style="display: inline-block; text-align: center; text-decoration: none;">Çıkış Yap</a>
            </div>
        </div>
    </div>
</body>
</html>


