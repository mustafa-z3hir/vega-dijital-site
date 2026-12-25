CREATE DATABASE IF NOT EXISTS vega_site
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE vega_site;

-- ADMINS

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(150),
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('SUPER_ADMIN','ADMIN','EDITOR','VIEWER') DEFAULT 'VIEWER',
    last_login DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- VISITORS

CREATE TABLE visitors (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45),
    country VARCHAR(100),
    city VARCHAR(100),
    os VARCHAR(100),
    browser VARCHAR(100),
    device VARCHAR(50),
    screen_resolution VARCHAR(50),
    user_agent TEXT,
    referrer TEXT,
    session_id VARCHAR(255),
    first_visit DATETIME,
    last_visit DATETIME
);

-- PAGE VIEWS

CREATE TABLE page_views (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    visitor_id BIGINT,
    page VARCHAR(255),
    time_spent INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (visitor_id)
    REFERENCES visitors(id)
    ON DELETE CASCADE
);

-- CLICKS

CREATE TABLE clicks (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    visitor_id BIGINT,
    element_name VARCHAR(255),
    page VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (visitor_id)
    REFERENCES visitors(id)
    ON DELETE CASCADE
);

-- REQUESTS

CREATE TABLE requests (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45),
    endpoint VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- BANS

CREATE TABLE bans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45),
    reason TEXT,
    banned_until DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ADMIN LOGS

CREATE TABLE admin_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    action TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ERROR LOGS

CREATE TABLE error_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    error_code INT,
    page VARCHAR(255),
    ip VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SETTINGS

CREATE TABLE settings (
    id INT PRIMARY KEY DEFAULT 1,

    site_title VARCHAR(255),
    site_email VARCHAR(255),
    site_phone VARCHAR(100),

    maintenance_mode TINYINT(1) DEFAULT 0,
    maintenance_message TEXT,
    maintenance_end DATETIME NULL,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
);

-- CONTACT FORMS

CREATE TABLE contact_forms (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150),
    email VARCHAR(150),
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT,

    status ENUM(
        'NEW',
        'IN_PROGRESS',
        'COMPLETED'
    ) DEFAULT 'NEW',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- MAINTENANCE LOGS

CREATE TABLE maintenance_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    action VARCHAR(50),
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO settings (id, site_title)
VALUES (1, 'Vega Dijital');