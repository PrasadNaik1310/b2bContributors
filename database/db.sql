CREATE TABLE contributors(
    id INT AUTO_INCREMENT PRIMARY KEY,
    unique_id VARCHAR(64) NOT NULL UNIQUE, 
    name VARCHAR(100) NOT NULL,
    role VARCHAR(50) ,
    linkedin VARCHAR(100),
    avatar_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contributors (unique_id, name, role) VALUES
('user_001', 'Prasad Naik', 'BackendDeveloper'),
('user_002', 'XYQQ', 'Frontend Developer'),
('user_003', 'ewbriubg', 'Dev.');