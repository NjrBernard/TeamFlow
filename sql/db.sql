-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : mysql:3306
-- Généré le : mer. 07 jan. 2026 à 13:39
-- Version du serveur : 8.0.44
-- Version de PHP : 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `nutrition`
--

-- --------------------------------------------------------

--
-- Structure de la table `Client`
--

CREATE TABLE `Client` (
  `id` int NOT NULL,
  `Nom` varchar(20) NOT NULL,
  `SIREN` int DEFAULT NULL,
  `id_projet` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Personnel`
--

CREATE TABLE `Personnel` (
  `id` int NOT NULL,
  `Prenom` varchar(20) NOT NULL,
  `Nom` varchar(20) NOT NULL,
  `Rôle` varchar(30) DEFAULT NULL,
  `TJM` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Projet`
--

CREATE TABLE `Projet` (
  `id` int NOT NULL,
  `Nom` varchar(20) NOT NULL,
  `Date_début` date DEFAULT NULL,
  `Date_fin` date DEFAULT NULL,
  `id_personnel` int DEFAULT NULL,
  `id_client` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Projet_Personnel`
--

CREATE TABLE `Projet_Personnel` (
  `id_personnel` int NOT NULL,
  `id_projet` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Taches`
--

CREATE TABLE `Taches` (
  `id` int NOT NULL,
  `Nom` varchar(20) NOT NULL,
  `Date_début` date DEFAULT NULL,
  `Date_fin` date DEFAULT NULL,
  `id_projet` int DEFAULT NULL,
  `effort` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Taches_Personnel`
--

CREATE TABLE `Taches_Personnel` (
  `id_taches` int NOT NULL,
  `id_personnel` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Client`
--
ALTER TABLE `Client`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Nom` (`Nom`),
  ADD KEY `id_projet` (`id_projet`);

--
-- Index pour la table `Personnel`
--
ALTER TABLE `Personnel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Prenom` (`Prenom`),
  ADD UNIQUE KEY `Nom` (`Nom`);

--
-- Index pour la table `Projet`
--
ALTER TABLE `Projet`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Nom` (`Nom`),
  ADD KEY `id_personnel` (`id_personnel`),
  ADD KEY `id_client` (`id_client`);

--
-- Index pour la table `Projet_Personnel`
--
ALTER TABLE `Projet_Personnel`
  ADD PRIMARY KEY (`id_personnel`,`id_projet`),
  ADD KEY `id_projet` (`id_projet`);

--
-- Index pour la table `Taches`
--
ALTER TABLE `Taches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Nom` (`Nom`),
  ADD KEY `id_projet` (`id_projet`);

--
-- Index pour la table `Taches_Personnel`
--
ALTER TABLE `Taches_Personnel`
  ADD PRIMARY KEY (`id_taches`,`id_personnel`),
  ADD KEY `id_personnel` (`id_personnel`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Client`
--
ALTER TABLE `Client`
  ADD CONSTRAINT `Client_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `Projet` (`id`);

--
-- Contraintes pour la table `Projet`
--
ALTER TABLE `Projet`
  ADD CONSTRAINT `Projet_ibfk_2` FOREIGN KEY (`id_client`) REFERENCES `Client` (`id`);

--
-- Contraintes pour la table `Projet_Personnel`
--
ALTER TABLE `Projet_Personnel`
  ADD CONSTRAINT `Projet_Personnel_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `Projet` (`id`),
  ADD CONSTRAINT `Projet_Personnel_ibfk_2` FOREIGN KEY (`id_personnel`) REFERENCES `Personnel` (`id`);

--
-- Contraintes pour la table `Taches`
--
ALTER TABLE `Taches`
  ADD CONSTRAINT `Taches_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `Projet` (`id`);

--
-- Contraintes pour la table `Taches_Personnel`
--
ALTER TABLE `Taches_Personnel`
  ADD CONSTRAINT `Taches_Personnel_ibfk_1` FOREIGN KEY (`id_personnel`) REFERENCES `Personnel` (`id`),
  ADD CONSTRAINT `Taches_Personnel_ibfk_2` FOREIGN KEY (`id_personnel`) REFERENCES `Personnel` (`id`),
  ADD CONSTRAINT `Taches_Personnel_ibfk_3` FOREIGN KEY (`id_taches`) REFERENCES `Taches` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
