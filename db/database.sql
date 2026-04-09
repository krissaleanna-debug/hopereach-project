CREATE TABLE Users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR (50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(225) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user'
);

ALTER TABLE Users ADD profile_image VARCHAR(255) NULL;


-- Program table
CREATE TABLE Programs (
    program_id INT AUTO_INCREMENT PRIMARY KEY,
    program_name VARCHAR(100),
    description TEXT,
    image VARCHAR(255),
    is_deleted TINYINT(1) DEFAULT 0
);

-- Donations table
CREATE TABLE Donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    program_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (program_id) REFERENCES Programs(program_id)
);

CREATE TABLE Volunteers (
    volunteer_id INT AUTO_INCREMENT PRIMARY KEY,
    program_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE PageContent (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page VARCHAR(50),
    section VARCHAR(50),
    content TEXT
);
INSERT INTO PageContent (page, section, content) VALUES
('home','hero_title','Connecting Help to Where It’s Needed Most'),
('home','hero_desc','HopeReach is a digital platform that makes giving simple, transparent, and impactful.'),

('home','about','HopeReach connects donors, volunteers, and communities through technology. Our goal is to make giving accessible and meaningful for everyone.'),

('home','solution','HopeReach provides a centralized platform that ensures help reaches the right people at the right time.'),

('home','feature1_title','Digital Donations'),
('home','feature1_desc','Secure and easy online giving'),

('home','feature2_title','Community Support'),
('home','feature2_desc','Helping communities in need'),

('home','feature3_title','Transparency'),
('home','feature3_desc','Clear donation tracking');
