CREATE TABLE IF NOT EXISTS  seances (
    id_seance VARCHAR(50) PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT,
    visuel VARCHAR(255),
    date_ DATE NOT NULL,
    heure TIME NOT NULL,
    duree INT NOT NULL,
    capacite INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    niveau INT NOT NULL,
    age_minimum INT NOT NULL,
    equipement_fourni VARCHAR(255)
);



INSERT INTO seances (id_seance,titre, description, visuel, date_, heure, 
duree, capacite, prix,niveau,age_minimum,equipement_fourni)
VALUES
(
    'SEA001',
    'Decouverte de la Lune',
    'Une soiree pour observer les crateres lunaires avec un telescope.',
    'assets/images/lune.jpg',
    '2027-01-10',
    '20:00:00',
    120,
    20,
    50.00,
    1,
    6,
    'Telescope et carte du ciel'
),
(
    'SEA002',
    'Initiation a astrophotographie',
    'Apprenez les bases de la photographie astronomique.',
    'assets/images/astrophotographie.jpg',
    '2027-01-17',
    '21:00:00',
    120,
    10,
    120.00,
    2,
    12,
    'Appareil photo et telescope'
),
(
    'SEA003',
    'Soiree des constellations',
    'Decouvrez les principales constellations du ciel nocturne.',
    'assets/images/constellations.jpg',
    '2027-01-24',
    '19:00:00',
    120,
    25,
    30.00,
    1,
    5,
    'Carte des constellations'
);

