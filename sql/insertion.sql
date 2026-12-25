INSERT INTO role (libelle) VALUES ('ROLE_ADMIN'),
('ROLE_EMPLOYE'),
('ROLE_USER');

INSERT INTO theme (libelle) VALUES ('Noël'),
('Nordique'),
('Cocktail Elegance'),
('Aperitif Gourmand');

INSERT INTO regime (libelle) VALUES ('Vegan'),
('Sans gluten'),
('Halal');


INSERT INTO allergene (libelle) VALUES ('Aucun'),
('Céréales contenant du gluten'),
('Lait'),
('Oeufs'),
('Arachides'),
('Poissons'),
('Graines de sésame'),
('Moutarde'),
('Crustacés'),
('Anhydride sulfureux et sulfites');

INSERT INTO horaire (jour, heure_ouverture, heure_fermeture) VALUES ('Lundi', '09:00:00', '19:00:00'),
('Mardi', '09:00:00', '19:00:00'),
('Mercredi', '09:00:00', '19:00:00'),
('Jeudi', '09:00:00', '19:00:00'),
('Vendredi', '09:00:00', '19:00:00'),
('Samedi', '09:00:00', '19:00:00'),
('Dimanche', '09:00:00', '19:00:00');

INSERT INTO plat (libelle, titre_plat, photo) VALUES ('Salade de magret', 'Salade de magret', 'salade_magret.jpg'),
('Foie gras', 'Foie gras de canard', 'foie_gras.jpg'),
('Tiramisu', 'Tiramisu', 'tiramisu.jpg'),
('Saumon Fumé', 'Saumon Fumé', 'saumon_fume.jpg'),
('Blini à l\'aneth', 'Blini à l\'aneth', 'blini_aneth.jpg'),
('Toasts garnis', 'Toasts garnis', 'toasts_garnis.jpg'),
('Planche de charcuterie','Planche de charcuterie','planche_charcuterie.jpg'),
('Verrines colorées','Verrines colorées','verrines_colorees.jpg'),
('Bouchées raffinées','Bouchées raffinées','bouchees_raffinees.jpg');

INSERT INTO menu (titre, nombre_personne_minimum, prix_par_personne, description, quantite_restante, regime_id, theme_id) VALUES ('Menu de Noël', 10, 45.00, 'Un menu festif pour célébrer Noël avec vos proches.', 10, 1, 1),
('Menu Nordique', 4, 32.00, 'Découvrez les saveurs nordiques avec ce menu spécial.', 30, 2, 2),
('Cocktail Elegance', 6, 38.00, 'Un cocktail raffiné pour vos événements élégants.', 15, 2, 3),
('Aperitif Gourmand', 4, 25.00, 'Un apéritif gourmand pour vos moments conviviaux.', 15, 3, 4);

INSERT INTO menu_plat (menu_id, plat_id) VALUES (1, 1),
(1, 2),
(1, 3),
(2, 4),
(2, 5),
(3, 8),
(3, 9),
(4, 6),
(4, 7);

INSERT INTO plat_allergene (plat_id, allergene_id) VALUES (1, 7),
(2, 10),
(3, 2),
(3, 3),
(4, 6),
(5, 3),
(5, 4),
(6, 2),
(7, 1),
(8, 3),
(9, 4),
(9, 7);

INSERT INTO utilisateur (email, password, nom, prenom, telephone, adresse_postale, ville, pays, role_id, api_token) VALUES ('admin@viteetgourmand.com', '$2y$13$Rs5fFiEvTcwzDGz11icpZ.Uq.zflbSjfGFCgPVH3CYeTLD7kMt5.G', 'Dupont', 'José', '0565667328','5 rue de la rue, 33000' , 'Bordeaux', 'France', 1, '6dcc6671728929e0fec2b7fd5906d017e59f14c4'),
('employe@viteetgourmand.com', '$2y$13$punvVBiYg8JD7NaL74eBp.ew15huSotIgbpYKnvOKK0tpY3mIgAV6', 'Richard', 'Bruno', '0565667328', '5 rue de la rue, 33000', 'Bordeaux', 'France', 2, '5fde7f5ca8c6b4d16884c25c4de3de1737559c1b'),
('justine@example.com', '$2y$13$x0MNQ4/QCvdk0Dgb.2C1b.WzPP2kZtdJGvQ8QvEJMdkmHJFrtGLiO', 'Claire', 'Justine', '0683930293','45 rue des Framboises, 33000', 'Bordeaux', 'France', 3,'913e0590001370f1ff838508c4859c02a3faff4d'),
('christophe@example.com', '$2y$13$EKlpgNiAPO0HcsSLDemuF.SmNn/Fb43crPj5pAqTuFfjPPT/PkTCW', 'Martin', 'Christophe', '0712345678', '124 chemin de la Paix, 33000', 'Bordeaux', 'France', 3,'1b7eebdf7ab8409b1dbd282d32783a1e03ca21f4');

INSERT INTO commande (numero_commande, date_commande, dateprestation, heure_livraison, prix_menu, prix_livraison,nombre_personne, pret_materiel, restitution_materiel, adresse_prestation, ville_prestation, distance_km, utilisateur_id, menu_id) VALUES ('CMD001', '2026-12-04 10:30:00', '2026-12-24', '18:00:00', 450.00, 0.00, 10, TRUE, FALSE, '12 rue des Roses', 'Bordeaux', 0, 3, 1);

INSERT INTO avis (note, description, statut, utilisateur_id, commande_id) VALUES (5, 'Excellent service et repas délicieux !', 'validé', 3, 1);

INSERT INTO suivi (statut, date_heure, motif, mode_contact, commande_id) VALUES ('accepté', '2026-12-04 10:30:00', NULL, NULL, 1);
