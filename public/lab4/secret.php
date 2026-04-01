<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 4: Bruteforce Attack</title>
    <link rel="stylesheet" href="/style/main.css">
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="form-container">
            <h1>Lab 4: Find the Secret</h1>
            <p class="subtitle">Bruteforce saldırısı ile secret değerini bulun</p>
            
            <div id="message"></div>
            
            <form id="secretForm">
                <div class="form-group">
                    <label for="secret">Secret:</label>
                    <input type="text" id="secret" name="secret" required 
                           placeholder="Secret değerini girin...">
                </div>
                
                <button type="submit" class="btn">Kontrol Et</button>
            </form>
            
            <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 5px; border-left: 4px solid #ffc107;">
                <h3 style="margin-bottom: 10px; color: #856404;">💡 İpucu:</h3>
                <p style="color: #856404;">
                    Burp Suite Intruder özelliğini kullanarak bruteforce saldırısı gerçekleştirin. 
                    Secret değeri 4 haneli bir sayıdır (0000-9999 arası). 
                    Rate limiting olmadığı için hızlı deneme yapabilirsiniz.
                </p>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('secretForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const secret = document.getElementById('secret').value;
            const messageDiv = document.getElementById('message');
            
            // AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/api/secret.php', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    messageDiv.innerHTML = '';
                    
                    try {
                        const response = JSON.parse(xhr.responseText);
                        
                        if (response.success) {
                            messageDiv.className = 'message success';
                            messageDiv.innerHTML = '🎉 ' + response.message;
                        } else {
                            messageDiv.className = 'message error';
                            messageDiv.innerHTML = '❌ ' + response.message;
                        }
                    } catch (e) {
                        messageDiv.className = 'message error';
                        messageDiv.innerHTML = 'Bir hata oluştu: ' + xhr.responseText;
                    }
                }
            };
            
            const data = {
                secret: secret
            };
            
            xhr.send(JSON.stringify(data));
        });
    </script>
</body>
</html>






