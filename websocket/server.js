const WebSocket = require('ws');

// WebSocket sunucusu 3000 portunda başlatılıyor
const wss = new WebSocket.Server({ port: 3000 });

console.log('WebSocket sunucusu 3000 portunda başlatıldı...');

wss.on('connection', function connection(ws, req) {
    const clientIp = req.socket.remoteAddress;
    console.log(`Yeni bağlantı: ${clientIp}`);
    
    // VULNERABILITY: No authentication, no rate limiting, no input validation
    // WebSocket mesajları direkt işleniyor, güvenlik kontrolü yok
    
    // Bağlantı kurulduğunda hoş geldin mesajı gönder
    ws.send(JSON.stringify({
        type: 'message',
        message: 'Merhaba! Ben bir echo chatbot\'um. Gönderdiğiniz mesajları tekrar göndereceğim.'
    }));
    
    // Mesaj alındığında
    ws.on('message', function incoming(data) {
        try {
            const message = JSON.parse(data);
            
            // VULNERABILITY: No input validation or sanitization
            // Message content is directly echoed back without any checks
            if (message.type === 'message' && message.message) {
                console.log(`Mesaj alındı: ${message.message}`);
                
                // Echo: Kullanıcının mesajını tekrar gönder
                // VULNERABILITY: Could be exploited for XSS, injection, etc.
                ws.send(JSON.stringify({
                    type: 'message',
                    message: message.message // Direct echo, no sanitization
                }));
            }
        } catch (error) {
            console.error('Mesaj işleme hatası:', error);
            ws.send(JSON.stringify({
                type: 'error',
                message: 'Mesaj işlenemedi'
            }));
        }
    });
    
    // Bağlantı kapandığında
    ws.on('close', function() {
        console.log(`Bağlantı kapatıldı: ${clientIp}`);
    });
    
    // Hata durumunda
    ws.on('error', function(error) {
        console.error('WebSocket hatası:', error);
    });
});

// Graceful shutdown
process.on('SIGTERM', function() {
    console.log('WebSocket sunucusu kapatılıyor...');
    wss.close();
    process.exit(0);
});






