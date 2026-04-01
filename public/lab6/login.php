<?php
session_start();

// Handle logout first
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /lab6/login.php');
    exit;
}

// If user is already logged in, go to comments page
if (isset($_SESSION['user_id'])) {
    header('Location: /lab6/comments.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 6: Stored XSS Login</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="form-container">
            <h1>Lab 6: Login</h1>
            <p class="subtitle">Stored XSS yorum sayfasına erişmek için giriş yapın</p>
            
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
    
    <script src="/js/lab6_login.js"></script>
</body>
</html>


