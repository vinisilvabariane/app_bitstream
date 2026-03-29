CREATE DATABASE IF NOT EXISTS bitstream;
USE bitstream;

CREATE TABLE IF NOT EXISTS videos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    link TEXT NOT NULL,
    title VARCHAR(200) NULL,
    priority TINYINT NOT NULL,
    filial VARCHAR(50) NOT NULL,
    linkImage TEXT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(80) NOT NULL,
    username VARCHAR(200) NOT NULL,
    password VARCHAR(200) NOT NULL,
    permission TINYINT NOT NULL DEFAULT 0,
    status TINYINT NOT NULL DEFAULT 1
);

INSERT INTO users (name, username, password, permission, status)
SELECT 'Administrador Bitstream', 'admin', MD5('bitstream123'), 1, 1
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE username = 'admin'
);
