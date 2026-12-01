# MySQL Practice in the Terminal: Creating a Database, Tables and Columns

This repository documents my MySQL practice using only the Terminal (command line) on my Mac. XAMPP's MySQL module runs MariaDB, a database that is compatible with MySQL, which is why the Terminal shows the name MariaDB. I built a small **attendance** database from scratch, changed its tables, and added test data. Each screenshot below is explained step by step.

## Overview of what I did

| Step | What I did | Screenshot |
|------|-----------|------------|
| 1 | Started XAMPP's MySQL server, opened the MariaDB prompt from Terminal and listed the databases | Img1 |
| 2 | Created the `attendance` database, selected it, and created three tables: `students`, `courses`, `attendanceRecord` | Img2 |
| 3 | Listed the tables, added new columns with `ALTER TABLE ... ADD`, placed a column with `AFTER`, and renamed a column with `CHANGE` (including one error I fixed) | Img3 |
| 4 | Checked every table with `DESCRIBE` and changed a column size with `MODIFY` | Img4 |
| 5 | Opened a new session, inserted rows into `students` and displayed them with `SELECT *` | Img5 |

**Tools used:** XAMPP (MySQL module), MariaDB 10.4.28, macOS Terminal.

**Concepts practiced:** creating a database, creating tables, data types (`INT`, `VARCHAR`, `DATE`), primary keys with `AUTO_INCREMENT`, adding columns, positioning a column with `AFTER`, renaming a column with `CHANGE`, resizing a column with `MODIFY`, inspecting a table with `DESCRIBE`, inserting rows with `INSERT INTO`, and reading rows with `SELECT`.

**The design of the attendance database**

| Table | Columns |
|-------|---------|
| `students` | id, name, gender, phone, email |
| `courses` | id, courseName, lecturer, courseCode |
| `attendanceRecord` | id, studentId, courseId, classDate, status, notes |

The `attendanceRecord` table holds `studentId` and `courseId` so that each attendance entry can point to one student and one course.

---

## Image 1: Connecting to MariaDB and listing the databases

![Image 1](Img1.png)

**1. Starting the MariaDB client**

```
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p
```

XAMPP keeps its own copy of the `mysql` program, so I run it with its full path. `-u root` means I log in as the `root` user, and `-p` tells it to ask for a password. The `Enter password:` line appears, and I pressed Enter because XAMPP's root user has no password by default.

**2. The welcome message**

The line `Welcome to the MariaDB monitor` confirms the login worked. `Your MariaDB connection id is 18` is the number of this connection, and `Server version: 10.4.28-MariaDB` shows which version XAMPP is running. The last line of the message reminds me that commands end with `;` and that `\c` cancels a command that is not finished.

**3. Listing the databases**

```
show databases;
```

The result shows 7 databases. `information_schema`, `mysql`, `performance_schema`, `phpmyadmin` and `test` are created by XAMPP and MariaDB. `ca233` and `library` are databases I created in earlier practice. The line `7 rows in set (0.001 sec)` says 7 results came back in about one thousandth of a second. At this point there is no `attendance` database yet, which is why the next screenshot creates it.

---

## Image 2: Creating the database and three tables

![Image 2](Img2.png)

**1. Creating and selecting the database**

```
create database attendance;
use attendance;
```

`Query OK, 1 row affected` means MariaDB created the database. `Database changed` means that all the following commands now run inside `attendance`.

**2. The `students` table**

```
create table students(
    id int auto_increment primary key,
    name varchar(100),
    gender varchar(6),
    phone varchar(20));
```

`id` is a whole number that counts up by itself (`auto_increment`) and is the primary key, so every student has a unique number. `name`, `gender` and `phone` are text columns (`varchar`) with a maximum length in brackets. The `->` symbols at the start of each line are not part of the command. MariaDB shows them while it waits for me to finish the command with a `;`. `Query OK, 0 rows affected` is the normal result when a table is created.

**3. The `courses` table**

```
create table courses(
    id int auto_increment primary key,
    name varchar(100),
    courseCode varchar(10));
```

It has an automatic `id`, the course `name` and a short `courseCode`.

**4. The `attendanceRecord` table**

```
create table attendanceRecord (
    id int auto_increment primary key,
    studentId int,
    courseId int,
    classDate date,
    status varchar(10));
```

Each row in this table records one student in one class. `studentId` and `courseId` are whole numbers that will hold the ids from the other two tables. `classDate` uses the `date` type, and `status` holds a short word such as Present or Absent.

---

## Image 3: Listing tables and changing them with ALTER TABLE

![Image 3](Img3.png)

**1. Checking the tables**

```
show tables;
```

The result lists `attendanceRecord`, `courses` and `students`, so all three tables from Image 2 exist.

**2. Adding columns**

```
alter table students add email varchar(100);
alter table courses add lecturer varchar(100) after name;
alter table attendanceRecord add notes varchar(100);
```

`ALTER TABLE ... ADD` adds a new column to an existing table. By default a new column goes at the end. In the second command, `after name` places `lecturer` right after the `name` column instead. `Records: 0 Duplicates: 0 Warnings: 0` shows that the table had no rows to rearrange and nothing went wrong.

**3. An error, and how I fixed it**

```
alter table courses change name courseName;
```

This gave `ERROR 1064 (42000)`, a syntax error. The reason is that `CHANGE` needs the column's data type repeated after the new name, and I left it out. I fixed it by running the command again with the type:

```
alter table courses change name courseName varchar(100);
```

`Query OK` shows it worked. This taught me that `CHANGE` renames a column and also redefines it, while the data in the column stays safe.

---

## Image 4: Checking the structure with DESCRIBE

![Image 4](Img4.png)

**1. The `courses` table**

```
describe courses;
```

`DESCRIBE` shows the structure of a table. The columns of the result mean: `Field` is the column name, `Type` is the data type, `Null` says whether the column can be empty, `Key` shows `PRI` for the primary key, `Default` is the starting value, and `Extra` shows `auto_increment` for `id`. The table now has `id`, `courseName` (renamed from `name` in Image 3), `lecturer` (placed after the name) and `courseCode`.

**2. Changing a column size**

```
alter table students modify phone varchar(25);
```

`MODIFY` changes the definition of a column without renaming it. Here the `phone` column was widened from 20 to 25 characters.

**3. The `students` table**

```
describe students;
```

The result shows `phone` is now `varchar(25)` and the new `email` column from Image 3 is at the end, so both changes worked.

**4. The `attendanceRecord` table**

```
describe attendanceRecord;
```

It shows six columns: `id`, `studentId`, `courseId`, `classDate`, `status` and the `notes` column I added. The `4 rows`, `5 rows` and `6 rows` messages at the bottom of each result match the number of columns in each table.

---

## Image 5: Inserting data and reading it back

![Image 5](Img5.png)

**1. A new session**

I opened MariaDB again. `Your MariaDB connection id is 19` is a new connection number, which shows this is a new session. I typed `use attendance` to select the database. The `use` command works without a `;`. The two lines `Reading table information for completion of table and column names` and `You can turn off this feature to get a quicker startup with -A` are only information messages about the auto-completion feature, and they are not errors.

**2. Inserting three rows with one command**

```
insert into students (name, gender, phone, email) values
('Ali', 'Male', '987632', 'ali@gmail.com'),
('Farhan', 'Female', '123456789', 'farhan@gmail.com'),
('Aisha', 'Female', '7654', 'aisha@gmail.com');
```

The brackets after the table name list the columns I am filling. I left out `id` because MariaDB creates it automatically. The values are listed in the same order as the columns, with one set of brackets per row. `Query OK, 3 rows affected` and `Records: 3` confirm that three rows were added. I stored the phone numbers as text (in quotes) because a phone number is not used for calculations.

**3. Reading the data**

```
select * from students;
```

`SELECT *` shows all columns of all rows. The result has 8 rows, with ids 1 to 8. Some names appear more than once, such as Ali, Farhan and Aisha, and each copy has its own `id`. This is because I ran test inserts more than once while practicing, and the table has no rule that blocks duplicate names. Every row still gets its own automatic `id`, and that is exactly what the primary key is for. The last line, `8 rows in set`, confirms the count.

---

## Summary

In this practice I worked completely from the Terminal. I created the `attendance` database and three related tables, changed the tables by adding, positioning, renaming and resizing columns, checked every change with `DESCRIBE`, and finally added data and displayed it. I also read and fixed a real syntax error, which showed me how `CHANGE` differs from `MODIFY`.
