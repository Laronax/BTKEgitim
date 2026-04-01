document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const messageDiv = document.getElementById('message');
    
    // AJAX request with privilege parameter (default: user)
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/login.php', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            messageDiv.innerHTML = '';
            
            try {
                const response = JSON.parse(xhr.responseText);
                
                if (response.success) {
                    messageDiv.className = 'message success';
                    messageDiv.innerHTML = response.message;
                    
                    if (response.redirect) {
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                } else {
                    messageDiv.className = 'message error';
                    messageDiv.innerHTML = response.message || 'Giriş başarısız!';
                }
            } catch (e) {
                messageDiv.className = 'message error';
                messageDiv.innerHTML = 'Bir hata oluştu: ' + xhr.responseText;
            }
        }
    };
    
    // Default privilege is "user" - Burp Suite ile bunu "admin" olarak değiştirin!
    const data = {
        username: username,
        password: password,
        privilege: 'user'
    };
    
    xhr.send(JSON.stringify(data));
});

