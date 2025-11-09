-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2023 at 12:59 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projet`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `confirmpassword` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`, `confirmpassword`) VALUES
(1, 'karim a', 'karim@gmail.com', '123456789', '123456789');

-- --------------------------------------------------------

--
-- Table structure for table `commande`
--

CREATE TABLE `commande` (
  `id` int(11) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `livreur_id` int(11) NOT NULL,
  `Adresse_de_livraison` varchar(50) NOT NULL,
  `email` varchar(30) NOT NULL,
  `id_cusine` int(11) NOT NULL,
  `date_commande` datetime NOT NULL,
  `num_telephone` int(11) NOT NULL,
  `comm_cof` int(11) NOT NULL,
  `articles` int(11) NOT NULL,
  `quantities` int(11) NOT NULL,
  `confirmed` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `commande`
--

INSERT INTO `commande` (`id`, `nom`, `prenom`, `livreur_id`, `Adresse_de_livraison`, `email`, `id_cusine`, `date_commande`, `num_telephone`, `comm_cof`, `articles`, `quantities`, `confirmed`) VALUES
(1, 'abou amer', 'mohamed', 5, 'La Grande Mosqué', 'addamohamed099@gmail.com', 2, '2023-05-27 19:16:00', 549380267, 1, 1, 2, 1),
(2, 'Adda ', 'Mohamed', 0, 'La Grande Mosqué', 'addamohamed099@gmail.com', 3, '2023-05-27 12:00:00', 549380267, 0, 2, 3, 0),
(4, 'karim', 'doukkech', 0, 'la grounde poste', 'doukkech@gmail.com', 5, '2023-05-28 10:15:00', 547896521, 0, 3, 4, 0),
(5, 'Karim', 'Doukkech', 0, 'Chlef vile ', 'dekiche1995@gmail.com', 2, '2023-05-28 22:00:00', 705141258, 0, 4, 5, 0);

-- --------------------------------------------------------

--
-- Table structure for table `cusine`
--

CREATE TABLE `cusine` (
  `id` int(11) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `num_telephone` int(11) NOT NULL,
  `password` varchar(30) NOT NULL,
  `adresse` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `Date` date DEFAULT NULL,
  `region` varchar(20) NOT NULL,
  `photo` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cusine`
--

INSERT INTO `cusine` (`id`, `nom`, `prenom`, `num_telephone`, `password`, `adresse`, `email`, `Date`, `region`, `photo`) VALUES
(2, 'Aboue', 'Amer', 783237752, '123456789', 'bouga', 'amer@gmail.com', NULL, 'CHLEF', 0x696e736372697074696f6e2e706e67),
(3, 'Ome', 'Mhamed', 678954212, '123456789', 'Chlef', 'mhamed@gmail.com', NULL, 'CHLEF', 0x6261636b2e6a7067),
(5, 'Aboue', 'Djolia', 678953214, '123456789', 'oulad Fares', 'djolia@gmail.com', NULL, 'CHLEF', 0x6261636b2e6a7067);

-- --------------------------------------------------------

--
-- Table structure for table `edit`
--

CREATE TABLE `edit` (
  `edit_id` int(11) NOT NULL,
  `edit_titre` varchar(20) NOT NULL,
  `edit_contente` text NOT NULL,
  `edit_prix` double NOT NULL,
  `photo` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `livere`
--

CREATE TABLE `livere` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `Livraison` varchar(20) NOT NULL,
  `command_content` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Date` date NOT NULL,
  `region` varchar(20) NOT NULL,
  `articles` varchar(255) NOT NULL,
  `quantities` int(11) NOT NULL,
  `num_telephone` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `livere`
--

INSERT INTO `livere` (`id`, `nom`, `prenom`, `address`, `phone`, `Livraison`, `command_content`, `price`, `email`, `password`, `Date`, `region`, `articles`, `quantities`, `num_telephone`) VALUES
(1, 'Adda', 'Mohamed', 'Chlef', 549380267, '', 0, 0, 'mohamedamer@gmail.com', '123456789', '0000-00-00', 'CHLEF', '', 0, 0),
(5, 'Karim', 'Doukkech', 'oulad Fares', 645987415, '', 0, 0, 'karim@gmail.com', '123456789', '0000-00-00', 'CHLEF', '', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(20) NOT NULL,
  `titre` varchar(20) NOT NULL,
  `content` text NOT NULL,
  `prix` double NOT NULL,
  `photo` blob NOT NULL,
  `cusineur_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `titre`, `content`, `prix`, `photo`, `cusineur_id`) VALUES
(1, 'El Homes', 'Mokabilat', 350, 0x376f6d65732e6a7067, 5),
(2, 'Chowarma', 'Plat spicial', 250, 0x63686f77726d612e6a7067, 3),
(3, 'Falafel', 'Plate', 250, 0x66616c6166656c2e6a7067, 3),
(4, 'Fate Ghazoua', 'Plate', 350, 0x666174655f6768617a6f75612e6a7067, 5),
(5, 'Foule', 'Plate', 300, 0x666f6c652e6a7067, 2),
(6, 'Ghatif', 'Plate', 360, 0x6768617469662e6a7067, 3),
(7, 'Jue Carcader', 'Jue', 170, 0x6a75655f63617263616465722e6a7067, 2),
(8, 'Jue Kharoube', 'Jue', 270, 0x6a75655f6b6861726f7562652e6a7067, 3),
(9, 'Jue Mandja', 'Jue', 270, 0x6a75655f6d616e646a612e6a7067, 5),
(10, 'Kabsa', 'Plate', 400, 0x6b616273612e6a7067, 2),
(11, 'Kenaf', 'Plate', 450, 0x6b656e61662e6a7067, 3),
(12, 'Ma9loba', 'Plate', 360, 0x6d61396c6f62612e6a7067, 5),
(13, 'Maftole', 'Plate', 340, 0x6d6166746f6c652e6a7067, 3),
(14, 'Mansef', 'Plate', 290, 0x6d616e7365662e6a7067, 5),
(15, 'Maskhan', 'Plate', 230, 0x6d61736b68616e2e6a7067, 5),
(16, 'Warak  Ainab', 'Plate', 450, 0x77617239615f33696e61622e6a7067, 2);

-- --------------------------------------------------------

--
-- Table structure for table `suppriimer`
--

CREATE TABLE `suppriimer` (
  `delete_entity_id` int(11) NOT NULL,
  `raison` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `birthday` date NOT NULL,
  `email` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cusine`
--
ALTER TABLE `cusine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `edit`
--
ALTER TABLE `edit`
  ADD PRIMARY KEY (`edit_id`);

--
-- Indexes for table `livere`
--
ALTER TABLE `livere`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `commande`
--
ALTER TABLE `commande`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cusine`
--
ALTER TABLE `cusine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `edit`
--
ALTER TABLE `edit`
  MODIFY `edit_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `livere`
--
ALTER TABLE `livere`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
