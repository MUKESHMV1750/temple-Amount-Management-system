-- phpMyAdmin SQL Dump
-- Database: `amount_system`
CREATE DATABASE IF NOT EXISTS `amount_system`;
USE `amount_system`;

CREATE TABLE `credited_amount` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `cost_amount` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  PRIMARY KEY (`id`)
);

-- Insert a default admin for testing (password: admin)
INSERT INTO `users` (`name`, `username`, `password`, `role`) VALUES
('System Admin', 'admin', '$2y$10$e99HnQ0x5P5rIfE6F/8zRupbXMyD8yqZntXQGXZ.K1P7i9bJ4vVqW', 'admin');
ALTER TABLE `users` ADD `name` VARCHAR(100) NOT NULL AFTER `id`;