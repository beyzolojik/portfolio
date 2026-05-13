CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE portfolio_db;

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(255) DEFAULT '',
    project_link VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO projects (title, description, technologies, project_link)
SELECT * FROM (
    SELECT
        'AI Voice Assistant' AS title,
        'A voice-enabled assistant designed to understand user commands and provide intelligent responses.' AS description,
        'Python, NLP, ML' AS technologies,
        'https://github.com/beyzolojik' AS project_link
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM projects WHERE title = 'AI Voice Assistant'
);

INSERT INTO projects (title, description, technologies, project_link)
SELECT * FROM (
    SELECT
        'Mental Health Application' AS title,
        'A digital application focused on mental wellness support with user-centered design.' AS description,
        'Java, Python, MySQL' AS technologies,
        ''
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM projects WHERE title = 'Mental Health Application'
);

