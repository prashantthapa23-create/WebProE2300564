-- ============================================
--  EduSkill Marketplace System (EMS)
--  Database: ems_db
--  BIT210 - Web Programming Project
-- ============================================

CREATE DATABASE IF NOT EXISTS ems_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ems_db;

-- Training Providers
CREATE TABLE IF NOT EXISTS training_providers (
  providerID     INT AUTO_INCREMENT PRIMARY KEY,
  orgName        VARCHAR(150) NOT NULL,
  email          VARCHAR(100) NOT NULL UNIQUE,
  contactNumber  VARCHAR(15)  NOT NULL,
  orgProfile     TEXT         NOT NULL,
  password       VARCHAR(255) NOT NULL,
  status         ENUM('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
  createdAt      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Supporting Documents
CREATE TABLE IF NOT EXISTS provider_documents (
  docID          INT AUTO_INCREMENT PRIMARY KEY,
  providerID     INT NOT NULL,
  fileName       VARCHAR(255) NOT NULL,
  filePath       VARCHAR(500) NOT NULL,
  uploadedAt     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (providerID) REFERENCES training_providers(providerID) ON DELETE CASCADE
);

-- Ministry Officers
CREATE TABLE IF NOT EXISTS ministry_officers (
  officerID      INT AUTO_INCREMENT PRIMARY KEY,
  fullName       VARCHAR(100) NOT NULL,
  email          VARCHAR(100) NOT NULL UNIQUE,
  password       VARCHAR(255) NOT NULL
);

-- Learners
CREATE TABLE IF NOT EXISTS learners (
  learnerID      INT AUTO_INCREMENT PRIMARY KEY,
  fullName       VARCHAR(100) NOT NULL,
  email          VARCHAR(100) NOT NULL UNIQUE,
  phone          VARCHAR(15)  NOT NULL,
  password       VARCHAR(255) NOT NULL,
  createdAt      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses
CREATE TABLE IF NOT EXISTS courses (
  courseID       INT AUTO_INCREMENT PRIMARY KEY,
  providerID     INT NOT NULL,
  title          VARCHAR(200) NOT NULL,
  description    TEXT,
  category       VARCHAR(100),
  price          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  duration       VARCHAR(50),
  createdAt      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (providerID) REFERENCES training_providers(providerID) ON DELETE CASCADE
);

-- Enrolments
CREATE TABLE IF NOT EXISTS enrolments (
  enrolmentID    INT AUTO_INCREMENT PRIMARY KEY,
  learnerID      INT NOT NULL,
  courseID       INT NOT NULL,
  enrolDate      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  paymentStatus  ENUM('PAID','FAILED') DEFAULT 'PAID',
  receiptNo      VARCHAR(50) NOT NULL,
  FOREIGN KEY (learnerID) REFERENCES learners(learnerID) ON DELETE CASCADE,
  FOREIGN KEY (courseID)  REFERENCES courses(courseID)   ON DELETE CASCADE
);

-- Course Reviews
CREATE TABLE IF NOT EXISTS course_reviews (
  reviewID       INT AUTO_INCREMENT PRIMARY KEY,
  learnerID      INT NOT NULL,
  courseID       INT NOT NULL,
  rating         TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  feedback       TEXT,
  reviewDate     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (learnerID) REFERENCES learners(learnerID) ON DELETE CASCADE,
  FOREIGN KEY (courseID)  REFERENCES courses(courseID)   ON DELETE CASCADE
);

-- ─── SEED DATA ───────────────────────────────────────────────

-- Ministry Officer (password: Admin@123)
INSERT INTO ministry_officers (fullName, email, password) VALUES
('Ministry Officer', 'officer@ems.gov.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Approved Provider (password: Test@1234)
INSERT INTO training_providers (orgName, email, contactNumber, orgProfile, password, status) VALUES
('TechSkills Academy', 'provider@techskills.com', '0123456789',
 'TechSkills Academy is a leading provider of IT and digital skills training in Malaysia, offering courses in web development, data science, and cybersecurity.',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'APPROVED'),
('Creative Learning Hub', 'hub@creative.edu.my', '0198765432',
 'Creative Learning Hub specialises in design and creative arts short courses for professionals.',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'PENDING');

-- Sample Courses
INSERT INTO courses (providerID, title, description, category, price, duration) VALUES
(1, 'Full Stack Web Development Bootcamp', 'Learn HTML, CSS, JavaScript, PHP and MySQL from scratch. Build real-world projects.', 'Web Development', 599.00, '8 Weeks'),
(1, 'Python for Data Science', 'Master Python programming, pandas, numpy and data visualisation techniques.', 'Data Science', 449.00, '6 Weeks'),
(1, 'Cybersecurity Fundamentals', 'Introduction to network security, ethical hacking basics and security protocols.', 'Cybersecurity', 379.00, '4 Weeks'),
(1, 'Cloud Computing with AWS', 'Get started with Amazon Web Services: EC2, S3, Lambda and cloud architecture.', 'Cloud Computing', 520.00, '5 Weeks');

-- Sample Learner (password: Test@1234)
INSERT INTO learners (fullName, email, phone, password) VALUES
('Ahmad Rizal', 'ahmad@learner.com', '0112345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
