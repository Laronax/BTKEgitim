<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burp Suite Lab Ortamı</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <h1>🔒 Burp Suite Zafiyetli Lab</h1>
        <p class="subtitle">Eğitim amaçlı hazırlanmış zafiyetli web uygulamaları</p>
        
        <div class="lab-grid">
            <a href="/lab1/login.php" class="lab-card">
                <h2>Lab 1: Privilege Escalation</h2>
                <p>AJAX request'te privilege parametresini değiştirerek yetki yükseltme saldırısı gerçekleştirin. Burp Suite Proxy ile request'i yakalayın ve privilege değerini "admin" olarak değiştirin.</p>
            </a>
            
            <a href="/lab2/search.php" class="lab-card">
                <h2>Lab 2: Reflected XSS</h2>
                <p>Search parametresini kullanarak Reflected XSS saldırısı gerçekleştirin. Hem GET hem POST request'leri ile XSS payload'ı çalıştırın.</p>
            </a>
            
            <a href="/lab3/chatbot.php" class="lab-card">
                <h2>Lab 3: WebSocket Chatbot</h2>
                <p>WebSocket bağlantısı ile chatbot ile konuşun. Burp Suite ile WebSocket trafiğini yakalayın ve manipüle edin.</p>
            </a>
            
            <a href="/lab4/secret.php" class="lab-card">
                <h2>Lab 4: Bruteforce Attack</h2>
                <p>Burp Suite Intruder ile bruteforce saldırısı gerçekleştirin. Rate limiting olmadan secret değerini bulun.</p>
            </a>
            
            <a href="/lab5/login.php" class="lab-card">
                <h2>Lab 5: Username Enumeration</h2>
                <p>Farklı hata mesajları ile kullanıcı adlarını tespit edin. Sistemin verdiği farklı hata mesajlarını analiz ederek geçerli kullanıcı adlarını bulun.</p>
            </a>
            
            <a href="/lab6/login.php" class="lab-card">
                <h2>Lab 6: Stored XSS (Yorum Sistemi)</h2>
                <p>Giriş gerektiren bir yorum sisteminde Stored XSS zafiyetini istismar edin. Yorumlar veritabanında saklanır ve filtrelenmeden görüntülenir.</p>
            </a>
        </div>
    </div>
</body>
</html>

