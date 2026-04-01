<?php
session_start();

// Handle logout first, before any other checks
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /lab5/login.php');
    exit;
}

// If user is already logged in, redirect to profile
if (isset($_SESSION['user_id'])) {
    header('Location: /lab5/profile.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 5: Username Enumeration</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="form-container">
            <h1>Lab 5: Login</h1>
            <p class="subtitle">Farklı hata mesajları ile kullanıcı adlarını tespit edin</p>
            
            <div id="message"></div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label for="username">Kullanıcı Adı:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Şifre:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn">Giriş Yap</button>
            </form>
            
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                <h3 style="margin-bottom: 10px;">Test Kullanıcıları:</h3>
                <p><strong>Kullanıcı:</strong> testuser / testpass123</p>
                <p><strong>Admin:</strong> admin / testpass123</p>
            </div>
        </div>
    </div>
    
    <script src="/js/lab5_login.js"></script>
</body>
</html>

