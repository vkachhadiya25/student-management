
CREATE DATABASE student_db;
USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(50) NOT NULL,
    semester INT NOT NULL,
    phone VARCHAR(15) NOT NULL
);

INSERT INTO students
(name,email,course,semester,phone)
VALUES
('Rahul Patel','rahul@gmail.com','MCA',1,'9876543210'),
('Riya Shah','riya@gmail.com','BCA',3,'9876543211');
