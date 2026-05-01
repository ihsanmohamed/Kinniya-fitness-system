CREATE DATABASE IF NOT EXISTS kinniya_fitness_db;
USE kinniya_fitness_db;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
);

CREATE TABLE `plans` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `duration_months` INT NOT NULL
);

CREATE TABLE `trainers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `specialty` VARCHAR(100) NOT NULL,
  `experience_years` INT NOT NULL
);

CREATE TABLE `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `plan_id` INT NOT NULL,
  `trainer_id` INT DEFAULT NULL,
  `booking_date` DATE NOT NULL,
  `booking_time` TIME NOT NULL,
  `status` ENUM('Pending', 'Approved', 'Cancelled') DEFAULT 'Pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plan_id`) REFERENCES `plans`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE SET NULL,
  UNIQUE KEY `unique_booking` (`booking_date`, `booking_time`, `user_id`)
);

CREATE TABLE `messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- Insert Default Admin (Password is 'admin123' using password_hash with bcrypt)
INSERT INTO `admins` (`username`, `password`) VALUES ('admin', '$2y$10$e/B.VwD.p1E6k1Nn7.n/iOp/5U7z9k.E9oP1X.n/1I2H3b.k1H.eK');

-- Insert Default Plans
INSERT INTO `plans` (`name`, `description`, `price`, `duration_months`) VALUES 
('Basic Plan', 'Access to gym equipment during off-peak hours.', 2000.00, 1),
('Pro Plan', 'Full access to gym equipment and lockers at any time.', 5000.00, 3),
('VIP Plan', 'Includes personal trainer sessions and spa access.', 12000.00, 6);

-- Insert Default Trainers
INSERT INTO `trainers` (`name`, `specialty`, `experience_years`) VALUES 
('Mohamed Ali', 'Strength & Conditioning', 5),
('Fathima Zahra', 'Yoga & Flexibility', 3),
('Ahmed Khan', 'Cardio & Weight Loss', 7);
