USE yeticave;

INSERT INTO categories (name, code) VALUES
        (
         'Доски и лыжи',
         'boards'
        ),

        (
         'Крепления',
         'attachment'
        ),

        (
         'Ботинки',
         'boots'
        ),

        (
         'Одежда',
         'clothing'
        ),

        (
         'Инструменты',
         'tools'
        )
                                           ,
        (
         'Разное',
         'other'
        );

INSERT INTO users (email, username, password) VALUES
        (
         'catnomore@gmail.com',
         'Sleepy cat',
         'save!the!cat'
        ),

        (
         'basicemail@qmail.com',
         'Basic man',
         '123'
        ),

        ('imtiredofthinking@gmail.com',
         'Third guy',
         'good4password'
        );

INSERT INTO lots (name, description, image_path, starting_bid, bid_increase, creation_time, expire_time, creator_id, category_id) VALUES
        (
         '2014 Rossignol District Snowboard',
         ' ',
         'img/lot-1.jpg',
         '10999',
         '100',
         '2026-12-08 10:44:24',
         '2026-12-10 10:44:24',
         '3',
         '1'),

        (
         'DC Ply Mens 2016/2017 Snowboard',
         ' ',
         'img/lot-2.jpg',
         '159999',
         '100',
         '2026-12-08 15:24:51',
         '2026-12-10 15:24:51',
         '3',
         '1'
        ),

        (
         'Крепления Union Contact Pro 2015 года размер L/XL',
         ' ',
         'img/lot-1.jpg',
         '8000',
         '100',
         '2026-12-07 00:51:15',
         '2026-12-09 00:51:15',
         '2',
         '2'
        ),

        (
         'Ботинки для сноуборда DC Mutiny Charcoal',
         ' ',
         'img/lot-3.jpg',
         '10999',
         '100',
         '2026-12-08 05:15:13',
         '2026-12-11 05:15:13',
         '1',
         '3'
        ),

        (
         'Куртка для сноуборда DC Mutiny Charcoal',
         ' ',
         'img/lot-4.jpg',
         '7500',
         '100',
         '2026-12-08 10:44:24',
         '2026-12-09 10:44:24',
         '3',
         '4'
        ),

        (
         'Маска Oakley Canopy',
         ' ',
         'img/lot-5.jpg',
         '10999',
         '5400',
         '2026-12-06 23:45:21',
         '2026-12-09 23:45:21',
         '2',
         '5'
        );

INSERT INTO bids (placing_time, price, bidder_id, lot_id) VALUES
       (
        '2026-12-08 12:44:44',
        '10999',
        '2',
        '1'
       ),

       (
        '2026-12-08 16:24:24',
        '11999',
        '1',
        '1'
       ),

       (
        '2026-12-08 00:12:01',
        '6000',
        '1',
        '6'
       );

SELECT name FROM categories;

SELECT l.name, l.starting_bid, l.image_path, c.name, MAX(b.price) AS current_price
            FROM lots l
            JOIN categories c ON l.category_id = c.id
            LEFT JOIN bids b ON b.lot_id = l.id
            WHERE l.expire_time < CURRENT_TIMESTAMP ORDER BY l.expire_time ASC LIMIT 6
            GROUP BY l.name, l.starting_bid, l.image_path, c.name;

SELECT l.name, c.name
            FROM lots l
            JOIN categories c ON category_id = c.id
            WHERE l.id = 2;

UPDATE lots SET name = 'Обновленная куртка для сноуборда DC Mutiny Charcoal'
            WHERE id = 5;

SELECT price
            FROM bids
            WHERE lot_id = 1
            ORDER BY placing_time ASC;
