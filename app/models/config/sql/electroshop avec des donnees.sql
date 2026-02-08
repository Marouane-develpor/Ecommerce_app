-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 08 fév. 2026 à 22:20
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `electroshop`
--

-- --------------------------------------------------------

--
-- Structure de la table `adresses`
--

DROP TABLE IF EXISTS `adresses`;
CREATE TABLE IF NOT EXISTS `adresses` (
  `id_adresse` int NOT NULL AUTO_INCREMENT,
  `pays` varchar(50) NOT NULL,
  `ville` varchar(50) NOT NULL,
  `nom_de_contact` varchar(100) NOT NULL,
  `tel` varchar(15) NOT NULL,
  `code_Postal` int NOT NULL,
  `par_defaut` tinyint(1) DEFAULT '0',
  `id_utilisateur` int NOT NULL,
  PRIMARY KEY (`id_adresse`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `adresses`
--

INSERT INTO `adresses` (`id_adresse`, `pays`, `ville`, `nom_de_contact`, `tel`, `code_Postal`, `par_defaut`, `id_utilisateur`) VALUES
(1, 'Maroc', '', '', '', 0, 0, 2);

-- --------------------------------------------------------

--
-- Structure de la table `ads`
--

DROP TABLE IF EXISTS `ads`;
CREATE TABLE IF NOT EXISTS `ads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `url` varchar(225) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `ads`
--

INSERT INTO `ads` (`id`, `nom`, `url`) VALUES
(1, 'iPhone 17 Pro Max', 'images/ads/ad iphone 17.png'),
(2, 'Samsung S25 Ultra', 'images/ads/ad samsung s 25 ultra.png'),
(3, 'PC Portables Pro', 'images/ads/Walton laptop ads.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `caracteristiques`
--

DROP TABLE IF EXISTS `caracteristiques`;
CREATE TABLE IF NOT EXISTS `caracteristiques` (
  `id_caracteristique` int NOT NULL AUTO_INCREMENT,
  `caracteristique` varchar(50) DEFAULT NULL,
  `value_caracteristique` varchar(50) NOT NULL,
  `id_Produit` int NOT NULL,
  PRIMARY KEY (`id_caracteristique`),
  KEY `id_Produit` (`id_Produit`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id_categorie` int NOT NULL AUTO_INCREMENT,
  `nomCategorie` varchar(100) NOT NULL,
  `description` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_categorie`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id_categorie`, `nomCategorie`, `description`, `image`) VALUES
(1, 'Smartphones', NULL, 'images/categories/smartphone categorie.png'),
(2, 'Laptops', NULL, 'images/categories/laptops categorie.png'),
(3, 'TV & Audio', NULL, 'images/categories/TV & AUDIO.png'),
(4, 'Electroménager', NULL, 'images/categories/Electromenagee.png');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id_commande` int NOT NULL AUTO_INCREMENT,
  `NumCommande` varchar(50) NOT NULL,
  `date_commande` datetime NOT NULL,
  `statut` enum('en_attente','en_cours','livrée','annulée','payé') NOT NULL DEFAULT 'en_attente',
  `mode_paiement` varchar(50) DEFAULT 'cod',
  `id_adresse` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  PRIMARY KEY (`id_commande`),
  KEY `id_adresse` (`id_adresse`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id_commande`, `NumCommande`, `date_commande`, `statut`, `mode_paiement`, `id_adresse`, `id_utilisateur`) VALUES
(1, 'CMD-6987DE0365293', '2026-02-08 01:51:15', 'en_attente', 'paypal', 1, 2);

-- --------------------------------------------------------

--
-- Structure de la table `images_produit`
--

DROP TABLE IF EXISTS `images_produit`;
CREATE TABLE IF NOT EXISTS `images_produit` (
  `id_image` int NOT NULL AUTO_INCREMENT,
  `url` varchar(255) NOT NULL,
  `texte_alt` varchar(225) DEFAULT NULL,
  `est_principal` tinyint(1) DEFAULT '0',
  `id_Produit` int NOT NULL,
  PRIMARY KEY (`id_image`),
  KEY `id_Produit` (`id_Produit`)
) ENGINE=MyISAM AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `images_produit`
--

INSERT INTO `images_produit` (`id_image`, `url`, `texte_alt`, `est_principal`, `id_Produit`) VALUES
(1, 'images/produits/Iphone 14 Pro.png', NULL, 1, 1),
(2, 'images/produits/Iphone 15 Pro.png', NULL, 1, 2),
(3, 'images/produits/Iphone 16 Pro.png', NULL, 1, 3),
(4, 'images/produits/samsung s23 ultra.png', NULL, 1, 4),
(5, 'images/produits/samsung s24 ultra.png', NULL, 1, 5),
(6, 'images/produits/samsung s25 ultra.png', NULL, 1, 6),
(7, 'images/produits/Asus laptop.png', NULL, 1, 7),
(8, 'images/produits/Hp laptop.png', NULL, 1, 8),
(9, 'images/produits/Macbook pro m5.png', NULL, 1, 9),
(10, 'images/produits/LG TV LED Smart TV.png', NULL, 1, 10),
(11, 'images/produits/Samsung Qled Smart Tv.png', NULL, 1, 11),
(12, 'images/produits/Goui G-Pods Pro Écouteurs Sans Fil Double Microphone.png', NULL, 1, 12),
(16, 'images/produits/HyperX Cloud III.png', NULL, 1, 13),
(20, 'images/produits/Maestro_ELITE_Bluetooth_Casque-removebg-preview.png', NULL, 1, 14),
(24, 'images/produits/MICRO ONDE MIDEA 25L.png', NULL, 1, 18),
(28, 'images/produits/Machine à Laver Samsung ww60j4260hs 6kg 1200tr.png', NULL, 1, 19),
(32, 'images/produits/Réfrigérateur 617L.png', NULL, 1, 20);

-- --------------------------------------------------------

--
-- Structure de la table `lignescommande`
--

DROP TABLE IF EXISTS `lignescommande`;
CREATE TABLE IF NOT EXISTS `lignescommande` (
  `id_produit` int NOT NULL,
  `id_commande` int NOT NULL,
  `quantité` int NOT NULL,
  `prixUnitaire` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_produit`,`id_commande`),
  KEY `id_commande` (`id_commande`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `lignescommande`
--

INSERT INTO `lignescommande` (`id_produit`, `id_commande`, `quantité`, `prixUnitaire`) VALUES
(18, 1, 1, 1200.00),
(19, 1, 1, 4500.00);

-- --------------------------------------------------------

--
-- Structure de la table `marques`
--

DROP TABLE IF EXISTS `marques`;
CREATE TABLE IF NOT EXISTS `marques` (
  `id_marque` int NOT NULL AUTO_INCREMENT,
  `nomMarque` varchar(50) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_marque`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `marques`
--

INSERT INTO `marques` (`id_marque`, `nomMarque`, `slug`) VALUES
(1, 'Samsung', NULL),
(2, 'Apple', NULL),
(3, 'LG', NULL),
(4, 'Sony', NULL),
(5, 'Bosh', NULL),
(6, 'Asus', NULL),
(7, 'HP', NULL),
(8, 'Goui', NULL),
(9, 'HyperX', NULL),
(10, 'Midea', NULL),
(11, 'Maestro', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expDate` datetime NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `id_produit` int NOT NULL AUTO_INCREMENT,
  `designation` varchar(100) NOT NULL,
  `prixAchat` decimal(10,2) NOT NULL,
  `prixVente` decimal(10,2) NOT NULL,
  `quantiteStock` int NOT NULL,
  `stock_critique` int NOT NULL,
  `description` text NOT NULL,
  `date_mise_en_vente` datetime DEFAULT NULL,
  `id_marque` int NOT NULL,
  `id_categorie` int NOT NULL,
  PRIMARY KEY (`id_produit`),
  KEY `id_marque` (`id_marque`),
  KEY `id_categorie` (`id_categorie`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id_produit`, `designation`, `prixAchat`, `prixVente`, `quantiteStock`, `stock_critique`, `description`, `date_mise_en_vente`, `id_marque`, `id_categorie`) VALUES
(1, 'iPhone 14 Pro', 8000.00, 11500.00, 15, 5, 'Le puissant iPhone 14 Pro avec puce A16 Bionic et écran Always-On.', '2026-02-07 21:44:02', 2, 1),
(2, 'iPhone 15 Pro', 9500.00, 13200.00, 10, 3, 'iPhone 15 Pro en titane, USB-C et bouton Action.', '2026-02-07 21:44:02', 2, 1),
(3, 'iPhone 16 Pro', 11000.00, 14900.00, 8, 2, 'Le tout dernier iPhone 16 Pro avec Camera Control.', '2026-02-07 21:44:02', 2, 1),
(4, 'Samsung Galaxy S23 Ultra', 7500.00, 10800.00, 12, 4, 'Performance ultime et stylet S Pen intégré.', '2026-02-07 21:44:02', 1, 1),
(5, 'Samsung Galaxy S24 Ultra', 9000.00, 12500.00, 9, 3, 'Intelligence artificielle Galaxy AI et écran ultra lumineux.', '2026-02-07 21:44:02', 1, 1),
(6, 'Samsung Galaxy S25 Ultra', 11000.00, 15500.00, 5, 2, 'Le futur de la téléphonie mobile par Samsung.', '2026-02-07 21:44:02', 1, 1),
(7, 'Asus Vivobook', 5000.00, 6800.00, 10, 2, 'Ordinateur portable performant avec écran NanoEdge.', '2026-02-07 22:15:52', 6, 2),
(8, 'HP Pavilion', 4500.00, 6200.00, 12, 3, 'Élégant et puissant, parfait pour le divertissement et la productivité.', '2026-02-07 22:15:52', 7, 2),
(9, 'MacBook Pro M5', 18000.00, 24500.00, 5, 1, 'La puissance absolue avec la nouvelle puce M5 d Apple.', '2026-02-07 22:15:52', 2, 2),
(10, 'LG TV LED Smart TV', 3500.00, 4800.00, 10, 2, 'Téléviseur intelligent LG avec une qualité d image exceptionnelle.', '2026-02-07 23:02:32', 3, 3),
(11, 'Samsung QLED Smart TV', 5500.00, 7200.00, 7, 2, 'Expérience visuelle immersive avec la technologie QLED de Samsung.', '2026-02-07 23:02:32', 1, 3),
(12, 'Goui G-Pods Pro', 250.00, 450.00, 20, 5, 'Écouteurs sans fil avec double microphone pour une clarté exceptionnelle.', '2026-02-08 00:13:07', 8, 3),
(13, 'HyperX Cloud III', 600.00, 950.00, 15, 3, 'Casque gaming légendaire avec un confort inégalé.', '2026-02-08 00:13:07', 9, 3),
(14, 'Maestro ELITE Bluetooth', 300.00, 550.00, 10, 2, 'Casque Bluetooth haute fidélité pour une expérience audio riche.', '2026-02-08 00:13:07', 11, 3),
(18, 'Micro-onde Midea 25L', 800.00, 1200.00, 7, 2, 'Micro-onde spacieux et puissant pour une cuisson rapide.', '2026-02-08 00:13:07', 10, 4),
(19, 'Lave-linge Samsung 6kg', 3200.00, 4500.00, 4, 2, 'Machine à laver performante avec technologie EcoBubble.', '2026-02-08 00:13:07', 1, 4),
(20, 'Réfrigérateur 617L', 7000.00, 9800.00, 4, 1, 'Réfrigérateur grand volume pour une conservation optimale.', '2026-02-08 00:13:07', 1, 4);

-- --------------------------------------------------------

--
-- Structure de la table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
CREATE TABLE IF NOT EXISTS `promotions` (
  `id_promo` int NOT NULL AUTO_INCREMENT,
  `valeur_discount` decimal(10,2) NOT NULL,
  `date_debut` datetime NOT NULL,
  `dure` int NOT NULL,
  `id_Produit` int NOT NULL,
  PRIMARY KEY (`id_promo`),
  KEY `id_Produit` (`id_Produit`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `nom`, `prenom`, `email`, `password`, `created_at`) VALUES
(2, 'ELHASSOUANI', 'Marouane', 'obitochi307@gmail.com', '$2y$10$AU9KookaSpSYDZaZgTrtt.KYQU63zhbtK.KJpSZMAEbe2XpHbMmFS', '2026-02-08 00:13:56');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `motDePasse` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'user',
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
