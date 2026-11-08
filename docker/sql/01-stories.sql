
CREATE TABLE IF NOT EXISTS stories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    author VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('draft', 'pending', 'published', 'rejected')
    NOT NULL DEFAULT 'draft',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    );

-- Ukážkové príbehy z pôvodnej statickej domovskej stránky.
INSERT INTO stories (title, author, content, status, created_at) VALUES
     ('Šepot v lese', 'Noctis', 'Keď sa zotmie, les začne odpovedať na otázky, ktoré nikto nevyslovil.', 'published', '2026-10-18 20:00:00'),
     ('Izba číslo 13', 'Luna', 'Hotelová izba, ktorá na pláne budovy nikdy neexistovala.', 'published', '2026-10-17 20:00:00'),
     ('Posledný hovor', 'Erik', 'Telefón zazvonil o tretej ráno. Na displeji bolo jeho vlastné číslo.', 'published', '2026-10-15 20:00:00'),
     ('Niečo pod posteľou', 'DarkFox', 'Každú noc počúvala, ako niekto dýcha pod jej posteľou.', 'published', '2026-09-28 20:00:00'),
     ('Na druhej strane zrkadla', 'Raven', 'Odraz sa usmial o sekundu neskôr ako ona.', 'published', '2026-09-12 20:00:00'),
     ('Vlak bez konečnej', 'Vlk', 'Nastúpil na posledný spoj. Žiadna stanica už neprichádzala.', 'published', '2026-08-30 20:00:00');
