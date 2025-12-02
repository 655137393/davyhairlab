-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 27 nov. 2025 à 15:52
-- Version du serveur : 8.3.0
-- Version de PHP : 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `coiffure`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

DROP TABLE IF EXISTS `articles`;
CREATE TABLE IF NOT EXISTS `articles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `petite_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id`, `titre`, `petite_desc`, `image`, `description`) VALUES
(1, 'actus', 'azertylmù', '78290129-man-getting-haircut-by-hairstylist-at-barbershop-stylish-barber-and-client.jpg', 'azertyuiop^$qsdfghjlmù\r\n'),
(2, 'actus', 'azertylmù', '78290129-man-getting-haircut-by-hairstylist-at-barbershop-stylish-barber-and-client.jpg', 'azertyuiop^$qsdfghjlmù\r\n'),
(3, 'actus', 'ertyuiop^m$ù zertsdfghjkyuiolmù sdfghjklm', '78290129-man-getting-haircut-by-hairstylist-at-barbershop-stylish-barber-and-client.jpg', 'dfghjklmùcvbn,;:!');

-- --------------------------------------------------------

--
-- Structure de la table `articles_categories`
--

DROP TABLE IF EXISTS `articles_categories`;
CREATE TABLE IF NOT EXISTS `articles_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `articles_id` int NOT NULL,
  `categories_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `articles_categories`
--

INSERT INTO `articles_categories` (`id`, `articles_id`, `categories_id`) VALUES
(1, 2, 1),
(2, 3, 1),
(3, 4, 2);

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `noms` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `noms`) VALUES
(1, 'homme'),
(2, 'femme');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateurs_id` int NOT NULL,
  `sender` enum('utilisateurs','administrateur') NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL,
  `destinataire_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `utilisateurs_id`, `sender`, `message`, `created_at`, `destinataire_id`) VALUES
(1, 0, '', 'bonjour mr', '0000-00-00 00:00:00', 0),
(2, 2, '', 'bonjour', '2025-11-26 20:03:39', 0),
(3, 0, 'administrateur', 'comment', '2025-11-26 20:03:56', 2),
(4, 2, '', 'bien', '2025-11-26 20:05:53', 0),
(5, 0, 'administrateur', 'et vous', '2025-11-26 20:06:07', 2),
(6, 0, 'administrateur', 'bonjour et toi', '2025-11-27 12:34:36', 2),
(7, 0, 'administrateur', 'bonjour', '2025-11-27 12:35:25', 1),
(8, 0, 'administrateur', 'yo', '2025-11-27 12:38:29', 2),
(9, 2, '', 'je suis l\'utilisateur 2', '2025-11-27 12:39:37', 0),
(10, 0, 'administrateur', 'ha bon', '2025-11-27 12:39:56', 2),
(11, 1, '', 'je suis l\'utilisateur 1', '2025-11-27 12:40:53', 0),
(12, 0, 'administrateur', 'han je vois', '2025-11-27 12:41:15', 1);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `noms` varchar(255) NOT NULL,
  `numero` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `noms`, `numero`, `mot_de_passe`) VALUES
(1, 'chumgne fotso', '655137393', '$2y$10$Q8.ECiIsnm0P6Xz20uIL.e2G1KFew1uQMRlxdILVztOWaprNizF16'),
(2, 'chumgne fotso', '671112413', '$2y$10$aVGm0bntcusRENhge9nrMe77ycFyuodSS8/I0Wg36MQ0QrFckiwOm');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
