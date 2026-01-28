-- ===============================================
-- Micro-SaaS To-Do Application - All-in-One SQL
-- Filename: todo_saas.sql
-- Compatible with localhost/phpMyAdmin
-- ===============================================

-- 1. Create Database
DROP DATABASE IF EXISTS todo_saas;
CREATE DATABASE todo_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todo_saas;

-- 2. Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Users
INSERT INTO users (name,email,password)
VALUES 
('Alice','alice@example.com','$2y$10$eImiTXuWVxfM37uY4JANj.Q/5JcWjZrJp8C4vIYfO/qmS5Y2/U7eW'), -- password: test123
('Bob','bob@example.com','$2y$10$eImiTXuWVxfM37uY4JANj.Q/5JcWjZrJp8C4vIYfO/qmS5Y2/U7eW'); -- password: test123

-- 3. Tasks Table
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    priority ENUM('Low','Medium','High') DEFAULT 'Medium',
    status ENUM('Pending','Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample Tasks
INSERT INTO tasks (user_id,title,description,priority,status)
VALUES
(1,'Buy groceries','Milk, Bread, Eggs','Medium','Pending'),
(1,'Finish project','Complete final module','High','Completed'),
(2,'Workout','Gym at 6pm','Low','Pending');

-- 4. Task History Table
CREATE TABLE task_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample History
INSERT INTO task_history (task_id,user_id,action)
VALUES
(1,1,'Task Created'),
(2,1,'Task Created'),
(2,1,'Task Completed'),
(3,2,'Task Created');

-- 5. Optional: Verify Tables
-- SELECT * FROM users;
-- SELECT * FROM tasks;
-- SELECT * FROM task_history;
