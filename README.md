# Burp Suite Zafiyetli Lab Ortamı

Bu proje, Burp Suite eğitimi için hazırlanmış zafiyetli bir web uygulamasıdır. PHP ve MySQL kullanılarak geliştirilmiştir ve tüm bileşenler Docker container'larında çalışmaktadır.

## Gereksinimler

- Docker
- Docker Compose

## Kurulum

1. Projeyi klonlayın veya indirin.

2. Docker container'larını başlatın:
```bash
docker-compose up -d
```

3. (Opsiyonel) Şifre kodlamalarını güncellemek için (eğer giriş yapamazsanız):
```bash
docker exec -it burp-lab-php php /var/www/database/init.php
```

4. Tarayıcınızda `http://localhost:8080` adresine gidin.

## Lab Uygulamaları

### Lab 1: Privilege Escalation
- **Konum**: `/lab1/login.php`
- **Amaç**: AJAX request'te gönderilen privilege parametresini Burp Suite ile yakalayıp "admin" olarak değiştirerek yetki yükseltme gerçekleştirme.

**Test Kullanıcıları:**
- Username: `testuser`, Password: `testpass123`
- Username: `admin`, Password: `testpass123`

### Lab 2: Reflected XSS
- **Konum**: `/lab2/search.php`
- **Amaç**: Search parametresini hem GET hem POST ile göndererek XSS payload'ı çalıştırma.

**Örnek Payload:**
```
<script>alert('XSS')</script>
```

### Lab 3: WebSocket Chatbot
- **Konum**: `/lab3/chatbot.php`
- **Amaç**: WebSocket bağlantısı ile chatbot ile konuşma. Burp Suite ile WebSocket trafiğini yakalama ve manipüle etme.

**Notlar:**
- WebSocket sunucusu 3000 portunda çalışır
- Chatbot kullanıcıdan aldığı mesajları echo (tekrar gönderir) yapar
- Burp Suite ile WebSocket mesajlarını yakalayıp değiştirebilirsiniz

### Lab 4: Bruteforce Attack
- **Konum**: `/lab4/secret.php`
- **Amaç**: Burp Suite Intruder kullanarak bruteforce saldırısı ile secret değerini bulma.

**İpucu:**
- Secret 4 haneli bir sayıdır (0000-9999)
- Rate limiting yoktur, hızlı deneme yapılabilir

### Lab 5: Username Enumeration
- **Konum**: `/lab5/login.php`
- **Amaç**: Farklı hata mesajları ile kullanıcı adlarını tespit etme. Sistemin verdiği farklı hata mesajlarını analiz ederek geçerli kullanıcı adlarını bulun.

**Zafiyet:**
- Kullanıcı adı doğruysa: "Parola hatalı!" mesajı verilir
- Kullanıcı adı yanlışsa: "Kullanıcı adı veya parola hatalı!" mesajı verilir
- Bu farklı mesajlar, saldırganların geçerli kullanıcı adlarını tespit etmesine olanak sağlar

**Test Kullanıcıları:**
- Username: `testuser`, Password: `testpass123`
- Username: `admin`, Password: `testpass123`

## Docker Servisleri

- **Nginx**: Web sunucusu (Port: 8080)
- **PHP-FPM**: PHP işlemci
- **MySQL**: Veritabanı sunucusu (Port: 3306)
- **WebSocket**: Node.js WebSocket sunucusu (Port: 3000)

## Veritabanı Bilgileri
 
- **Host**: localhost (container dışından), mysql (container içinden)
- **Database**: burp_lab
- **Username**: labuser
- **Password**: labpass
- **Root Password**: rootpassword

## Durdurma

Docker container'larını durdurmak için:
```bash
docker-compose down
```

Verileri de silmek için:
```bash
docker-compose down -v
```

## Notlar

⚠️ **UYARI**: Bu uygulama eğitim amaçlıdır ve kasıtlı olarak zafiyetli yapılandırılmıştır. Production ortamında kullanılmamalıdır.

