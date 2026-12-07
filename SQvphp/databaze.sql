-- Spusť jednou v phpMyAdmin na kartě SQL (nebo soubor importuj).
CREATE DATABASE IF NOT EXISTS skola CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci;
USE skola;

-- Tabulka obsahuje čtyři sloupce. PRIMARY KEY je jednoznačné ID řádku.
-- NOT NULL znamená, že hodnota nesmí chybět.
CREATE TABLE produkty (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nazev VARCHAR(100) NOT NULL,
    kategorie VARCHAR(50) NOT NULL,
    cena DECIMAL(10, 2) NOT NULL
);

-- Ukázková data podle exportu v sql/databaze_export.txt.
INSERT INTO produkty (id, nazev, kategorie, cena) VALUES
    (1, 'Bezdrátová myš', 'Elektronika', 599.00),
    (2, 'Mechanická klávesnice', 'Elektronika', 1490.00),
    (3, 'Kancelářská židle', 'Nábytek', 3200.00),
    (4, 'Stolní lampa', 'Nábytek', 850.00),
    (5, 'Zápisník A5', 'Kancelář', 129.00),
    (6, 'Sada per (12 ks)', 'Kancelář', 249.00);
