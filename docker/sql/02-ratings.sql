CREATE TABLE IF NOT EXISTS ratings (
                                       id INT AUTO_INCREMENT PRIMARY KEY,
                                       story_id INT NOT NULL,
                                       score TINYINT UNSIGNED NOT NULL,
                                       INDEX idx_ratings_story_id (story_id),
                                       CONSTRAINT fk_ratings_story FOREIGN KEY (story_id)
                                           REFERENCES stories (id) ON DELETE CASCADE,
                                       CONSTRAINT chk_ratings_score CHECK (score BETWEEN 1 AND 10)
) ENGINE=InnoDB;
