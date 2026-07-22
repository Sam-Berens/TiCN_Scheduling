CREATE DATABASE IF NOT EXISTS `samberen_TiCN`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `samberen_TiCN`;

CREATE TABLE IF NOT EXISTS `Availability` (
    `Lecturer` VARCHAR(150) NOT NULL,
    `W02` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W03` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W04` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W05` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W06` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W07` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W08` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W09` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `W10` ENUM('available', 'unavailable', 'preferred') DEFAULT NULL,
    `DateTime_Write` DATETIME DEFAULT NULL,
    PRIMARY KEY (`Lecturer`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
