CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    role VARCHAR(20),
    api_key VARCHAR(64)
);

INSERT INTO users (username, role, api_key) VALUES
    ('alice', 'user', 'key_alice_standard_111'),
    ('admin', 'admin', 'key_SUPER_SECRET_ADMIN_999');
