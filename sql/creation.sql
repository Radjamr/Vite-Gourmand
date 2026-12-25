CREATE TABLE role(
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL
);

CREATE TABLE theme(
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL
);

CREATE TABLE regime(
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL
);

CREATE TABLE allergene(
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL
);

CREATE TABLE horaire(
    id INT AUTO_INCREMENT PRIMARY KEY,
    jour VARCHAR(20) NOT NULL,
    heure_ouverture TIME NOT NULL,
    heure_fermeture TIME NOT NULL
);

CREATE TABLE plat(
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL,
    titre_plat VARCHAR(32) NOT NULL,
    photo VARCHAR(255) NOT NULL
);

CREATE TABLE menu(
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(64) NOT NULL,
    nombre_personne_minimum SMALLINT NOT NULL,
    prix_par_personne DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    quantite_restante INT NOT NULL,
    regime_id INT NOT NULL,
    theme_id INT NOT NULL,
    FOREIGN KEY (regime_id) REFERENCES regime(id),
    FOREIGN KEY (theme_id) REFERENCES theme(id)
);

CREATE TABLE menu_plat(
    menu_id INT NOT NULL,
    plat_id INT NOT NULL,
    PRIMARY KEY (menu_id, plat_id),
    FOREIGN KEY (menu_id) REFERENCES menu(id),
    FOREIGN KEY (plat_id) REFERENCES plat(id)
);

CREATE TABLE plat_allergene(
    plat_id INT NOT NULL,
    allergene_id INT NOT NULL,
    PRIMARY KEY (plat_id, allergene_id),
    FOREIGN KEY (plat_id) REFERENCES plat(id),
    FOREIGN KEY (allergene_id) REFERENCES allergene(id)
);

CREATE TABLE utilisateur(
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(64) NOT NULL,
    prenom VARCHAR(64) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    adresse_postale VARCHAR(255) NOT NULL,
    ville VARCHAR(255) NOT NULL,
    pays VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    api_token VARCHAR(255) NOT NULL UNIQUE,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    reset_token VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (role_id) REFERENCES role(id)
);

CREATE TABLE commande(
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_commande VARCHAR(20) NOT NULL,
    date_commande DATETIME NOT NULL,
    dateprestation DATE NOT NULL,
    heure_livraison TIME NOT NULL,
    prix_menu DECIMAL(10, 2) NOT NULL,
    nombre_personne SMALLINT NOT NULL,
    prix_livraison DECIMAL(10, 2) NOT NULL,
    pret_materiel BOOLEAN NOT NULL,
    restitution_materiel BOOLEAN NOT NULL,
    adresse_prestation VARCHAR(255) NOT NULL,
    ville_prestation VARCHAR(64) NOT NULL,
    distance_km FLOAT NOT NULL,
    utilisateur_id INT NOT NULL,
    menu_id INT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id),
    FOREIGN KEY (menu_id) REFERENCES menu(id)
);
CREATE TABLE avis(
    id INT AUTO_INCREMENT PRIMARY KEY,
    note SMALLINT NOT NULL,
    description TEXT NOT NULL,
    statut VARCHAR(20) NOT NULL,
    utilisateur_id INT NOT NULL,
    commande_id INT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id),
    FOREIGN KEY (commande_id) REFERENCES commande(id)
);

CREATE TABLE suivi(
    id INT AUTO_INCREMENT PRIMARY KEY,
    statut VARCHAR(50) NOT NULL,
    date_heure DATETIME NOT NULL,
    commande_id INT NOT NULL,
    motif TEXT,
    mode_contact VARCHAR(20),
    FOREIGN KEY (commande_id) REFERENCES commande(id)
);
