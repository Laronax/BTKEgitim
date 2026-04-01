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

## Notlar

⚠️ **UYARI**: Bu uygulama eğitim amaçlıdır ve kasıtlı olarak zafiyetli yapılandırılmıştır. Production ortamında kullanılmamalıdır.

