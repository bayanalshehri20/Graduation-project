DROP DATABASE IF EXISTS heart_health_pro_db;
CREATE DATABASE heart_health_pro_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE heart_health_pro_db;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  age INT DEFAULT 30,
  gender VARCHAR(20) DEFAULT 'Other',
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE health_data (
  data_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  heart_rate INT NOT NULL,
  oxygen_level INT NOT NULL,
  systolic_bp INT NOT NULL,
  activity_minutes INT NOT NULL,
  steps INT NOT NULL,
  activity VARCHAR(60),
  recorded_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE predictions (
  prediction_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  risk_level VARCHAR(20) NOT NULL,
  probability DECIMAL(5,2) NOT NULL,
  recommendation TEXT,
  prediction_date DATE NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE alerts (
  alert_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  status VARCHAR(20) DEFAULT 'unread',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

INSERT INTO users(name, email, password, age, gender, role) VALUES
('System Admin', 'admin@heart.com', 'admin123', 35, 'Female', 'admin'),
('Demo User', 'user@heart.com', 'user123', 48, 'Male', 'user');

INSERT INTO health_data
(user_id, heart_rate, oxygen_level, systolic_bp, activity_minutes, steps, activity, recorded_at)
VALUES
(2, 78, 98, 120, 40, 5200, 'Walking', '2026-03-01 09:00:00'),
(2, 84, 97, 126, 35, 4800, 'Walking', '2026-03-02 09:00:00'),
(2, 92, 96, 132, 25, 3500, 'Resting', '2026-03-03 09:00:00'),
(2, 101, 94, 142, 15, 2100, 'Resting', '2026-03-04 09:00:00'),
(2, 108, 93, 148, 10, 1600, 'Resting', '2026-03-05 09:00:00');

INSERT INTO predictions
(user_id, risk_level, probability, recommendation, prediction_date)
VALUES
(2, 'Medium', 56.00, 'Improve activity, monitor regularly, and consult a doctor if symptoms appear.', '2026-03-05');

INSERT INTO alerts
(user_id, message, status)
VALUES
(2, 'AI Alert: Your current heart risk level is Medium. Monitor your heart indicators and improve daily activity.', 'unread');