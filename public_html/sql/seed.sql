DROP TABLE IF EXISTS `subscriptions`;
DROP TABLE IF EXISTS `transactions`;
DROP TABLE IF EXISTS `plans`;
DROP TABLE IF EXISTS `devices`;
DROP TABLE IF EXISTS `admins`;

CREATE TABLE `plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration_hours` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `plans` (`name`, `price`, `duration_hours`, `is_active`) VALUES
('1 Hour', 50.00, 1, 1),
('1 Day', 200.00, 24, 1),
('1 Week', 1000.00, 168, 1);

CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$prus182SBi9y7az7K2.S4.zAysXel2dvbfqeDNsHnE4a.SiaTsbpW'); -- password is 'AroAdmin@2024!'
