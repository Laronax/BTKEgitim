<?php
session_start();

// Handle logout first, before any other checks
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /lab5/login.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header('Location: /lab5/login.php');
    exit;
}

require_once __DIR__ . '/../../src/db.php';

// Get user details from database
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT id, username, privilege, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="dashboard-panel">
            <h2>🎉 Profil Sayfası</h2>
            <p>Başarıyla giriş yaptınız.</p>
            
            <div class="user-info">
                <div class="info-item">
                    <strong>Kullanıcı ID:</strong>
                    <span><?php echo htmlspecialchars($user['id']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Kullanıcı Adı:</strong>
                    <span><?php echo htmlspecialchars($user['username']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Yetki:</strong>
                    <span class="privilege-badge privilege-<?php echo htmlspecialchars($user['privilege']); ?>">
                        <?php echo htmlspecialchars($user['privilege']); ?>
                    </span>
                </div>
                <div class="info-item">
                    <strong>Kayıt Tarihi:</strong>
                    <span><?php echo htmlspecialchars($user['created_at']); ?></span>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <a href="/lab5/profile.php?logout=1" class="btn" style="display: inline-block; text-align: center; text-decoration: none;">Çıkış Yap</a>
            </div>
        </div>
    </div>
</body>
</html>

