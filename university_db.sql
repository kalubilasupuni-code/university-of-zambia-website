-- University Club Management Database
CREATE DATABASE IF NOT EXISTS university_db;
USE university_db;

-- Student Table
CREATE TABLE IF NOT EXISTS Student (
    StudentID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Program VARCHAR(100) NOT NULL,
    YearOfStudy INT NOT NULL
);

-- Club Table
CREATE TABLE IF NOT EXISTS Club (
    ClubID INT AUTO_INCREMENT PRIMARY KEY,
    ClubName VARCHAR(100) NOT NULL,
    Description VARCHAR(255)
);

-- Room Table
CREATE TABLE IF NOT EXISTS Room (
    RoomID INT AUTO_INCREMENT PRIMARY KEY,
    RoomName VARCHAR(100) NOT NULL,
    Capacity INT
);

-- Event Table
CREATE TABLE IF NOT EXISTS Event (
    EventID INT AUTO_INCREMENT PRIMARY KEY,
    EventName VARCHAR(100) NOT NULL,
    EventDate DATE NOT NULL,
    RoomID INT,
    FOREIGN KEY (RoomID) REFERENCES Room(RoomID)
);

-- Membership Table
CREATE TABLE IF NOT EXISTS Membership (
    MembershipID INT AUTO_INCREMENT PRIMARY KEY,
    StudentID INT,
    ClubID INT,
    FOREIGN KEY (StudentID) REFERENCES Student(StudentID),
    FOREIGN KEY (ClubID) REFERENCES Club(ClubID)
);

-- Registration Table
CREATE TABLE IF NOT EXISTS Registration (
    RegistrationID INT AUTO_INCREMENT PRIMARY KEY,
    StudentID INT,
    EventID INT,
    FOREIGN KEY (StudentID) REFERENCES Student(StudentID),
    FOREIGN KEY (EventID) REFERENCES Event(EventID)
);

-- Sample Data
INSERT INTO Student (Name, Program, YearOfStudy) VALUES
('Alice Johnson', 'Computer Science', 2),
('Bob Smith', 'Business Administration', 3),
('Carol White', 'Engineering', 1);

INSERT INTO Club (ClubName, Description) VALUES
('Tech Club', 'A club for technology enthusiasts'),
('Business Club', 'For students interested in business networking');

INSERT INTO Room (RoomName, Capacity) VALUES
('Auditorium', 200),
('Lab 101', 40),
('Conference Room', 50);

INSERT INTO Event (EventName, EventDate, RoomID) VALUES
('Tech Talk', '2025-09-10', 1),
('Business Workshop', '2025-09-15', 3);

INSERT INTO Membership (StudentID, ClubID) VALUES
(1, 1),
(2, 2),
(3, 1);

INSERT INTO Registration (StudentID, EventID) VALUES
(1, 1),
(2, 2),
(3, 1);
