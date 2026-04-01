<?php
session_start();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /lab1/login.php');
    exit;
}

if (!isset($_SESSION['privilege']) || $_SESSION['privilege'] !== 'admin') {
    header('Location: /lab1/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="admin-panel">
            <h2>🎉 Admin Paneline Hoş Geldiniz!</h2>
            <p>Başarılı! Privilege escalation saldırısı gerçekleştirdiniz.</p>
            <p><strong>Kullanıcı:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p><strong>Yetki:</strong> <?php echo htmlspecialchars($_SESSION['privilege']); ?></p>
            
            <div style="margin-top: 20px;">
                <a href="/lab1/admin.php?logout=1" class="btn" style="display: inline-block; text-align: center; text-decoration: none;">Çıkış Yap</a>
            </div>
        </div>
    </div>
</body>
</html>

