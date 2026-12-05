ALTER TABLE stories
    ADD COLUMN user_id INT NULL AFTER id,
    ADD CONSTRAINT fk_stories_user
        FOREIGN KEY (user_id)
            REFERENCES users (id)
            ON DELETE RESTRICT;