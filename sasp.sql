-- DATABASE: sasp_demo

CREATE TABLE students (
  student_id      VARCHAR(20)  PRIMARY KEY,
  full_name       VARCHAR(100) NOT NULL,
  email           VARCHAR(120) UNIQUE NOT NULL,
  course          VARCHAR(50),
  semester        VARCHAR(50),
  created_at      DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
  admin_id   VARCHAR(20) PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  email      VARCHAR(120) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE units (
  unit_code   VARCHAR(20) PRIMARY KEY,
  unit_name   VARCHAR(150) NOT NULL,
  credits     INT,
  delivery_mode VARCHAR(50)
);

CREATE TABLE unit_outlines (
  outline_id  INT AUTO_INCREMENT PRIMARY KEY,
  unit_code   VARCHAR(20) NOT NULL,
  learning_outcomes TEXT,
  assessments      TEXT,
  last_updated     DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_outline_unit FOREIGN KEY (unit_code)
    REFERENCES units(unit_code)
);

CREATE TABLE forms (
  form_type   VARCHAR(10) PRIMARY KEY,
  form_name   VARCHAR(100) NOT NULL,
  description VARCHAR(255)
);

CREATE TABLE requests (
  request_id   INT AUTO_INCREMENT PRIMARY KEY,
  student_id   VARCHAR(20) NOT NULL,
  form_type    VARCHAR(10) NOT NULL,
  unit_code    VARCHAR(20),
  status       VARCHAR(20) DEFAULT 'Pending', -- Pending/Approved/Rejected
  submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  admin_comment TEXT,
  CONSTRAINT fk_req_student FOREIGN KEY (student_id) REFERENCES students(student_id),
  CONSTRAINT fk_req_form    FOREIGN KEY (form_type)  REFERENCES forms(form_type),
  CONSTRAINT fk_req_unit    FOREIGN KEY (unit_code)  REFERENCES units(unit_code)
);

CREATE TABLE notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  audience        VARCHAR(50), -- 'all', 'student:<id>', 'unit:<code>'
  message         VARCHAR(255) NOT NULL,
  created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
  is_read         TINYINT(1) DEFAULT 0
);
