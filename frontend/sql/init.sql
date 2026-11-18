-- phpMyAdmin SQL Dump
-- version 5.2.2deb1+deb13u1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : dim. 08 nov. 2026 à 13:54
-- Version du serveur : 11.8.6-MariaDB-0+deb13u1 from Debian
-- Version de PHP : 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `SAE301`
--

-- --------------------------------------------------------

--
-- Structure de la table `Composant`
--

CREATE TABLE `Composant` (
  `code_composant` varchar(15) NOT NULL,
  `libelle` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Drone`
--

CREATE TABLE `Drone` (
  `id_drone` int(2) NOT NULL,
  `nom` varchar(15) NOT NULL,
  `modele` varchar(15) NOT NULL,
  `description` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Grandeur`
--

CREATE TABLE `Grandeur` (
  `id_grandeur` int(2) NOT NULL,
  `libelle` varchar(15) NOT NULL,
  `unite` varchar(5) NOT NULL,
  `valeur_min` int(5) NOT NULL,
  `valeur_max` int(5) NOT NULL,
  `code_composant` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Identifiant_Generateur`
--

CREATE TABLE `Identifiant_Generateur` (
  `id_generateur` int(2) NOT NULL,
  `nom` varchar(15) NOT NULL,
  `jeton` varchar(100) NOT NULL,
  `actif` tinyint(1) NOT NULL,
  `derniere_utilisation` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Mesure`
--

CREATE TABLE `Mesure` (
  `id_mesure` int(25) NOT NULL,
  `valeur` int(11) NOT NULL,
  `id_prelevement` int(2) NOT NULL,
  `id_grandeur` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Déclencheurs `Mesure`
--
DELIMITER $$
CREATE TRIGGER `chk_valeur_mesure` BEFORE INSERT ON `Mesure` FOR EACH ROW BEGIN

DECLARE v_min_autorise INT;
DECLARE v_max_autorise INT;

SELECT valeur_min, valeur_max INTO v_min_autorise, v_max_autorise
FROM Grandeur
WHERE id_grandeur = NEW.id_grandeur;

IF NEW.valeur <= v_min_autorise OR NEW.valeur >= v_max_autorise THEN
	SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = "Erreur : la valeur doit être compris entre les bornes de la grandeur";
END IF;

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `Mission`
--

CREATE TABLE `Mission` (
  `id_mission` int(2) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `description` varchar(100) NOT NULL,
  `date_prevue` datetime NOT NULL,
  `id_drone` int(2) NOT NULL,
  `id_utilisateur` int(2) NOT NULL,
  `id_statut` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Prelevement`
--

CREATE TABLE `Prelevement` (
  `id_prelevement` int(2) NOT NULL,
  `num_sequence` int(2) NOT NULL,
  `instant_acquisition` datetime NOT NULL,
  `id_session` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Role`
--

CREATE TABLE `Role` (
  `id_role` int(2) NOT NULL,
  `code` varchar(15) NOT NULL,
  `libelle` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Session_Generation`
--

CREATE TABLE `Session_Generation` (
  `id_session` int(2) NOT NULL,
  `date_debut` datetime NOT NULL,
  `date_fin` datetime NOT NULL,
  `id_statut` int(2) NOT NULL,
  `id_mission` int(2) NOT NULL,
  `id_identifiant` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Seuil_Alerte`
--

CREATE TABLE `Seuil_Alerte` (
  `id_seuil` int(2) NOT NULL,
  `seuil_min` int(5) NOT NULL,
  `seuil_max` int(5) NOT NULL,
  `id_grandeur` int(2) NOT NULL,
  `id_mission` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Statut_Mission`
--

CREATE TABLE `Statut_Mission` (
  `id_statut` int(2) NOT NULL,
  `libelle` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Statut_Session`
--

CREATE TABLE `Statut_Session` (
  `id_statut` int(2) NOT NULL,
  `libelle` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Utilisateur`
--

CREATE TABLE `Utilisateur` (
  `id_utilisateur` int(2) NOT NULL,
  `nom` varchar(15) NOT NULL,
  `prenom` varchar(15) NOT NULL,
  `email` varchar(30) NOT NULL,
  `login` varchar(30) NOT NULL,
  `password_hash` varchar(100) NOT NULL,
  `code_role` varchar(15) NOT NULL,
  `actif` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Composant`
--
ALTER TABLE `Composant`
  ADD PRIMARY KEY (`code_composant`);

--
-- Index pour la table `Drone`
--
ALTER TABLE `Drone`
  ADD PRIMARY KEY (`id_drone`);

--
-- Index pour la table `Grandeur`
--
ALTER TABLE `Grandeur`
  ADD PRIMARY KEY (`id_grandeur`),
  ADD KEY `code_composant` (`code_composant`);

--
-- Index pour la table `Identifiant_Generateur`
--
ALTER TABLE `Identifiant_Generateur`
  ADD PRIMARY KEY (`id_generateur`);

--
-- Index pour la table `Mesure`
--
ALTER TABLE `Mesure`
  ADD PRIMARY KEY (`id_mesure`),
  ADD KEY `id_prelevement` (`id_prelevement`),
  ADD KEY `id_grandeur` (`id_grandeur`);

--
-- Index pour la table `Mission`
--
ALTER TABLE `Mission`
  ADD PRIMARY KEY (`id_mission`),
  ADD KEY `id_drone` (`id_drone`),
  ADD KEY `id_statut` (`id_statut`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `Prelevement`
--
ALTER TABLE `Prelevement`
  ADD PRIMARY KEY (`id_prelevement`),
  ADD KEY `id_session` (`id_session`);

--
-- Index pour la table `Role`
--
ALTER TABLE `Role`
  ADD PRIMARY KEY (`id_role`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Index pour la table `Session_Generation`
--
ALTER TABLE `Session_Generation`
  ADD PRIMARY KEY (`id_session`),
  ADD KEY `id_identifiant` (`id_identifiant`),
  ADD KEY `id_mission` (`id_mission`),
  ADD KEY `id_statut` (`id_statut`);

--
-- Index pour la table `Seuil_Alerte`
--
ALTER TABLE `Seuil_Alerte`
  ADD PRIMARY KEY (`id_seuil`),
  ADD KEY `id_grandeur` (`id_grandeur`),
  ADD KEY `id_mission` (`id_mission`);

--
-- Index pour la table `Statut_Mission`
--
ALTER TABLE `Statut_Mission`
  ADD PRIMARY KEY (`id_statut`);

--
-- Index pour la table `Statut_Session`
--
ALTER TABLE `Statut_Session`
  ADD PRIMARY KEY (`id_statut`);

--
-- Index pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD KEY `code_role` (`code_role`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Drone`
--
ALTER TABLE `Drone`
  MODIFY `id_drone` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Grandeur`
--
ALTER TABLE `Grandeur`
  MODIFY `id_grandeur` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Identifiant_Generateur`
--
ALTER TABLE `Identifiant_Generateur`
  MODIFY `id_generateur` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Mesure`
--
ALTER TABLE `Mesure`
  MODIFY `id_mesure` int(25) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Mission`
--
ALTER TABLE `Mission`
  MODIFY `id_mission` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Prelevement`
--
ALTER TABLE `Prelevement`
  MODIFY `id_prelevement` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Role`
--
ALTER TABLE `Role`
  MODIFY `id_role` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Session_Generation`
--
ALTER TABLE `Session_Generation`
  MODIFY `id_session` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Seuil_Alerte`
--
ALTER TABLE `Seuil_Alerte`
  MODIFY `id_seuil` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Statut_Mission`
--
ALTER TABLE `Statut_Mission`
  MODIFY `id_statut` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Statut_Session`
--
ALTER TABLE `Statut_Session`
  MODIFY `id_statut` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  MODIFY `id_utilisateur` int(2) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Grandeur`
--
ALTER TABLE `Grandeur`
  ADD CONSTRAINT `Grandeur_ibfk_1` FOREIGN KEY (`code_composant`) REFERENCES `Composant` (`code_composant`);

--
-- Contraintes pour la table `Mesure`
--
ALTER TABLE `Mesure`
  ADD CONSTRAINT `Mesure_ibfk_1` FOREIGN KEY (`id_prelevement`) REFERENCES `Prelevement` (`id_prelevement`),
  ADD CONSTRAINT `Mesure_ibfk_2` FOREIGN KEY (`id_grandeur`) REFERENCES `Grandeur` (`id_grandeur`);

--
-- Contraintes pour la table `Mission`
--
ALTER TABLE `Mission`
  ADD CONSTRAINT `Mission_ibfk_1` FOREIGN KEY (`id_drone`) REFERENCES `Drone` (`id_drone`),
  ADD CONSTRAINT `Mission_ibfk_2` FOREIGN KEY (`id_statut`) REFERENCES `Statut_Mission` (`id_statut`),
  ADD CONSTRAINT `Mission_ibfk_3` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `Prelevement`
--
ALTER TABLE `Prelevement`
  ADD CONSTRAINT `Prelevement_ibfk_1` FOREIGN KEY (`id_session`) REFERENCES `Session_Generation` (`id_session`);

--
-- Contraintes pour la table `Session_Generation`
--
ALTER TABLE `Session_Generation`
  ADD CONSTRAINT `Session_Generation_ibfk_1` FOREIGN KEY (`id_identifiant`) REFERENCES `Identifiant_Generateur` (`id_generateur`),
  ADD CONSTRAINT `Session_Generation_ibfk_2` FOREIGN KEY (`id_mission`) REFERENCES `Mission` (`id_mission`),
  ADD CONSTRAINT `Session_Generation_ibfk_3` FOREIGN KEY (`id_statut`) REFERENCES `Statut_Session` (`id_statut`);

--
-- Contraintes pour la table `Seuil_Alerte`
--
ALTER TABLE `Seuil_Alerte`
  ADD CONSTRAINT `Seuil_Alerte_ibfk_1` FOREIGN KEY (`id_grandeur`) REFERENCES `Grandeur` (`id_grandeur`),
  ADD CONSTRAINT `Seuil_Alerte_ibfk_2` FOREIGN KEY (`id_mission`) REFERENCES `Mission` (`id_mission`);

--
-- Contraintes pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  ADD CONSTRAINT `Utilisateur_ibfk_1` FOREIGN KEY (`code_role`) REFERENCES `Role` (`code`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


INSERT INTO Composant (code_composant, libelle) VALUES
('BME280', 'Waveshare BME280 Environmental Sensor'),
('MPU-6050', 'GY-521 MPU-6050');

INSERT INTO Role (id_role, code, libelle) VALUES
(1, 'op', 'opérateur'),
(2, 'admin', 'administrateur');