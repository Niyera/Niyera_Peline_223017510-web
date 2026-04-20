CREATE DATABASE student_db;

USE student_db;

CREATE TABLE students (
id INT AUTO_INCREMENT PRIMARY KEY,
first_name VARCHAR(50),
last_name VARCHAR(50),
dob VARCHAR(30),
email VARCHAR(100),
mobile VARCHAR(20),
gender VARCHAR(10),
address TEXT,
city VARCHAR(50),
pin VARCHAR(10),
state VARCHAR(50),
country VARCHAR(50),
course VARCHAR(20),

board10 VARCHAR(50),
per10 VARCHAR(10),
year10 VARCHAR(10),

board12 VARCHAR(50),
per12 VARCHAR(10),
year12 VARCHAR(10),

boardGrad VARCHAR(50),
perGrad VARCHAR(10),
yearGrad VARCHAR(10),

boardM VARCHAR(50),
perM VARCHAR(10),
yearM VARCHAR(10)
);