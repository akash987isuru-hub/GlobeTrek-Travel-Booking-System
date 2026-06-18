-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2026 at 07:03 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `globetrek_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `message_replies`
--

CREATE TABLE `message_replies` (
  `reply_id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `sender_role` varchar(50) NOT NULL,
  `reply_text` text NOT NULL,
  `reply_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_replies`
--

INSERT INTO `message_replies` (`reply_id`, `message_id`, `sender_role`, `reply_text`, `reply_date`) VALUES
(4, 4, 'admin', 'Dear Test Customer,  Thank you for your inquiry. Yes, an extra day for a Yala wildlife safari can be added to the 5-day Cultural Tour. The additional cost will depend on accommodation, transport, and safari availability for two adults in August.  Please confirm your preferred travel date, and our team will provide the updated package price.  Best regards, GlobeTrek Support Team', '2026-05-11 19:09:55');

-- --------------------------------------------------------

--
-- Table structure for table `package_reviews`
--

CREATE TABLE `package_reviews` (
  `review_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `rating` int(1) NOT NULL,
  `review_text` text NOT NULL,
  `review_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package_reviews`
--

INSERT INTO `package_reviews` (`review_id`, `package_id`, `customer_name`, `rating`, `review_text`, `review_date`) VALUES
(14, 1, 'Kamal Perera', 5, 'Ella adventure was fantastic! The train ride and Nine Arches Bridge were breathtaking. Highly recommended.', '2026-05-07 17:20:10'),
(15, 31, 'Nimali Silva', 4, 'Great safari experience at Yala. We spotted a leopard! The guides were very knowledgeable.', '2026-05-07 17:20:10'),
(16, 19, 'Ruwan Jayasinghe', 5, 'Climbing Sigiriya was a tough but amazing experience. The history and the views from the top are incredible.', '2026-05-07 17:20:10'),
(17, 20, 'Sanduni Fernando', 5, 'Loved the cultural vibe in Kandy. The Temple of the Tooth is a must-visit. Very peaceful.', '2026-05-07 17:20:10'),
(18, 25, 'Tharindu Bandara', 4, 'Mirissa beach is beautiful and relaxing. We enjoyed the whale watching tour a lot. Great vibes!', '2026-05-07 17:20:10'),
(19, 18, 'Amali Wijesinghe', 5, 'Nuwara Eliya was so cool and refreshing. The tea estates and waterfalls are just gorgeous. Perfect getaway.', '2026-05-07 17:20:10'),
(20, 17, 'Test Customer', 5, 'This package looks very attractive for nature lovers. I like the peaceful environment, waterfall view, and trekking experience included in the tour. The package details are clear, and the price is easy to understand. This is a good choice for customers who enjoy camping, river bathing, and outdoor activities.', '2026-05-11 19:15:50');

-- --------------------------------------------------------

--
-- Table structure for table `support_messages`
--

CREATE TABLE `support_messages` (
  `message_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message_text` text NOT NULL,
  `status` varchar(20) DEFAULT 'Unread',
  `sent_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `support_messages`
--

INSERT INTO `support_messages` (`message_id`, `customer_id`, `customer_name`, `subject`, `message_text`, `status`, `sent_on`) VALUES
(4, 28, 'Test Customer', 'Dear GlobeTrek Support Team,', 'I am interested in booking the 5-day Cultural Tour, but I would like to know if it is possible to add an extra day for a wildlife safari at Yala National Park. Could you please provide information on the additional costs and availability for two adults in August? \r\n\r\nThank you,\r\nTest Customer', 'Unread', '2026-05-11 18:32:03');

-- --------------------------------------------------------

--
-- Table structure for table `tour_bookings`
--

CREATE TABLE `tour_bookings` (
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `travel_date` date NOT NULL,
  `number_of_guests` int(11) NOT NULL,
  `accommodation` varchar(100) NOT NULL DEFAULT 'Standard',
  `transportation` varchar(100) NOT NULL DEFAULT 'Standard Coach',
  `total_amount` decimal(10,2) NOT NULL,
  `booking_status` varchar(20) DEFAULT 'Pending',
  `booked_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tour_bookings`
--

INSERT INTO `tour_bookings` (`booking_id`, `customer_id`, `package_id`, `travel_date`, `number_of_guests`, `accommodation`, `transportation`, `total_amount`, `booking_status`, `booked_on`) VALUES
(13, 16, 17, '2026-05-22', 2, 'Standard', 'Standard Coach', 30000.00, 'Confirmed', '2026-05-05 05:05:52'),
(14, 20, 21, '2026-05-27', 4, 'Standard', 'Standard Coach', 56000.00, 'Confirmed', '2026-05-05 05:06:15'),
(15, 22, 22, '2026-05-21', 3, 'Standard', 'Standard Coach', 48000.00, 'Cancelled', '2026-05-05 05:40:16'),
(16, 16, 14, '2026-05-19', 3, 'Standard', 'Standard Coach', 36000.00, 'Confirmed', '2026-05-06 12:49:50'),
(17, 16, 16, '2026-05-21', 7, 'Standard', 'Standard Coach', 70000.00, 'Paid', '2026-05-06 13:00:49'),
(19, 16, 18, '2026-05-21', 7, 'Luxury', '2 x Luxury Van', 150000.00, 'Pending', '2026-05-09 03:58:00'),
(20, 16, 14, '2026-05-25', 9, 'Villa', '3 x Private Car', 189000.00, 'Pending', '2026-05-09 04:00:03'),
(21, 28, 26, '2026-05-20', 2, 'Villa', '1 x Private Car', 69000.00, 'Cancelled', '2026-05-11 18:12:42'),
(22, 28, 17, '2026-05-28', 3, 'Luxury', '1 x Private Car', 93000.00, 'Paid', '2026-05-11 18:18:37'),
(23, 28, 18, '2026-05-13', 2, 'Villa', 'Standard Coach', 46000.00, 'Pending', '2026-05-11 18:26:25');

-- --------------------------------------------------------

--
-- Table structure for table `tour_packages`
--

CREATE TABLE `tour_packages` (
  `package_id` int(11) NOT NULL,
  `destination_name` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image_name` varchar(255) DEFAULT NULL,
  `package_description` text NOT NULL,
  `price_per_person` decimal(10,2) NOT NULL,
  `duration_days` int(11) NOT NULL,
  `availability_status` varchar(20) DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tour_packages`
--

INSERT INTO `tour_packages` (`package_id`, `destination_name`, `category`, `image_name`, `package_description`, `price_per_person`, `duration_days`, `availability_status`) VALUES
(1, 'Ella Nature Escape', 'adventure', 'ella.jpg', 'Experience the breathtaking views of Ella Rock, Nine Arch Bridge, and Ravana Falls. Includes train ride and hiking guide.', 21000.00, 3, 'Available'),
(7, 'Galle Fort & South Coast', 'beach', 'galle.jpg', 'Walk through the cobblestone streets of the historic Dutch Fort, visit turtle hatcheries, and enjoy the vibrant coastal culture.', 15000.00, 2, 'Available'),
(14, 'Kitulgala White Water Rafting', 'adventure', 'kitulgala.png', 'Get your adrenaline pumping with extreme white water rafting along the Kelani River, plus thrilling jungle trekking.', 12000.00, 2, 'Available'),
(15, 'Knuckles Mountain Hiking', 'adventure', 'knuckels.png', 'Explore the hidden waterfalls and rich biodiversity of the Knuckles Mountain Range with an expert guided camping tour.', 18000.00, 3, 'Available'),
(16, 'Adams Peak Night Climb', 'adventure', 'adams_peak.jpg', 'Take on the sacred mountain at night to witness the most spectacular sunrise above the clouds.', 10000.00, 2, 'Available'),
(17, 'Belihuloya Camping & Trekking', 'adventure', 'belihuloya.jpg', 'Enjoy nature at its best with river bathing, mountain cycling, and stargazing in the peaceful environment of Belihuloya.', 25000.00, 3, 'Available'),
(18, 'Horton Plains Adventure', 'adventure', 'horton.webp', 'Trek through the misty plains to discover Worlds End and the beautiful Bakers Falls in the central highlands.', 15000.00, 2, 'Available'),
(19, 'Sigiriya Cultural Tour', 'cultural', 'sigiriya.jpg', 'Climb the historic Lion Rock, visit the Dambulla Cave Temple, and experience a traditional Sri Lankan village tour.', 12500.00, 2, 'Available'),
(20, 'Kandy Heritage & Tea Country', 'cultural', 'kandy.avif', 'Visit the sacred Temple of the Tooth, explore the Royal Botanical Gardens, and tour a working hill-country tea factory.', 20000.00, 3, 'Available'),
(21, 'Polonnaruwa Ancient City', 'cultural', 'polonnaruwa.jpg', 'Cycle through the ruins of Sri Lankas second ancient kingdom and marvel at the giant stone Buddha statues.', 14000.00, 2, 'Available'),
(22, 'Anuradhapura Ruins Tour', 'cultural', 'anuradhapura.jpg', 'Discover the first capital of Sri Lanka, home to the sacred Jaya Sri Maha Bodhi and massive ancient stupas.', 16000.00, 3, 'Available'),
(23, 'Jaffna Historical Pilgrimage', 'cultural', 'jaffna.jpg', 'Experience the unique culture of the North, visiting Nallur Kandaswamy Temple, Casuarina Beach, and the historic Jaffna Fort.', 22000.00, 4, 'Available'),
(24, 'Galle Fort Colonial Walk', 'cultural', 'galle_fort.jpg', 'Walk through the cobblestone streets of the historic Dutch Fort, explore maritime museums, and enjoy local cafes.', 11000.00, 2, 'Available'),
(25, 'Mirissa Beach Holiday', 'beach', 'mirissa.webp', 'Relax on the golden sands of Mirissa. Includes incredible whale watching tours and vibrant sunset beach parties.', 22000.00, 4, 'Available'),
(26, 'Trincomalee Ocean Explorer', 'beach', 'trinco.jpg', 'Relax on pristine white sand beaches, go snorkeling at Pigeon Island, and visit the historic Koneswaram Temple.', 25000.00, 4, 'Available'),
(27, 'Unawatuna Surfing Escape', 'beach', 'unawatuna.jpg', 'Catch the best waves at Unawatuna, enjoy the vibrant coastal nightlife, and visit the nearby turtle hatcheries.', 18000.00, 3, 'Available'),
(28, 'Arugam Bay Vibes', 'beach', 'Arugam_bay.jpg', 'Head to the East coast for world-class surfing, relaxed beach cabanas, and stunning lagoon safaris.', 24000.00, 4, 'Available'),
(29, 'Bentota Relaxing Getaway', 'beach', 'bentota.avif', 'Enjoy luxury beach resorts, Madu River boat safaris, and thrilling water sports on the beautiful Bentota coast.', 16000.00, 3, 'Available'),
(30, 'Hikkaduwa Coral Reef', 'beach', 'hikkaduwa.jpg', 'Dive into the clear waters of Hikkaduwa to explore vibrant coral reefs and swim alongside friendly sea turtles.', 19000.00, 3, 'Available'),
(31, 'Yala Leopard Safari', 'wildlife', 'yala.jpg', 'Experience a thrilling jeep safari in Yala National Park, home to the highest density of wild leopards in the world.', 18000.00, 2, 'Available'),
(32, 'Udawalawe Elephant Tour', 'wildlife', 'udawalawe.jpg', 'Get up close with wild elephants in their natural habitat and visit the famous Elephant Transit Home.', 15000.00, 2, 'Available'),
(33, 'Wilpattu Nature Reserve', 'wildlife', 'wilpattu.jpg', 'Explore the largest national park in Sri Lanka, famous for its natural lakes (Willus) and diverse wildlife.', 16000.00, 2, 'Available'),
(34, 'Minneriya Jungle Safari', 'wildlife', 'minneriya.webp', 'Witness the famous Elephant Gathering, a spectacular natural event where hundreds of wild elephants meet.', 20000.00, 3, 'Available'),
(35, 'Bundala Wild Expedition', 'wildlife', 'bundala.jpg', 'A true paradise for bird watchers. Spot flamingos, crocodiles, and diverse bird species in this Ramsar wetland.', 17000.00, 2, 'Available'),
(36, 'Sinharaja Rainforest Trek', 'wildlife', 'sinharaja.png', 'Trek deep into a UNESCO World Heritage rainforest, rich in endemic flora, fauna, and stunning hidden waterfalls.', 14000.00, 3, 'Available'),
(40, 'Pigeon Island Snorkeling Expedition', 'Adventure', 'pkg_1778524803_304.webp', 'Discover the beautiful underwater world of Sri Lanka with our Pigeon Island Snorkeling Expedition. Located near the stunning beaches of Trincomalee, this adventure allows you to safely swim with colorful coral reef fishes and sea turtles. This package includes a thrilling boat ride to the island, high-quality snorkeling gear, and an expert local guide to help you explore the ocean. It is the perfect tropical getaway for nature lovers and adventure seekers!', 10000.00, 2, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email_address` varchar(150) NOT NULL,
  `account_password` varchar(255) NOT NULL,
  `user_role` enum('customer','staff','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email_address`, `account_password`, `user_role`, `created_at`) VALUES
(16, 'Isuru Akash', 't1@gmail.com', '$2y$10$pb1sdpDbR1TdZQ0Z1nP1neBey.MxDN9dDwPh6/NoambnKWLjWQquG', 'customer', '2026-04-23 13:30:21'),
(17, 'Admin', 'a1@gmail.com', '$2y$10$NrXXM.EN6uBi0M5m2iqodurEVkIzK7qdDLbtyERYikdQroQ/kF6ZO', 'admin', '2026-04-23 14:45:25'),
(18, 'Staff', 's1@gmail.com', '$2y$10$0s3r.t/7rz4wXQGgdhEjD.HW6FvrG3yEwgwb8XgBLdpRrRKMvhTiW', 'staff', '2026-04-23 17:24:16'),
(28, 'Test Customer', 'test123@gmail.com', '$2y$10$gWdXrZbRYjXG9hp8mUUWG.67MdaAgiwKBOdeZ2Daa094kdSdOnc42', 'customer', '2026-05-11 18:04:00'),
(29, 'Test Staff', 'teststaff1@gmail.com', '$2y$10$ihE7gkOYbZCpwr5P/BPvQ.ZxE7QV0jMwQyLOuosS3ioeRy59RS48W', 'staff', '2026-05-11 18:19:50'),
(30, 'Test Staff 2', 'teststaff2@gmail.com', '$2y$10$yi1xWcaADUcPSsnM5G1cd.zN1wsx/Mi8VGNlDNuoTIC72KGUTzco2', 'staff', '2026-05-11 18:33:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `message_replies`
--
ALTER TABLE `message_replies`
  ADD PRIMARY KEY (`reply_id`);

--
-- Indexes for table `package_reviews`
--
ALTER TABLE `package_reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `support_messages`
--
ALTER TABLE `support_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `tour_bookings`
--
ALTER TABLE `tour_bookings`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tour_packages`
--
ALTER TABLE `tour_packages`
  ADD PRIMARY KEY (`package_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email_address` (`email_address`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `message_replies`
--
ALTER TABLE `message_replies`
  MODIFY `reply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `package_reviews`
--
ALTER TABLE `package_reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `support_messages`
--
ALTER TABLE `support_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tour_bookings`
--
ALTER TABLE `tour_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tour_packages`
--
ALTER TABLE `tour_packages`
  MODIFY `package_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
