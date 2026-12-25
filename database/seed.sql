
SET NAMES utf8mb4;


-- TYPES D'ACTIVITE

INSERT INTO types_activite (nom) VALUES
('Observation astronomique'),
('Astrophotographie'),
('Constellations'),
('Navigation celeste'),
('Systeme solaire'),
('Observation des galaxies');


-- TAGS

INSERT INTO tags (nom) VALUES
('Famille'),
('Debutant'),
('Intermediaire'),
('Avance'),
('Soiree'),
('Photographie'),
('Planetes'),
('Lune'),
('Enfants'),
('Galaxies');


-- SEANCES

INSERT INTO seances (
    titre,
    description,
    date_seance,
    heure,
    duree,
    capacite,
    prix,
    niveau,
    age_minimum,
    equipement,
    visuel,
    type_id
)
VALUES

(
    'Decouverte de la Lune',
    'Une soiree pour observer les crateres lunaires avec un telescope.',
    '2027-01-10',
    '20:00:00',
    120,
    20,
    50.00,
    'debutant',
    6,
    'Telescope et carte du ciel',
    'lune',
    1
),

(
    'Initiation a astrophotographie',
    'Apprenez les bases de la photographie astronomique.',
    '2027-01-17',
    '21:00:00',
    120,
    10,
    120.00,
    'intermediaire',
    12,
    'Appareil photo et telescope',
    'photo',
    2
),

(
    'Soiree des constellations',
    'Decouvrez les principales constellations du ciel nocturne.',
    '2027-01-24',
    '19:00:00',
    120,
    25,
    30.00,
    'debutant',
    5,
    'Carte des constellations',
    'constellations',
    3
),

(
    'Observation de Saturne',
    'Observez les anneaux de Saturne a travers un telescope.',
    '2027-02-01',
    '20:30:00',
    90,
    15,
    70.00,
    'debutant',
    8,
    'Telescope astronomique',
    'saturne',
    1
),

(
    'Voyage vers Jupiter',
    'Decouvrez Jupiter et ses principales lunes.',
    '2027-02-08',
    '21:00:00',
    90,
    20,
    60.00,
    'debutant',
    8,
    'Telescope et carte du ciel',
    'jupiter',
    1
),

(
    'Initiation a la navigation celeste',
    'Apprenez a vous reperer dans le ciel grace aux etoiles.',
    '2027-02-15',
    '19:30:00',
    120,
    12,
    80.00,
    'intermediaire',
    14,
    'Carte du ciel et boussole',
    'navigation',
    4
),

(
    'Decouverte des galaxies',
    'Explorez les galaxies visibles depuis notre observatoire.',
    '2027-02-22',
    '20:00:00',
    120,
    18,
    90.00,
    'intermediaire',
    12,
    'Telescope et guide astronomique',
    'galaxies',
    6
),

(
    'Atelier decouverte du systeme solaire',
    'Une activite ludique pour decouvrir les planetes du systeme solaire.',
    '2027-03-01',
    '16:00:00',
    90,
    25,
    40.00,
    'debutant',
    6,
    'Maquette du systeme solaire',
    'systeme-solaire',
    5
),

(
    'Observation des etoiles filantes',
    'Une soiree pour observer et comprendre les etoiles filantes.',
    '2027-03-08',
    '22:00:00',
    120,
    30,
    50.00,
    'debutant',
    10,
    'Couverture et carte du ciel',
    'etoiles',
    1
),

(
    'Atelier astrophotographie avancee',
    'Perfectionnez vos techniques de photographie du ciel nocturne.',
    '2027-03-15',
    '21:00:00',
    150,
    10,
    150.00,
    'avance',
    16,
    'Appareil photo, telescope et trepied',
    'astro-avancee',
    2
);


-- ASSOCIATION SEANCES ET TAGS

INSERT INTO seance_tag (seance_id, tag_id) VALUES
(1, 2),
(1, 7),
(1, 8),
(2, 3),
(2, 6),
(3, 2),
(3, 5),
(3, 9),
(4, 2),
(4, 7),
(5, 2),
(5, 7),
(6, 3),
(6, 5),
(7, 3),
(7, 10),
(8, 2),
(8, 9),
(9, 2),
(9, 5),
(10, 4),
(10, 6);


-- UTILISATEURS DE TEST

INSERT INTO utilisateurs (
    nom,
    email,
    mot_de_passe,
    role,
    actif
)
VALUES
-- 3 UTILISATEURS NORMAUX
(
    'Ahmed Benali',
    'ahmed@gmail.com',
    'A_REMPLACER_PAR_UN_HASH',
    'visiteur',
    1
),
(
    'Sara Amrani',
    'sara@gmail.com',
    'A_REMPLACER_PAR_UN_HASH',
    'visiteur',
    1
),
(
    'Youssef Alaoui',
    'youssef@gmail.com',
    'A_REMPLACER_PAR_UN_HASH',
    'visiteur',
    1
),

-- 2 ADMINISTRATEURS
(
    'Admin Principal',
    'admin@astronight.ma',
    'A_REMPLACER_PAR_UN_HASH',
    'admin',
    1
),
(
    'Admin Secondaire',
    'admin2@astronight.ma',
    'A_REMPLACER_PAR_UN_HASH',
    'admin',
    1
);