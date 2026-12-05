CREATE TABLE IF NOT EXISTS users (
                                     id INT AUTO_INCREMENT PRIMARY KEY,
                                     username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'moderator', 'admin')
    NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

INSERT INTO users (username, email, password, role)
VALUES
    (
        'admin',
        'admin@example.com',
        '$2y$12$J6dE0EQPY1eczj21GwnnuOUELR8tGnwja2qx1/YcPD9QbumXCuBNK',
        'admin'
    ),
    (
        'moderator',
        'moderator@example.com',
        '$2y$12$pRtmgS9jBLYhoCjQ.L2zLuSNxIAflA.TgcJ44Ewgnype4FvINHM/.',
        'moderator'
    ),
    (
        'autor1',
        'autor1@example.com',
        '$2y$12$unP5dcgzGojBNvsN0tp3ve3gfA39XH0Or.yVHpTOT.s2U4rZOcwKW',
        'user'
    ),
    (
        'autor2',
        'autor2@example.com',
        '$2y$12$ALBo6rHfBhP.KWfP0dAgyuNfDN/esm0NaqIRKhW7AzVHunii.VWJC',
        'user'
    );