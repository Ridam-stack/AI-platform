-- AI Platform Database Schema
-- Create database if not exists
CREATE DATABASE IF NOT EXISTS ai_platform;
USE ai_platform;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    plan VARCHAR(50) DEFAULT 'free',
    credits INT DEFAULT 100,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'suspended', 'banned') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Plans table
CREATE TABLE plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    credits INT NOT NULL,
    daily_limit INT DEFAULT NULL,
    features TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default plans
INSERT INTO plans (name, price, credits, daily_limit, features) VALUES
('Free', 0.00, 100, 50, 'Basic models, Watermarked images, Limited daily credits'),
('Pro', 29.99, 2000, 500, 'Faster generation, No watermark, Priority support'),
('Master', 99.99, 10000, 2000, 'Advanced models, Priority queue, Premium features'),
('Godly', 299.99, 50000, NULL, 'Unlimited credits, All features unlocked, Early access');

-- Generations table
CREATE TABLE generations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('code', 'image', 'blueprint', 'text', 'prompt') NOT NULL,
    prompt TEXT NOT NULL,
    result LONGTEXT,
    credits_used INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Transactions table
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    payment_method VARCHAR(100),
    transaction_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE SET NULL
);

-- Admin logs table
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    target_user_id INT,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User sessions table
CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) UNIQUE NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- API keys table for external integrations
CREATE TABLE api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    key_name VARCHAR(100) NOT NULL,
    api_key VARCHAR(255) UNIQUE NOT NULL,
    permissions TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_generations_user_id ON generations(user_id);
CREATE INDEX idx_generations_type ON generations(type);
CREATE INDEX idx_generations_created_at ON generations(created_at);
CREATE INDEX idx_transactions_user_id ON transactions(user_id);
CREATE INDEX idx_transactions_status ON transactions(payment_status);
CREATE INDEX idx_admin_logs_admin_id ON admin_logs(admin_id);
CREATE INDEX idx_admin_logs_created_at ON admin_logs(created_at);

-- Create default admin user (password: admin123)
INSERT INTO users (name, email, password, plan, credits, role, status, email_verified) VALUES
('Admin', 'admin@aiplatform.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Godly', 50000, 'admin', 'active', TRUE);

-- Create triggers for credit management
DELIMITER //
CREATE TRIGGER before_generation 
BEFORE INSERT ON generations
FOR EACH ROW
BEGIN
    DECLARE user_credits INT;
    SELECT credits INTO user_credits FROM users WHERE id = NEW.user_id;
    
    IF user_credits < NEW.credits_used THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Insufficient credits';
    END IF;
END//

CREATE TRIGGER after_generation
AFTER INSERT ON generations
FOR EACH ROW
BEGIN
    UPDATE users 
    SET credits = credits - NEW.credits_used 
    WHERE id = NEW.user_id;
END//
DELIMITER ;

-- Create view for user statistics
CREATE VIEW user_stats AS
SELECT 
    u.id,
    u.name,
    u.email,
    u.plan,
    u.credits,
    COUNT(g.id) as total_generations,
    SUM(g.credits_used) as total_credits_used,
    MAX(g.created_at) as last_generation,
    u.created_at as joined_date
FROM users u
LEFT JOIN generations g ON u.id = g.user_id
GROUP BY u.id, u.name, u.email, u.plan, u.credits, u.created_at;

-- Create view for admin dashboard
CREATE VIEW admin_dashboard AS
SELECT 
    COUNT(DISTINCT u.id) as total_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'free' THEN u.id END) as free_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'Pro' THEN u.id END) as pro_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'Master' THEN u.id END) as master_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'Godly' THEN u.id END) as godly_users,
    COUNT(g.id) as total_generations,
    SUM(g.credits_used) as total_credits_consumed,
    SUM(t.amount) as total_revenue,
    COUNT(DISTINCT CASE WHEN t.payment_status = 'completed' THEN t.id END) as completed_transactions
FROM users u
LEFT JOIN generations g ON u.id = g.user_id
LEFT JOIN transactions t ON u.id = t.user_id AND t.payment_status = 'completed';
