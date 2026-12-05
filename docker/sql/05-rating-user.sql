ALTER TABLE ratings
    ADD COLUMN user_id INT NULL AFTER story_id,
    ADD CONSTRAINT fk_ratings_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE,
    ADD CONSTRAINT uq_rating_story_user
        UNIQUE (story_id, user_id);