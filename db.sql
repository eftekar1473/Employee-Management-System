CREATE DATABASE employee_db;

USE employee_db;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_title VARCHAR(100) NOT NULL,
     VARCHAR(20) NOT NULL UNIQUE,
    department VARCHAR(50) NOT NULL,
    salary INT NOT NULL,
    join_date DATE NOT NULL,
    phone VARCHAR(15) NOT NULL
);
