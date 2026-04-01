<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 3: WebSocket Chatbot</title>
    <link rel="stylesheet" href="/style/main.css">
    <style>
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .chat-messages {
            height: 400px;
            overflow-y: auto;
            border: 2px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            background: #f8f9fa;
        }
        
        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 5px;
        }
        
        .message.user {
            background: #667eea;
            color: white;
            text-align: right;
        }
        
        .message.bot {
            background: #e9ecef;
            color: #333;
        }
        
        .message.system {
            background: #fff3cd;
            color: #856404;
            text-align: center;
            font-size: 0.9em;
        }
        
        .chat-input-container {
            display: flex;
            gap: 10px;
        }
        
        .chat-input-container input {
            flex: 1;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
        }
        
        .chat-input-container button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }
        
        .chat-input-container button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .status {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        
        .status.connected {
            background: #d4edda;
            color: #155724;
        }
        
        .status.disconnected {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status.connecting {
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Ana Sayfaya Dön</a>
        
        <div class="chat-container">
            <h1>Lab 3: WebSocket Chatbot</h1>
            <p class="subtitle">WebSocket bağlantısı ile chatbot ile konuşun</p>
            
            <div id="status" class="status disconnected">Bağlantı kesildi</div>
            
            <div id="chatMessages" class="chat-messages"></div>
            
            <div class="chat-input-container">
                <input type="text" id="messageInput" placeholder="Mesajınızı yazın..." disabled>
                <button id="sendButton" onclick="sendMessage()" disabled>Gönder</button>
            </div>
            
            <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 5px; border-left: 4px solid #ffc107;">
                <h3 style="margin-bottom: 10px; color: #856404;">💡 İpucu:</h3>
                <p style="color: #856404;">
                    Burp Suite ile WebSocket trafiğini yakalayabilir ve manipüle edebilirsiniz. 
                    WebSocket mesajlarını değiştirerek saldırılar gerçekleştirebilirsiniz.
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // WebSocket bağlantısı
        let ws;
        let reconnectAttempts = 0;
        const maxReconnectAttempts = 5;
        
        // WebSocket sunucu adresi
        // VULNERABILITY: WebSocket trafiği Burp Suite ile yakalanabilir
        const wsHost = window.location.hostname;
        const wsPort = '3000';
        const wsUrl = `ws://${wsHost}:${wsPort}`;
        
        const chatMessages = document.getElementById('chatMessages');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const statusDiv = document.getElementById('status');
        
        function updateStatus(status, message) {
            statusDiv.className = `status ${status}`;
            statusDiv.textContent = message;
        }
        
        function addMessage(message, type = 'bot') {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;
            messageDiv.textContent = message;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        function connect() {
            updateStatus('connecting', 'Bağlanılıyor...');
            
            try {
                ws = new WebSocket(wsUrl);
                
                ws.onopen = function() {
                    updateStatus('connected', 'Bağlandı');
                    reconnectAttempts = 0;
                    messageInput.disabled = false;
                    sendButton.disabled = false;
                    addMessage('WebSocket bağlantısı kuruldu!', 'system');
                };
                
                ws.onmessage = function(event) {
                    const data = JSON.parse(event.data);
                    if (data.type === 'message') {
                        addMessage(data.message, 'bot');
                    }
                };
                
                ws.onerror = function(error) {
                    console.error('WebSocket error:', error);
                    updateStatus('disconnected', 'Bağlantı hatası');
                };
                
                ws.onclose = function() {
                    updateStatus('disconnected', 'Bağlantı kesildi');
                    messageInput.disabled = true;
                    sendButton.disabled = true;
                    
                    // Yeniden bağlanmayı dene
                    if (reconnectAttempts < maxReconnectAttempts) {
                        reconnectAttempts++;
                        setTimeout(connect, 2000);
                    } else {
                        addMessage('Bağlantı kurulamadı. Sayfayı yenileyin.', 'system');
                    }
                };
            } catch (error) {
                console.error('Connection error:', error);
                updateStatus('disconnected', 'Bağlantı hatası: ' + error.message);
            }
        }
        
        function sendMessage() {
            const message = messageInput.value.trim();
            if (!message || !ws || ws.readyState !== WebSocket.OPEN) {
                return;
            }
            
            // Mesajı gönder
            ws.send(JSON.stringify({
                type: 'message',
                message: message
            }));
            
            // Mesajı ekranda göster
            addMessage(message, 'user');
            messageInput.value = '';
        }
        
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
        
        // Sayfa yüklendiğinde bağlan
        connect();
    </script>
</body>
</html>

