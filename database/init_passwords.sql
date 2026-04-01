-- This script sets proper password encodings for testpass123
-- Passwords are stored as base64 encoded strings
-- Password 'testpass123' encoded as base64: dGVzdHBhc3MxMjM=

-- If the default passwords don't work, run this to set new ones:
-- You can generate new base64 encoded passwords using: php database/generate_hashes.php

-- Pre-generated base64 encoding for 'testpass123' (will be regenerated on container start if needed)
UPDATE users SET password = 'dGVzdHBhc3MxMjM=' WHERE username = 'testuser';
UPDATE users SET password = 'dGVzdHBhc3MxMjM=' WHERE username = 'admin';

