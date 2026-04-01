<?php
session_start();

// Handle logout first, before any other checks
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /lab1/login.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header('Location: /lab1/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="dashboard-panel">
            <h2>🎉 Hoş Geldiniz!</h2>
            <p>Başarıyla giriş yaptınız.</p>
            
            <div class="user-info">
                <div class="info-item">
                    <strong>Kullanıcı Adı:</strong>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Yetki:</strong>
                    <span class="privilege-badge privilege-<?php echo htmlspecialchars($_SESSION['privilege']); ?>">
                        <?php echo htmlspecialchars($_SESSION['privilege']); ?>
                    </span>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <a href="/lab1/dashboard.php?logout=1" class="btn" style="display: inline-block; text-align: center; text-decoration: none;">Çıkış Yap</a>
            </div>
        </div>
    </div>
</body>
</html>

