-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 04 déc. 2026 à 18:57
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `techsolutions`
--

-- --------------------------------------------------------

--
-- Structure de la table `actualites`
--

CREATE TABLE `actualites` (
  `id` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `lien` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date_publication` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `actualites`
--

INSERT INTO `actualites` (`id`, `titre`, `lien`, `description`, `date_publication`) VALUES
(1, 'Claude AI - OPUS 5.5', 'https://www.anthropic.com/claude-opus-5-5', 'Tout savoir sur le nouveau modèle de Claude AI - OPUS 5.5', '2026-09-22 12:00:00'),
(2, 'Chat GPT - GPT 6 Astra', 'https://openai.com/fr-FR/index/gpt-6-astra/', 'Tout savoir sur le nouveau modèle de Chat GPT - GPT 6 Astra', '2026-09-03 12:00:00'),
(3, 'Chat GPT - GPT 6 Sol & Luna', 'https://openai.com/fr-FR/index/introducing-gpt-6-sol-and-luna/', 'Chat GPT élargi sa gamme de modèle avec GPT 6 Sol & GPT 6 Luna.', '2026-09-22 12:00:00'),
(4, 'Chat GPT - GPT 6.1 Sol', 'https://openai.com/fr-FR/index/introducing-gpt-6-1-sol/', 'Chat GPT sort un nouveau modèle GPT 6.1 Sol', '2026-09-29 12:00:00'),
(5, 'Chat GPT - GPT 6.1 Terra', 'https://openai.com/fr-FR/index/introducing-gpt-6-1-terra/', 'Chat GPT sort GPT 6.1 Terra ', '2026-10-26 12:00:00'),
(6, 'Chat GPT - GPT-6.2 Astra et Sol', 'https://openai.com/fr-FR/index/introducing-gpt-6-2-astra-sol/', 'Chat GPT sort GPT-6.2 Astra et Sol', '2026-11-17 12:00:00'),
(7, 'Claude AI - Fable 5.2 et Mythos 5.2', 'https://www.anthropic.com/claude-fable-and-mythos-5-2', 'Claude AI sort les modèles Fable 5.2 et Mythos 5.2.', '2026-11-09 12:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `entreprise` tinyint(1) NOT NULL DEFAULT 0,
  `entreprise_nom` varchar(100) DEFAULT NULL,
  `entreprise_siret` varchar(14) DEFAULT NULL,
  `entreprise_adresse` varchar(200) DEFAULT NULL,
  `entreprise_numero` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `email`, `mot_de_passe`, `prenom`, `nom`, `entreprise`, `entreprise_nom`, `entreprise_siret`, `entreprise_adresse`, `entreprise_numero`) VALUES
(1, 'lucas.dales19270@gmail.com', '$2y$10$dZ5aXQaXyxpGjr52doOGaOxCJ5pKztHGeg4RjR2ljsDs8Fo.OmAl2', 'Lucas', 'Dales', 0, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `identifiant` varchar(30) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `service` varchar(50) NOT NULL,
  `poste` varchar(50) DEFAULT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `identifiant`, `mot_de_passe`, `prenom`, `nom`, `service`, `poste`, `role`) VALUES
(1, 'mdurand', '$2y$10$vqe5fkP2ryPoUE96THv6FOFXZRdPtBr4f7vXTapkS8ttZGqGnl3k6', 'Martin', 'Durand', 'Direction', 'Directeur Général', 'admin'),
(2, 'jmoreau', '$2y$10$jOQkVohG9Wop05m2DRK4oeWF9BvQOpFSD7diOKk7tqjKFcsFGza1e', 'Julie', 'Moreau', 'Support client', NULL, 'salarie'),
(3, 'kbenali', '$2y$10$Y/jNL7QzWTgQSVvksgvMcurUkxhm44USrNVyb9Xn11GaTMf0cphMi', 'Karim', 'Benali', 'Ressources humaines et administration', NULL, 'salarie'),
(4, 'lpetit', '$2y$10$2pb6l6kMoi4g6WfuLCxL4.qkdMVnL5tAFZDTTm0geFyIVU8gX96yi', 'Lucas', 'Petit', 'Développement logiciel', NULL, 'salarie'),
(5, 'sgarcia', '$2y$10$JQBCFjkDogy0oqT8HrWcYOcUfXFBH0EY.uhEjoh1Qs0b8VmMJzb76', 'Sofia', 'Garcia', 'Développement logiciel', NULL, 'salarie'),
(6, 'tleroy', '$2y$10$9x/5wctmjgSviMwRDy3Ltur8hNKzkYcLMppJhztKrkYkh5dIGedXe', 'Thomas', 'Leroy', 'Gestion des infrastructures systèmes et réseau', NULL, 'salarie'),
(7, 'cfontaine', '$2y$10$shYG6/Ewg592.jpA4A.6JuhoCV1Ocqz4npo4AamT79N8e1.hI7Ayu', 'Camille', 'Fontaine', 'Marketing et vente', NULL, 'salarie'),
(8, 'nrousseau', '$2y$10$JNoVNF.WdJ79N36CFQJIOuF2ZVb2nhceYS/h5EiVuPz2TKKEN1TMW', 'Nadia', 'Rousseau', 'Marketing et vente', NULL, 'salarie'),
(9, 'alise', '$2y$10$xmVu/jkdYfGt/XVmTK3c8e4kk4wEpGNR5Dtu9KZQRRzYGDruKNYNC', 'Anna', 'Lise', 'Direction', 'Directrice des opérations', 'salarie'),
(10, 'cmarchand', '$2y$10$xmVu/jkdYfGt/XVmTK3c8e4kk4wEpGNR5Dtu9KZQRRzYGDruKNYNC', 'Corentin', 'Marchand', 'Direction', NULL, 'salarie'),
(11, 'ilaurent', '$2y$10$xmVu/jkdYfGt/XVmTK3c8e4kk4wEpGNR5Dtu9KZQRRzYGDruKNYNC', 'Isabelle', 'Laurent', 'Direction', NULL, 'salarie'),
(12, 'obertrand', '$2y$10$xmVu/jkdYfGt/XVmTK3c8e4kk4wEpGNR5Dtu9KZQRRzYGDruKNYNC', 'Olivier', 'Bertrand', 'Direction', NULL, 'salarie'),
(13, 'agirard', '$2y$10$Y61aeHi81F/9ZQWChUUK7eDTc35j3ftBHe8pCw/1jnMizcTYSTMXC', 'Antoine', 'Girard', 'Développement logiciel', NULL, 'salarie'),
(14, 'cbonnet', '$2y$10$z6eP7Wpvxflo0TtKcOAOcuQpnsB3JmX2f3fBCggZ8Z7HuTcwnWY2y', 'Chloé', 'Bonnet', 'Développement logiciel', NULL, 'salarie'),
(15, 'hlambert', '$2y$10$S4h36uM35g3oMHR2fhxwaed7t8pTOK33vuR0aztU09ZCa39mtZqGW', 'Hugo', 'Lambert', 'Développement logiciel', NULL, 'salarie'),
(16, 'lfournier', '$2y$10$bczH13ozXFB/Hd6bNm01POcvWnPZo4fKJxy.ZiktbuCL61hUnJoYy', 'Léa', 'Fournier', 'Développement logiciel', NULL, 'salarie'),
(17, 'mrey', '$2y$10$FH0rc6m4gyZUrRktX7CK4e54MTDxSy..lr4Y0XM6Fsuh3TYtJ6Kcq', 'Maxime', 'Rey', 'Développement logiciel', NULL, 'salarie'),
(18, 'imercier', '$2y$10$vJ1cMg8AoeH9qWgpAOj/zOdapjs/ZLNeH0OOT6S8mBHTCDy8xJFT.', 'Inès', 'Mercier', 'Développement logiciel', NULL, 'salarie'),
(19, 'jfaure', '$2y$10$pLmqf5EQ3jdrapnTs.gwzeBrzB8fhhORAZyq677OEdm4yl8f2Fnia', 'Julien', 'Faure', 'Développement logiciel', NULL, 'salarie'),
(20, 'mblanc', '$2y$10$7/UHAjssUbZC1joPrtOB1.1CGmD6KR0juKYNlz4pQ29mqc2SFzhs.', 'Manon', 'Blanc', 'Développement logiciel', NULL, 'salarie'),
(21, 'rguerin', '$2y$10$D0OM63eVsfXdaXyW49pkaezTaBVbCPNh4PgLuEEQ.cqVJlfMHYTe.', 'Romain', 'Guerin', 'Développement logiciel', NULL, 'salarie'),
(22, 'smuller', '$2y$10$FzaxRlhYu2mo.LUIrXBGmePmzuLFoeluG6qDJEn1IvmC82aZeQxUW', 'Sarah', 'Muller', 'Développement logiciel', NULL, 'salarie'),
(23, 'nhenry', '$2y$10$ZpY5N4Zwr7CCPpH5fULBbuVEwqg5dXixKbkhLXlaKU0oNbyR2CPVi', 'Nicolas', 'Henry', 'Développement logiciel', NULL, 'salarie'),
(24, 'eroussel', '$2y$10$FExypuwSoTK9ITKNjUdexeX0fegp093Q2dlOBZ2.BDzsF8Ha.1s8G', 'Emma', 'Roussel', 'Développement logiciel', NULL, 'salarie'),
(25, 'knicolas', '$2y$10$jsILnas4IwQChDpMRQpse.4Sx/kGhnq/uAaRFuwtZ0jU.2bpS3sj.', 'Kevin', 'Nicolas', 'Développement logiciel', NULL, 'salarie'),
(26, 'mperrin', '$2y$10$/wyp9KLt7OuLjsz/RDlBmuSkVKkLPKFdl.N6tLIY9ZDPsnaksuZxK', 'Mathieu', 'Perrin', 'Gestion des infrastructures systèmes et réseau', NULL, 'salarie'),
(27, 'lmorin', '$2y$10$7CJ/cJfoIYRRKouUgnPwQ.mrYTJZu/61TUT68Y2J4ljCWUjZ7gtdy', 'Laura', 'Morin', 'Gestion des infrastructures systèmes et réseau', NULL, 'salarie'),
(28, 'amathieu', '$2y$10$CvSaIeLJQHqEo7jmEm3YYuby.V1yCYo5ORvcli9Vn8BtypUeS1nui', 'Alexandre', 'Mathieu', 'Gestion des infrastructures systèmes et réseau', NULL, 'salarie'),
(29, 'pclement', '$2y$10$cHxFbroKFNjs.qiV4mbJUe0Evl6F4rEc.sY4oCQSqGA.g03KFwjfC', 'Pauline', 'Clement', 'Gestion des infrastructures systèmes et réseau', NULL, 'salarie'),
(30, 'cgauthier', '$2y$10$F2MyF6tyxK8CK3etMQj/auQ6YBMPeXh2VjqVnwlzfVoJglQ3RHATC', 'Clara', 'Gauthier', 'Design UX/UI', NULL, 'salarie'),
(31, 'ldumont', '$2y$10$DWLhrsSD62ZpflYYa1A/aefvcjsF7E7shV5ZIFFr4QtNBhm5.vr8.', 'Louis', 'Dumont', 'Design UX/UI', NULL, 'salarie'),
(32, 'zlopez', '$2y$10$ldDpbdolr08O59SizJr64OkTDS/MZT4GIb4AZ.RyfmDSU/pQaLcUO', 'Zoé', 'Lopez', 'Design UX/UI', NULL, 'salarie'),
(33, 'gfontaine', '$2y$10$7erjNFsbkHIGCESUGBZOBeDkBb6z7yGg6pRa7lCpWrf.Tn9fq6QBO', 'Gabriel', 'Fontaine', 'Design UX/UI', NULL, 'salarie'),
(34, 'jchevalier', '$2y$10$QhgY4ocsrLW/QEB1Hf3/NOt7AjdlnIPcR3IOIA5O2peOZR5GsBQdy', 'Jade', 'Chevalier', 'Design UX/UI', NULL, 'salarie'),
(35, 'probin', '$2y$10$bx8wfLpIvuM3AFuRVGAoPuHUzVollvoce0yKuIsJg/2v6tMcWj0ym', 'Pierre', 'Robin', 'Marketing et vente', NULL, 'salarie'),
(36, 'emasson', '$2y$10$eLUIm1FBfYqWbOevIXOKD.BNFTxKC2B3UM7zL2S3O4/0nNxOSyKu2', 'Elodie', 'Masson', 'Marketing et vente', NULL, 'salarie'),
(37, 'ysanchez', '$2y$10$z.GM2rOmV7eSnYxq.lZEWuzTl.bSmoJFVIuTl8zjtOY43I7Ev37VS', 'Yanis', 'Sanchez', 'Marketing et vente', NULL, 'salarie'),
(38, 'mpicard', '$2y$10$NpTzCTIxWIGJQzd/7OGike6uwOyCDpZ1t8lAhmt7FbnTq1HhvzgAO', 'Margaux', 'Picard', 'Marketing et vente', NULL, 'salarie'),
(39, 'broger', '$2y$10$9XV/fwlDK8FOVv6zw1oV/.VjMYSR1f.ugDYHHGgkmZHs/OC7GgbI2', 'Bastien', 'Roger', 'Marketing et vente', NULL, 'salarie'),
(40, 'landre', '$2y$10$v2NJKS56oW4ecFGTgCwvuul9gDW9/CCuH8dPfIBbe3TITkAYvqtKi', 'Lucie', 'Andre', 'Marketing et vente', NULL, 'salarie'),
(41, 'flefevre', '$2y$10$FkJSsDrZmS8IAdcDmO2pC.O/JBZL5JulhSts5P6OL1sN4h5Vgbaqa', 'Florian', 'Lefevre', 'Marketing et vente', NULL, 'salarie'),
(42, 'acolin', '$2y$10$YIV3D69ZY0tMXR9fYrQ44.H9Dj/0eRVbPKYdM4SWNrtwuhYIpDRoS', 'Amandine', 'Colin', 'Marketing et vente', NULL, 'salarie'),
(43, 'qvidal', '$2y$10$DZtfXseD1OiyaW0gewywxOX7bl1nyUR6Bm9U8bhB5vByYmYxYQvxa', 'Quentin', 'Vidal', 'Support client', NULL, 'salarie'),
(44, 'mcaron', '$2y$10$1uWlfT2W/lSJhee7CZq04uJsmgZRKubFmSWPTj6vItTUf.wi0yuHG', 'Mélanie', 'Caron', 'Support client', NULL, 'salarie'),
(45, 'abrun', '$2y$10$qwu23ldeoCvKtSnIK3Jq9u7mSJk9.QJgvVrtfB29jOYWPNca0XAKa', 'Adrien', 'Brun', 'Support client', NULL, 'salarie'),
(46, 'ogiraud', '$2y$10$lWPrPMAd5eypTdJGun54/ec8w7QPTukmMCG4HZBYSr84LuY3tk/w6', 'Océane', 'Giraud', 'Support client', NULL, 'salarie'),
(47, 'sarnaud', '$2y$10$W45gr0uNogEs857eHzxtseK5JNw5jZUpEkTzQeqp70e2.h.pLihla', 'Sandrine', 'Arnaud', 'Ressources humaines et administration', NULL, 'salarie'),
(48, 'vrenaud', '$2y$10$rfZt/7ld6Sk4iDbB14mLseD4YpMbrNGURO/ZcalZUmXqyCpTH0wgK', 'Vincent', 'Renaud', 'Ressources humaines et administration', NULL, 'salarie'),
(49, 'abarbier', '$2y$10$DjxxgyRU8LL6CTk3UxGdtep97Cpuu/0zeH/urakeffsS9em1tRccm', 'Aurélie', 'Barbier', 'Ressources humaines et administration', NULL, 'salarie'),
(50, 'dschmitt', '$2y$10$c/uiwk7qv2zAZfAzHtg5HOBXDgPrDtCVDUgvcc0AQ.Rcmy3DYpCFC', 'Damien', 'Schmitt', 'Ressources humaines et administration', NULL, 'salarie');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `actualites`
--
ALTER TABLE `actualites`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifiant` (`identifiant`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `actualites`
--
ALTER TABLE `actualites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
