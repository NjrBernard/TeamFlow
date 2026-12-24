-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : mysql:3306
-- Généré le : ven. 06 fév. 2026 à 13:41
-- Version du serveur : 8.0.45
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
-- Structure de la table `Clients`
--

CREATE TABLE `Clients` (
  `id` int NOT NULL,
  `Nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `SIREN` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Adresse` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom_ref` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Prenom_ref` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Tel_ref` int NOT NULL,
  `Email_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Clients`
--


-- --------------------------------------------------------

--
-- Structure de la table `Equipes`
--

CREATE TABLE `Equipes` (
  `id` int NOT NULL,
  `Nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Equipes`
--


-- --------------------------------------------------------

--
-- Structure de la table `Equipes_Personnel`
--

CREATE TABLE `Equipes_Personnel` (
  `id_equipe` int NOT NULL,
  `id_personnel` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Equipes_Personnel`
--


-- --------------------------------------------------------

--
-- Structure de la table `Personnel`
--

CREATE TABLE `Personnel` (
  `id` int NOT NULL,
  `Prenom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Role` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `TJM` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `Password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reset_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `reset_used` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Personnel`
--


-- --------------------------------------------------------

--
-- Structure de la table `Projet`
--

CREATE TABLE `Projet` (
  `id` int NOT NULL,
  `Nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Date_debut` date NOT NULL,
  `Date_fin` date NOT NULL,
  `Effort_estime` int NOT NULL,
  `Statut` enum('en cours','terminé','annulé','non débuté') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'non débuté',
  `id_personnel` int NOT NULL,
  `id_client` int NOT NULL,
  `id_equipe` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Projet`
--


-- --------------------------------------------------------

--
-- Structure de la table `Projet_Personnel`
--

CREATE TABLE `Projet_Personnel` (
  `id_personnel` int NOT NULL,
  `id_projet` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Taches`
--

CREATE TABLE `Taches` (
  `id` int NOT NULL,
  `Nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Date_debut` date DEFAULT NULL,
  `Date_fin` date DEFAULT NULL,
  `Effort` float(10,1) NOT NULL,
  `Statut` enum('en cours','terminé','annulé','non débuté') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'non débuté',
  `id_projet` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Taches`
--


-- --------------------------------------------------------

--
-- Structure de la table `Taches_Personnel`
--

CREATE TABLE `Taches_Personnel` (
  `id_taches` int NOT NULL,
  `id_personnel` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Taches_Personnel`
--


--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Clients`
--
ALTER TABLE `Clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `SIREN` (`SIREN`);

--
-- Index pour la table `Equipes`
--
ALTER TABLE `Equipes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `Equipes_Personnel`
--
ALTER TABLE `Equipes_Personnel`
  ADD PRIMARY KEY (`id_equipe`,`id_personnel`),
  ADD KEY `id_personnel` (`id_personnel`);

--
-- Index pour la table `Personnel`
--
ALTER TABLE `Personnel`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `Projet`
--
ALTER TABLE `Projet`
  ADD PRIMARY KEY (`id`),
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
  ADD KEY `id_projet` (`id_projet`);

--
-- Index pour la table `Taches_Personnel`
--
ALTER TABLE `Taches_Personnel`
  ADD PRIMARY KEY (`id_taches`,`id_personnel`),
  ADD KEY `id_personnel` (`id_personnel`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Clients`
--
ALTER TABLE `Clients`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Equipes`
--
ALTER TABLE `Equipes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Personnel`
--
ALTER TABLE `Personnel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Projet`
--
ALTER TABLE `Projet`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Taches`
--
ALTER TABLE `Taches`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Equipes_Personnel`
--
ALTER TABLE `Equipes_Personnel`
  ADD CONSTRAINT `Equipes_Personnel_ibfk_1` FOREIGN KEY (`id_equipe`) REFERENCES `Equipes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `Equipes_Personnel_ibfk_2` FOREIGN KEY (`id_personnel`) REFERENCES `Personnel` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Projet`
--
ALTER TABLE `Projet`
  ADD CONSTRAINT `Projet_ibfk_1` FOREIGN KEY (`id_personnel`) REFERENCES `Personnel` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `Projet_ibfk_2` FOREIGN KEY (`id_client`) REFERENCES `Clients` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Projet_Personnel`
--
ALTER TABLE `Projet_Personnel`
  ADD CONSTRAINT `Projet_Personnel_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `Projet` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `Projet_Personnel_ibfk_2` FOREIGN KEY (`id_personnel`) REFERENCES `Personnel` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Taches`
--
ALTER TABLE `Taches`
  ADD CONSTRAINT `Taches_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `Projet` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `Taches_Personnel`
--
ALTER TABLE `Taches_Personnel`
  ADD CONSTRAINT `Taches_Personnel_ibfk_1` FOREIGN KEY (`id_personnel`) REFERENCES `Personnel` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `Taches_Personnel_ibfk_2` FOREIGN KEY (`id_taches`) REFERENCES `Taches` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Jeu de démonstration (données fictives). Mot de passe des trois comptes : demo1234
INSERT INTO Personnel (id, Prenom, Nom, Email, Role, TJM, Password) VALUES
(1, 'Alice', 'Durand', 'direction@example.com', 'Dirigeant', 600, '$2y$12$QVJjEJpW2HVMvQDt7gxrSeKzgld4pxiwihws/If9gr0TvIBhCRn0a'),
(2, 'Bruno', 'Martin', 'recruteur@example.com', 'Recruteur-Placeur', 450, '$2y$12$QVJjEJpW2HVMvQDt7gxrSeKzgld4pxiwihws/If9gr0TvIBhCRn0a'),
(3, 'Chloé', 'Petit', 'collaborateur@example.com', 'Collaborateur', 380, '$2y$12$QVJjEJpW2HVMvQDt7gxrSeKzgld4pxiwihws/If9gr0TvIBhCRn0a');
INSERT INTO Clients (id, Nom, SIREN, Adresse, Nom_ref, Prenom_ref, Tel_ref, Email_ref) VALUES
(1, 'Entreprise Démo', '000000000', '1 rue de l''Exemple, 34000 Montpellier', 'Roux', 'Camille', 600000000, 'contact@example.com');
INSERT INTO Equipes (id, Nom, Description) VALUES (1, 'Équipe Démo', 'Équipe de démonstration');
INSERT INTO Equipes_Personnel (id_equipe, id_personnel) VALUES (1, 2), (1, 3);
INSERT INTO Projet (id, Nom, Date_debut, Date_fin, Effort_estime, Statut, id_personnel, id_client, id_equipe) VALUES
(1, 'Refonte intranet', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 40, 'en cours', 2, 1, 1);
INSERT INTO Taches (id, Nom, Date_debut, Date_fin, Effort, Statut, id_projet) VALUES
(1, 'Maquettes', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 3, 'en cours', 1),
(2, 'Développement', DATE_ADD(CURDATE(), INTERVAL 6 DAY), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 10, 'non débuté', 1);
INSERT INTO Taches_Personnel (id_taches, id_personnel) VALUES (1, 3), (2, 3);
