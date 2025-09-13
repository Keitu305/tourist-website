-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 15, 2025 at 12:12 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tournest`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `trip_id` int(11) NOT NULL,
  `activity_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `participants` int(11) DEFAULT 1,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `tour_id`, `rating`, `comment`, `created_at`, `user_id`) VALUES
(61, 4, 5, 'My go-to café in Bulawayo!', '2025-07-03 06:30:00', 1),
(62, 5, 4, 'Really good traditional meals.', '2025-07-03 07:00:00', 4),
(63, 6, 2, 'Long queues, poor fuel supply.', '2025-07-03 09:30:00', 5),
(64, 7, 5, 'Fast service and friendly staff.', '2025-07-04 08:00:00', 6),
(65, 8, 4, 'Conveniently located and clean.', '2025-07-04 08:45:00', 7),
(66, 9, 3, 'Fuel was available but expensive.', '2025-07-04 09:20:00', 8),
(67, 10, 5, 'Highly recommend for long-distance drivers.', '2025-07-04 10:10:00', 9);

-- --------------------------------------------------------

--
-- Table structure for table `tips`
--

CREATE TABLE `tips` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tips`
--

INSERT INTO `tips` (`id`, `title`, `content`, `category`, `created_at`) VALUES
(1, 'Stay Hydrated', 'Always carry a water bottle, especially during hot days exploring Bulawayo.', 'Travel', '2025-07-01 07:30:00'),
(2, 'Try Local Dishes', 'Don’t miss out on traditional Zimbabwean meals like sadza and beef stew.', 'Food', '2025-07-01 08:15:00'),
(3, 'Use Local Currency', 'Make sure to carry ZWL or USD cash as not all places accept cards.', 'Travel', '2025-07-01 09:00:00'),
(4, 'Download Offline Maps', 'Save maps of Bulawayo for offline use in case of poor network.', 'Navigation', '2025-07-02 06:45:00'),
(5, 'Book in Advance', 'Accommodation fills up fast during holidays—book early to avoid issues.', 'Travel', '2025-07-02 07:30:00'),
(6, 'Watch for Speed Bumps', 'Bulawayo roads have many unmarked speed bumps—drive carefully.', 'Safety', '2025-07-02 09:00:00'),
(7, 'Eat at Haefelis', 'Great café in Bulawayo Centre—try their pies and cakes.', 'Food', '2025-07-02 12:00:00'),
(8, 'Keep Your Valuables Hidden', 'When walking in crowded areas, keep phones and wallets secured.', 'Safety', '2025-07-03 06:00:00'),
(9, 'Fuel Up Early', 'Fuel stations sometimes run dry—fill up early in the day.', 'Travel', '2025-07-03 08:00:00'),
(10, 'Visit Matobo Early', 'For best views and cooler weather, visit Matobo Hills early morning.', 'Travel', '2025-07-03 09:15:00'),
(11, 'Try Local Markets', 'Visit city markets for affordable souvenirs and local products.', 'Shopping', '2025-07-04 07:00:00'),
(12, 'Carry a Power Bank', 'Power cuts are possible—always keep your devices charged.', 'Travel', '2025-07-04 08:20:00'),
(13, 'Use Taxi Apps', 'Use Vaya or Hwindi instead of random taxis for safer rides.', 'Navigation', '2025-07-04 09:30:00'),
(14, 'Avoid Night Travel', 'Try to move around during the day as some areas are poorly lit.', 'Safety', '2025-07-04 10:45:00'),
(15, 'Check Reviews First', 'Before visiting a restaurant or lodge, check Google reviews.', 'Travel', '2025-07-04 12:00:00'),
(16, 'Visit Khami Ruins', 'A lesser-known historic site west of the city—worth the drive.', 'Attraction', '2025-07-05 06:15:00'),
(17, 'Eat Like a Local', 'Ask locals where they eat for affordable, authentic meals.', 'Food', '2025-07-05 07:00:00'),
(18, 'Bring Sunblock', 'Zimbabwe sun can be harsh—protect your skin.', 'Travel', '2025-07-05 08:00:00'),
(19, 'Use Wi-Fi Spots', 'Find cafés or lodges with free Wi-Fi to stay connected.', 'Budget', '2025-07-05 09:30:00'),
(20, 'Respect Local Customs', 'Be respectful when visiting religious or cultural sites.', 'Culture', '2025-07-05 10:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `tours`
--

CREATE TABLE `tours` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `coords` varchar(255) NOT NULL,
  `image_url` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tours`
--

INSERT INTO `tours` (`id`, `name`, `description`, `category`, `created_at`, `coords`, `image_url`) VALUES
(2, 'Chicken Inn Bradfield', 'Popular fast food restaurant.their chicken is so nice, breathtaking', 'Restaurant', '2025-07-04 12:49:24', '-20.1698,28.5950', '../images/haef.jpg'),
(3, 'Spur Steak Ranch', 'South African steakhouse chain in Bulawayo Centre', 'Restaurant', '2025-07-04 12:49:24', '-20.1543,28.5849', './images/spur.jpg'),
(4, 'Total Belmont', '24/7 fuel station in Belmont Industrial Area', 'Fuel Station', '2025-07-04 12:49:24', '-20.1711,28.6179', ''),
(5, 'Engen Ascot', 'Located near Ascot Shopping Centre', 'Fuel Station', '2025-07-04 12:49:24', '-20.1614,28.5940', ''),
(6, 'Zuva Fife Street', 'Well-known fuel station with convenience store', 'Fuel Station', '2025-07-04 12:49:24', '-20.1550,28.5861', ''),
(7, 'The Smokehouse', 'Modern grill and BBQ spot in Hillside', 'Restaurant', '2025-07-04 12:49:24', '-20.2000,28.6120', './images/smokehouse.jpg'),
(8, 'Haefelis', 'Café with a variety of pastries and meals', 'Restaurant', '2025-07-04 12:49:24', '-20.1531,28.5855', './images/haef.jpg'),
(9, 'Emagumeni', 'Traditional Zimbabwean cuisine restaurant', 'Restaurant', '2025-07-04 12:49:24', '-20.1582,28.5933', ''),
(10, 'Redan Donnington', 'Popular with trucks and delivery vehicles', 'Fuel Station', '2025-07-04 12:49:24', '-20.1790,28.6201', ''),
(11, 'Puma Matopos Rd', 'Clean station on Matopos Road', 'Fuel Station', '2025-07-04 12:49:24', '-20.1984,28.6072', ''),
(12, 'Bulawayo Railway Museum', 'Historic railway memorabilia and trains', 'Local Attraction', '2025-07-04 12:49:24', '-20.1628,28.5807', ''),
(13, 'Natural History Museum', 'Museum of Zimbabwean wildlife and heritage', 'Local Attraction', '2025-07-04 12:49:24', '-20.1666,28.5972', ''),
(14, 'Khami Ruins', 'Ancient stone ruins west of Bulawayo', 'Local Attraction', '2025-07-04 12:49:24', '-20.3908,28.3776', ''),
(15, 'Holiday Inn Bulawayo', '3-star hotel with conference facilities', 'Accommodation', '2025-07-04 12:49:24', '-20.1548,28.6039', ''),
(16, 'Lynn\'s Guest House', 'Family-owned guest house in Suburbs', 'Accommodation', '2025-07-04 12:49:24', '-20.1598,28.5992', ''),
(17, 'Bulawayo Rainbow Hotel', 'City-centre hotel close to amenities', 'Accommodation', '2025-07-04 12:49:24', '-20.1563,28.5848', ''),
(18, 'Selborne Hotel', 'Boutique accommodation near CBD', 'Accommodation', '2025-07-04 12:49:24', '-20.1524,28.5899', ''),
(19, 'Parrot Lodge', 'Charming budget lodge in Matsheumhlope', 'Accommodation', '2025-07-04 12:49:24', '-20.1905,28.6153', ''),
(20, 'Matobo National Park', 'UNESCO World Heritage site near Bulawayo', 'Local Attraction', '2025-07-04 12:49:24', '-20.4872,28.5045', ''),
(21, 'Centenary Park', 'Public park with statues and gardens', 'Local Attraction', '2025-07-04 12:49:24', '-20.1599,28.5898', '');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `activities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`activities`)),
  `created_by` int(11) DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `name`, `start_date`, `created_at`, `activities`, `created_by`, `end_date`, `description`) VALUES
(6, 'zimbambwe adventure', '2025-08-14', '2025-08-13 20:15:03', NULL, 12, '2025-08-17', 'VIC FALLSsss');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password_hash` varchar(100) NOT NULL,
  `theme` varchar(10) DEFAULT 'light',
  `profile_pic` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `theme`, `profile_pic`, `phone`) VALUES
(1, 'keitumetsi dube', 'kelumetse@gmail.com', '$2y$10$3fXGzmroyUOHjCauVHJgy.RY5RI4Al6tRwJOWcOpZJHeLEqtgW8Ey', 'light', '', NULL),
(2, 'zandile mpofu', 'zandijani@gmail.com', '$2y$10$3yLkweSiKHCsar9dCc1OteUNE4YcLz.8HCKnk4SCWT/CkO/mY3Z2y', 'light', '', NULL),
(4, 'zandile mpofu', 'zandilejani@gmail.com', '$2y$10$uOIW3hVzE184hbo6kbs3Y.JqO5iE13f4A9VS/MtCMKV1ooiyHjTa6', 'light', '', NULL),
(5, 'kewarona', 'kewa02@gmail.com', '$2y$10$MChuU2taMKZQjy3pbsxUL.5V5NfZ3jpUVaAKZ/iGcsRI13G8aP7fa', 'light', '', NULL),
(6, 'karzolina', 'karzo@gmail.com', '$2y$10$6bH9LnMWYTITiEWQICYCTeQcsujZu7xRdUPSsmSZ49xusw2fLb5n6', 'light', '', NULL),
(7, 'kelumetse', 'kelumetse02@gmail.com', '$2y$10$qe6X1IG5bd9RtdgvmW2a6.PhVy1RUjMgGrqj6zzbBDsypzgCPS/H.', 'light', '/TourNest/tourNest/uploads/profile_689a52dc34b033.69387423.jpg', NULL),
(8, 'lebohang', 'lebo@gmail.com', '$2y$10$Xbs7Vis.hyD6MQ2HmV8puezyTsKyjlv6pQLNY3ymOyaHBNCMFsSoC', 'light', '', NULL),
(9, 'martha', 'martha@gmail.com', '$2y$10$zO24lAB4ymwp9SjdyRiLn.h/jFOC5qACBNZWWSPjU80Y/4RJMsPeW', 'light', '', NULL),
(10, 'palesa', 'palesa@gmail.com', '$2y$10$PHWV5nkw1WRRyTX5G0NJf.s77aX70PckZhHXYCzm4c8tiIMqWGVC.', 'light', '', NULL),
(11, 'Boitumelo Mguni', 'boitumelomguni341@gmail.com', '$2y$10$EZJ2XoG.VIg1RUd/e8B4UeOqKRs0U0lv124Di.IDkcmhFVH9mnZAe', 'light', '', NULL),
(12, 'Kelumetse Dube', 'dubekelumetsek@gmail.com', '$2y$10$.YH7f0XXPiWGarlo9C/qI.rzoywXJnmPGCyYrsigAZEQrloFw3Tsm', 'light', '/TourNest/tourNest/uploads/profile_689cac91d33360.42606492.jpg', NULL),
(13, 'buhle', 'buhle@gmail.com', '$2y$10$iywLnxu9GaVlm3lyPecuWOc0.KMHp3KU2amA6rskkuJ3cs3E3Irou', 'light', '/TourNest/tourNest/uploads/profile_689a7274461258.95870091.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_photos`
--

CREATE TABLE `user_photos` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_photos`
--

INSERT INTO `user_photos` (`id`, `user_id`, `url`, `created_at`) VALUES
(1, 7, '/TourNest/tourNest/uploads/photo_689a597ae91eb2.81732671.jpg', '2025-08-11 20:58:34'),
(2, 13, '/TourNest/tourNest/uploads/photo_689b1090ab3cd0.08419336.jpg', '2025-08-12 09:59:44'),
(5, 12, '/TourNest/tourNest/uploads/photo_689b8ca031e743.62698116.jpg', '2025-08-12 18:49:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_id` (`trip_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `tour_id` (`tour_id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`tour_id`),
  ADD KEY `tour_id` (`tour_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`tour_id`),
  ADD KEY `tour_id` (`tour_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tour_id` (`tour_id`),
  ADD KEY `fk_user_id` (`user_id`);

--
-- Indexes for table `tips`
--
ALTER TABLE `tips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_photos`
--
ALTER TABLE `user_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `tips`
--
ALTER TABLE `tips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tours`
--
ALTER TABLE `tours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user_photos`
--
ALTER TABLE `user_photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_ibfk_1` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `fk_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_photos`
--
ALTER TABLE `user_photos`
  ADD CONSTRAINT `user_photos_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
