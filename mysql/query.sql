-- create database 
CREATE DATABASE IF NOT EXISTS MONIPUR_SCHOOL;
-- select database 
USE MONIPUR_SCHOOL;
-- delete database;
DROP DATABASE IF EXISTS MONIPUR_SCHOOL;

-- create table 
CREATE TABLE IF NOT EXISTS students(
  id int PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100),
  email VARCHAR(100),
  phone VARCHAR(100),
  address TEXT, 
  created_at DATETIME default now(),
  updated_at DATETIME default now()
);

-- delete table 
DROP TABLE IF EXISTS teachers;
-- add column 
ALTER TABLE students add phone VARCHAR(100);
-- delete column 
ALTER TABLE students drop column phone;

-- insert data 
INSERT INTO students(name, email, phone, address)
VALUES 
("Rashed", "rashed@gmail.com", "12345678", "Dhaka"),
("Hasan", "hasan@gmail.com", "12345678", "Barishal"),
("Khaled", "khaled@gmail.com", "12345678", "Barishal"),
("Masud", "masud@gmail.com", "12345678", "Rajshahi"),
("Nasima", "nasima@gmail.com", "12345678", "Khulna");

-- show/read all data 
SELECT * FROM students;
SELECT id, name, email FROM students;
SELECT id, name, email FROM students where address="Barishal";

-- update data 
update students set phone="01856622233", email="rashed123@gmail.com" where id=1;

-- delete data 
delete from students where id= 4;
delete from students where name="Masud";