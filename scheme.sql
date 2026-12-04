CREATE DATABASE yeticave
       DEFAULT CHARACTER SET utf8mb4
       DEFAULT COLLATE utf8mb4_general_ci;

USE yeticave;

CREATE TABLE categories (
                          id BIGINT AUTO_INCREMENT PRIMARY KEY,
                          name VARCHAR(128) UNIQUE,
                          code VARCHAR(128) UNIQUE
);

CREATE TABLE users (
                     id BIGINT AUTO_INCREMENT PRIMARY KEY,
                     email VARCHAR(128) UNIQUE,
                     registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                     username VARCHAR(128) UNIQUE,
                     password VARCHAR(128),
                     contact VARCHAR(128)
);

CREATE TABLE lots (
                    id BIGINT AUTO_INCREMENT PRIMARY KEY,
                    creation_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    name VARCHAR(128),
                    description VARCHAR(128),
                    image_path VARCHAR(128),
                    starting_bid INT,
                    expire_time TIMESTAMP,
                    bid_increase INT,

                    creator_id BIGINT,
                    FOREIGN KEY (creator_id) REFERENCES users(id),
                    winner_id BIGINT,
                    FOREIGN KEY (winner_id) REFERENCES users(id),
                    category_id BIGINT,
                    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE bids (
                    id BIGINT AUTO_INCREMENT PRIMARY KEY,
                    placing_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    price INT,

                    bidder_id BIGINT,
                    FOREIGN KEY (bidder_id) REFERENCES users(id),
                    lot_id BIGINT,
                    FOREIGN KEY (lot_id) REFERENCES lots(id)
);
