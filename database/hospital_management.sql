CREATE DATABASE IF NOT EXISTS hospital_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE hospital_management;

-- 1. Patient
CREATE TABLE Patient (
    P_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    DOB DATE NOT NULL,
    Gender VARCHAR(20),
    CONSTRAINT chk_patient_gender
        CHECK (Gender IN ('Male', 'Female', 'Other') OR Gender IS NULL)
) ENGINE=InnoDB;

-- 2. Patient phone numbers
CREATE TABLE Patient_Phone (
    P_ID INT NOT NULL,
    Phone_No VARCHAR(20) NOT NULL,
    PRIMARY KEY (P_ID, Phone_No),
    FOREIGN KEY (P_ID) REFERENCES Patient(P_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. Employee
CREATE TABLE Employee (
    E_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Gender VARCHAR(20),
    Salary DECIMAL(10,2) NOT NULL DEFAULT 0,
    State VARCHAR(100),
    City VARCHAR(100),
    Postal_Code VARCHAR(20),
    CONSTRAINT chk_employee_salary CHECK (Salary >= 0),
    CONSTRAINT chk_employee_gender
        CHECK (Gender IN ('Male', 'Female', 'Other') OR Gender IS NULL)
) ENGINE=InnoDB;

-- 4. Employee phone numbers
CREATE TABLE Employee_Phone (
    E_ID INT NOT NULL,
    Phone_No VARCHAR(20) NOT NULL,
    PRIMARY KEY (E_ID, Phone_No),
    FOREIGN KEY (E_ID) REFERENCES Employee(E_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Doctor
CREATE TABLE Doctor (
    E_ID INT PRIMARY KEY,
    Dept VARCHAR(100) NOT NULL,
    Qualification VARCHAR(150),
    FOREIGN KEY (E_ID) REFERENCES Employee(E_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Nurse
CREATE TABLE Nurse (
    E_ID INT PRIMARY KEY,
    FOREIGN KEY (E_ID) REFERENCES Employee(E_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Receptionist
CREATE TABLE Receptionist (
    E_ID INT PRIMARY KEY,
    FOREIGN KEY (E_ID) REFERENCES Employee(E_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 8. Consultation
CREATE TABLE Consultation (
    P_ID INT NOT NULL,
    E_ID INT NOT NULL,
    Consult_Date DATETIME NOT NULL,
    PRIMARY KEY (P_ID, E_ID, Consult_Date),
    FOREIGN KEY (P_ID) REFERENCES Patient(P_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (E_ID) REFERENCES Doctor(E_ID)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. Rooms
CREATE TABLE Rooms (
    R_ID INT AUTO_INCREMENT PRIMARY KEY,
    Type VARCHAR(100) NOT NULL,
    Capacity INT NOT NULL DEFAULT 1,
    Availability ENUM('Available', 'Full') NOT NULL DEFAULT 'Available',
    E_ID INT NOT NULL,
    CONSTRAINT chk_room_capacity CHECK (Capacity > 0),
    FOREIGN KEY (E_ID) REFERENCES Nurse(E_ID)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. Room assignments
-- P_ID as the primary key allows one current room per patient.
CREATE TABLE Room_Assignment (
    P_ID INT PRIMARY KEY,
    R_ID INT NOT NULL,
    Admit_Date DATE NOT NULL,
    FOREIGN KEY (P_ID) REFERENCES Patient(P_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (R_ID) REFERENCES Rooms(R_ID)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 11. Test reports
CREATE TABLE Test_Report (
    Report_ID INT AUTO_INCREMENT PRIMARY KEY,
    Test_Type VARCHAR(150) NOT NULL,
    Result TEXT,
    P_ID INT NOT NULL,
    Doctor_ID INT NOT NULL,
    FOREIGN KEY (P_ID) REFERENCES Patient(P_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (Doctor_ID) REFERENCES Doctor(E_ID)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 12. Patient records
CREATE TABLE Records (
    Record_No INT AUTO_INCREMENT PRIMARY KEY,
    Record_Date DATE NOT NULL,
    Notes TEXT,
    P_ID INT NOT NULL,
    E_ID INT NOT NULL,
    FOREIGN KEY (P_ID) REFERENCES Patient(P_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (E_ID) REFERENCES Receptionist(E_ID)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 13. Bills
CREATE TABLE Bills (
    B_ID INT AUTO_INCREMENT PRIMARY KEY,
    P_ID INT NOT NULL,
    Amount DECIMAL(10,2) NOT NULL,
    Bill_Date DATE NOT NULL,
    CONSTRAINT chk_bill_amount CHECK (Amount >= 0),
    FOREIGN KEY (P_ID) REFERENCES Patient(P_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- View: patient summary
CREATE VIEW Patient_Summary AS
SELECT
    p.P_ID,
    p.Name,
    p.DOB,
    p.Gender,
    ra.R_ID,
    r.Type AS Room_Type,
    r.Availability AS Room_Availability,
    COALESCE(b.Total_Billed, 0) AS Total_Billed,
    COALESCE(b.Bill_Count, 0) AS Bill_Count,
    COALESCE(rec.Record_Count, 0) AS Record_Count
FROM Patient p
LEFT JOIN Room_Assignment ra ON p.P_ID = ra.P_ID
LEFT JOIN Rooms r ON ra.R_ID = r.R_ID
LEFT JOIN (
    SELECT P_ID, SUM(Amount) AS Total_Billed, COUNT(*) AS Bill_Count
    FROM Bills
    GROUP BY P_ID
) b ON p.P_ID = b.P_ID
LEFT JOIN (
    SELECT P_ID, COUNT(*) AS Record_Count
    FROM Records
    GROUP BY P_ID
) rec ON p.P_ID = rec.P_ID;

DELIMITER $$

-- Trigger: prevent room capacity from being exceeded
CREATE TRIGGER before_room_assignment_insert
BEFORE INSERT ON Room_Assignment
FOR EACH ROW
BEGIN
    DECLARE room_capacity INT;
    DECLARE assigned_count INT;

    SELECT Capacity
    INTO room_capacity
    FROM Rooms
    WHERE R_ID = NEW.R_ID;

    SELECT COUNT(*)
    INTO assigned_count
    FROM Room_Assignment
    WHERE R_ID = NEW.R_ID;

    IF assigned_count >= room_capacity THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Room is already at full capacity.';
    END IF;
END$$

-- Trigger: update room availability after assignment
CREATE TRIGGER after_room_assignment_insert
AFTER INSERT ON Room_Assignment
FOR EACH ROW
BEGIN
    DECLARE assigned_count INT;
    DECLARE room_capacity INT;

    SELECT COUNT(*)
    INTO assigned_count
    FROM Room_Assignment
    WHERE R_ID = NEW.R_ID;

    SELECT Capacity
    INTO room_capacity
    FROM Rooms
    WHERE R_ID = NEW.R_ID;

    UPDATE Rooms
    SET Availability =
        IF(assigned_count >= room_capacity, 'Full', 'Available')
    WHERE R_ID = NEW.R_ID;
END$$

-- Trigger: update room availability after discharge
CREATE TRIGGER after_room_assignment_delete
AFTER DELETE ON Room_Assignment
FOR EACH ROW
BEGIN
    UPDATE Rooms
    SET Availability = 'Available'
    WHERE R_ID = OLD.R_ID;
END$$

-- Procedure: assign a patient to a room
CREATE PROCEDURE Assign_Patient_To_Room(
    IN input_P_ID INT,
    IN input_R_ID INT
)
BEGIN
    DECLARE patient_exists INT DEFAULT 0;
    DECLARE room_exists INT DEFAULT 0;
    DECLARE patient_assigned INT DEFAULT 0;

    SELECT COUNT(*) INTO patient_exists
    FROM Patient
    WHERE P_ID = input_P_ID;

    SELECT COUNT(*) INTO room_exists
    FROM Rooms
    WHERE R_ID = input_R_ID;

    SELECT COUNT(*) INTO patient_assigned
    FROM Room_Assignment
    WHERE P_ID = input_P_ID;

    IF patient_exists = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Patient does not exist.';
    ELSEIF room_exists = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Room does not exist.';
    ELSEIF patient_assigned > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Patient already has a room assignment.';
    ELSE
        INSERT INTO Room_Assignment (P_ID, R_ID, Admit_Date)
        VALUES (input_P_ID, input_R_ID, CURDATE());
    END IF;
END$$

DELIMITER ;
