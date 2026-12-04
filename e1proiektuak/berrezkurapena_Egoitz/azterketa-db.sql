-- WES - 1. ebaluazioa - Berreskurapena
-- Sortu datu-basea ondorengo izenarekin: e1berreskurapena.
-- CREATE DATABASE e1berreskurapena CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
-- Mugitu sortu berri dugun datu-basera.
-- USE e1berreskurapena;

SET NAMES utf8mb4;

DROP TABLE IF EXISTS bideojokoak;

-- Sortu bideojokoak taula.
--   urtea:      argitaratze-urtea
--   prezioa:    argitaratzeko prezioa, eurotan
--   puntuazioa: kritikaren batez besteko puntuazioa (0-100)
CREATE TABLE bideojokoak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    izenburua VARCHAR(100) NOT NULL,
    generoa VARCHAR(20) NOT NULL,
    urtea INT NOT NULL,
    prezioa DECIMAL(5,2) NOT NULL,
    puntuazioa INT NOT NULL
);

-- Hasierako datuak.
INSERT INTO bideojokoak (izenburua, generoa, urtea, prezioa, puntuazioa) VALUES
('Red Dead Redemption 2',          'Ekintza',    2018, 59.99, 97),
('God of War',                     'Ekintza',    2018, 59.99, 94),
('Sekiro: Shadows Die Twice',      'Ekintza',    2019, 59.99, 90),
('Hades',                          'Ekintza',    2020, 24.99, 93),
('Hollow Knight',                  'Ekintza',    2017, 14.99, 87),
('Redfall',                        'Ekintza',    2023, 69.99, 56),
('The Witcher 3: Wild Hunt',       'RPG',        2015, 59.99, 93),
('Elden Ring',                     'RPG',        2022, 59.99, 96),
('Baldur''s Gate 3',               'RPG',        2023, 59.99, 96),
('Cyberpunk 2077',                 'RPG',        2020, 59.99, 86),
('Starfield',                      'RPG',        2023, 69.99, 83),
('Mario Kart 8 Deluxe',            'Kirolak',    2017, 59.99, 92),
('Forza Horizon 5',                'Kirolak',    2021, 59.99, 92),
('EA Sports FC 24',                'Kirolak',    2023, 69.99, 77),
('Rocket League',                  'Kirolak',    2015, 19.99, 86),
('NBA 2K24',                       'Kirolak',    2023, 69.99, 68),
('Civilization VI',                'Estrategia', 2016, 59.99, 88),
('StarCraft II: Wings of Liberty', 'Estrategia', 2010, 59.99, 93),
('XCOM 2',                         'Estrategia', 2016, 59.99, 88),
('Age of Empires IV',              'Estrategia', 2021, 59.99, 81);
