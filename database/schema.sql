CREATE DATABASE IF NOT EXISTS burp_lab;
USE burp_lab;

-- Users table for privilege escalation lab
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    privilege VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample users (password: testpass123)
-- Note: Passwords are stored as base64 encoded strings
-- Password 'testpass123' encoded as base64: dGVzdHBhc3MxMjM=
INSERT INTO users (username, password, privilege) VALUES
('testuser', 'dGVzdHBhc3MxMjM=', 'user'),
('admin', 'dGVzdHBhc3MxMjM=', 'admin');

-- If passwords don't work, generate new base64 encoded passwords:
-- 1. docker exec -it burp-lab-php php /var/www/src/../database/init.php
-- 2. Or run: php database/generate_hashes.php and update manually

-- OWASP Top 10 table for XSS lab
CREATE TABLE IF NOT EXISTS owasp_top10 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL
);

-- Insert OWASP Top 10 2021 data
INSERT INTO owasp_top10 (title, description, category) VALUES
('A01:2021 – Broken Access Control', 'Access control enforces policy such that users cannot act outside of their intended permissions. Failures typically lead to unauthorized information disclosure, modification, or destruction of all data or performing a business function outside the user''s limits.', 'Access Control'),
('A02:2021 – Cryptographic Failures', 'Previously known as Sensitive Data Exposure, which is more of a broad symptom rather than a root cause. The renewed focus here is on failures related to cryptography which often leads to sensitive data exposure or system compromise.', 'Cryptography'),
('A03:2021 – Injection', 'Injection flaws, such as SQL, NoSQL, OS, and LDAP injection, occur when untrusted data is sent to an interpreter as part of a command or query. The attacker''s hostile data can trick the interpreter into executing unintended commands or accessing data without proper authorization.', 'Injection'),
('A04:2021 – Insecure Design', 'Insecure design is a broad category representing different weaknesses, expressed as "missing or ineffective control design." Insecure design is not the source of all other Top 10 risk categories. There is a difference between insecure design and insecure implementation.', 'Design'),
('A05:2021 – Security Misconfiguration', 'Security misconfiguration is the most commonly seen issue. This is commonly a result of insecure default configurations, incomplete or ad hoc configurations, open cloud storage, misconfigured HTTP headers, and verbose error messages containing sensitive information.', 'Configuration'),
('A06:2021 – Vulnerable and Outdated Components', 'Components, such as libraries, frameworks, and other software modules, run with the same privileges as the application. If a vulnerable component is exploited, such an attack can facilitate serious data loss or server takeover.', 'Components'),
('A07:2021 – Identification and Authentication Failures', 'Previously Broken Authentication, this category is sliding down from the second position and now includes Common Weaknesses Enumeration (CWE) related to identification failures. This change reflects the availability of standardized frameworks.', 'Authentication'),
('A08:2021 – Software and Data Integrity Failures', 'Software and data integrity failures relate to code and infrastructure that does not protect against integrity violations. An example of this is where an application relies upon plugins, libraries, or modules from untrusted sources, repositories, and content delivery networks (CDNs).', 'Integrity'),
('A09:2021 – Security Logging and Monitoring Failures', 'This category is to help detect, escalate, and respond to active breaches. Without logging and monitoring, breaches cannot be detected. Insufficient logging, detection, monitoring, and active response occurs any time.', 'Logging'),
('A10:2021 – Server-Side Request Forgery (SSRF)', 'SSRF flaws occur whenever a web application is fetching a remote resource without validating the user-supplied URL. It allows an attacker to coerce the application to send a crafted request to an unexpected destination, even when protected by a firewall, VPN, or another type of network access control list (ACL).', 'SSRF');

-- Comments table for Stored XSS lab (Lab 6)
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

