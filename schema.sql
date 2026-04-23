-- BijuAsks Database Schema
-- Run this SQL to set up the database

CREATE DATABASE IF NOT EXISTS bijuasks;
USE bijuasks;

-- Scores table
CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(50) NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Questions table for dynamic quiz
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer INT NOT NULL COMMENT '0=A, 1=B, 2=C, 3=D',
    category VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample questions (optional - will seed the database)
INSERT INTO questions (question, option_a, option_b, option_c, option_d, correct_answer, category) VALUES
-- Tech
('What does HTTP stand for?', 'HyperText Transfer Protocol', 'High-Traffic Transfer Process', 'Hyper Terminal Text Protocol', 'HyperLink Transmission Protocol', 0, 'tech'),
('Which programming language is known as the language of the web?', 'Python', 'Java', 'JavaScript', 'Ruby', 2, 'tech'),
('What does CSS stand for in web development?', 'Computer Style Sheets', 'Cascading Style Sheets', 'Creative Style System', 'Coded Style Syntax', 1, 'tech'),
('Which data structure operates on a LIFO (Last In, First Out) principle?', 'Queue', 'Linked List', 'Stack', 'Tree', 2, 'tech'),
('What is the time complexity of binary search on a sorted array?', 'O(n)', 'O(n²)', 'O(log n)', 'O(1)', 2, 'tech'),
('Which company developed the Python programming language?', 'MIT', 'Google', 'Guido van Rossum (CWI)', 'Sun Microsystems', 2, 'tech'),
('What does RAM stand for in computing?', 'Random Access Memory', 'Read Arithmetic Memory', 'Rapid Application Memory', 'Remote Access Module', 0, 'tech'),
('Which protocol is used to send email?', 'FTP', 'SMTP', 'POP3', 'SSH', 1, 'tech'),
('In a boolean expression, what does the AND operator return when both values are true?', 'false', 'null', 'true', 'undefined', 2, 'tech'),
('What does API stand for?', 'Automated Program Interface', 'Application Programming Interface', 'Advanced Protocol Integration', 'Applied Program Instruction', 1, 'tech'),
-- Science
('What is the chemical symbol for gold?', 'Gd', 'Go', 'Ag', 'Au', 3, 'science'),
('What is the speed of light in a vacuum (approximately)?', '300,000 km/s', '150,000 km/s', '450,000 km/s', '3,000 km/s', 0, 'science'),
('How many bones are in the adult human body?', '196', '206', '216', '186', 1, 'science'),
('What is the powerhouse of the cell?', 'Nucleus', 'Ribosome', 'Mitochondria', 'Golgi apparatus', 2, 'science'),
('Which planet is known as the Red Planet?', 'Jupiter', 'Venus', 'Saturn', 'Mars', 3, 'science'),
('What is the atomic number of Carbon?', '8', '4', '6', '12', 2, 'science'),
('What gas do plants absorb during photosynthesis?', 'Oxygen', 'Nitrogen', 'Carbon Dioxide', 'Hydrogen', 2, 'science'),
('What is the hardest natural substance on Earth?', 'Gold', 'Quartz', 'Iron', 'Diamond', 3, 'science'),
-- General
('What is the capital of France?', 'Berlin', 'Madrid', 'Rome', 'Paris', 3, 'general'),
('How many continents are there on Earth?', '5', '6', '7', '8', 2, 'general'),
('Who painted the Mona Lisa?', 'Michelangelo', 'Raphael', 'Leonardo da Vinci', 'Caravaggio', 2, 'general'),
('What is the largest ocean on Earth?', 'Atlantic', 'Indian', 'Arctic', 'Pacific', 3, 'general'),
('In which year did World War II end?', '1943', '1944', '1945', '1946', 2, 'general'),
('Which is the longest river in the world?', 'Amazon', 'Nile', 'Yangtze', 'Mississippi', 1, 'general'),
-- Math
('What is the value of π (pi) to two decimal places?', '3.12', '3.16', '3.14', '3.18', 2, 'math'),
('What is the square root of 144?', '11', '12', '13', '14', 1, 'math'),
('If a triangle has angles of 60° and 80°, what is the third angle?', '30°', '40°', '50°', '60°', 1, 'math'),
('What is 15% of 200?', '25', '30', '35', '40', 1, 'math'),
('Which of the following is a prime number?', '21', '27', '33', '37', 3, 'math'),
('What is 2 to the power of 10?', '512', '1024', '2048', '256', 1, 'math');