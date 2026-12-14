-- AirAsia Rewards Redemption System - seed data (HW3)
-- 5 ACCOUNT records and 20 GIFTCARD records.
-- Passwords are stored as PHP password_hash() values, never as plain text.
-- (Test passwords: members "Member#2024", admin "Admin#2024".)

PRAGMA foreign_keys = ON;

INSERT INTO ACCOUNT (username, password_hash, first_name, last_name, email, role, points_balance) VALUES
('admin',     '$2y$10$kp9/e54ckFs7upkPk6d8GOaH5jgh2FXOWnJbbAUp6CcOpa/erQ6oS', 'Samuel', 'Nsimba',   'admin@airasia-rewards.test',   'admin',        0),
('aisha.r',   '$2y$10$ETWUJ9CkysU8RuEi4EVKGuOMssQw98BIh8kdwhzPL9mA9XveThLw2', 'Aisha',  'Rahman',   'aisha.r@example.com',          'customer', 12500),
('daniel.l',  '$2y$10$t7m9Ai.L8h2X1cquqQunye9J5/F3qEesJa9ftr7tDw6J5qEnQicg.', 'Daniel', 'Lim',      'daniel.l@example.com',         'customer',  4300),
('mei.t',     '$2y$10$nlRXt03sg9xlqAdZ6IZqour3Shz60rQ8yF2vSIBe8/y.qmhSatdga', 'Mei',    'Tan',      'mei.t@example.com',            'customer',  8800),
('grace.m',   '$2y$10$zxDZxi26FgOCY1doqA.GBeexVjVS68UdWUaCJ3TUSUHNzWOZ7OmQ6', 'Grace',  'Mukendi',  'grace.m@example.com',          'customer',  2100);

INSERT INTO GIFTCARD (card_name, card_type, card_value, points_required, card_image, created_by) VALUES
('Starbucks eGift',            'Food & Beverage', 25.00,  2500, 'gift-card.png', 1),
('Amazon.com Gift Card',       'Shopping',        50.00,  5000, 'gift-card.png', 1),
('AirAsia Flight Voucher',     'Travel',          90.00,  9000, 'gift-card.png', 1),
('Grab Food Voucher',          'Food & Beverage', 18.00,  1800, 'gift-card.png', 1),
('Target Gift Card',           'Shopping',        25.00,  2500, 'gift-card.png', 1),
('Apple Gift Card',            'Electronics',     50.00,  5000, 'gift-card.png', 1),
('Uber Gift Card',             'Transportation',  24.00,  2400, 'gift-card.png', 1),
('Sephora Gift Card',          'Beauty',          45.00,  4500, 'gift-card.png', 1),
('Dunkin'' eGift',             'Food & Beverage', 10.00,  1000, 'gift-card.png', 1),
('Best Buy Gift Card',         'Electronics',    100.00, 10000, 'gift-card.png', 1),
('Walmart Gift Card',          'Shopping',        30.00,  3000, 'gift-card.png', 1),
('Lyft Ride Credit',           'Transportation',  20.00,  2000, 'gift-card.png', 1),
('Marriott Bonvoy Gift Card',  'Travel',         150.00, 15000, 'gift-card.png', 1),
('Ulta Beauty Gift Card',      'Beauty',          25.00,  2500, 'gift-card.png', 1),
('Chipotle eGift',             'Food & Beverage', 15.00,  1500, 'gift-card.png', 1),
('Nike Gift Card',             'Shopping',        75.00,  7500, 'gift-card.png', 1),
('Airbnb Gift Card',           'Travel',         100.00, 10000, 'gift-card.png', 1),
('Samsung Gift Card',          'Electronics',     60.00,  6000, 'gift-card.png', 1),
('Grab Ride Voucher',          'Transportation',  12.00,  1200, 'gift-card.png', 1),
('The Body Shop Gift Card',    'Beauty',          20.00,  2000, 'gift-card.png', 1);

INSERT INTO USER(account_id,username,password_hash,role) SELECT account_id,username,password_hash,role FROM ACCOUNT;
INSERT INTO ACCOUNT(username,password_hash,first_name,last_name,email,role,points_balance) VALUES('bsmith','$2y$12$HuvzZz1rAVvTZhE11Gqba.KrzC0tg7ciMNP7V4oTIFdEhMjbLNFG6','B','Smith','bsmith@example.com','admin',0);
INSERT INTO USER(account_id,username,password_hash,role) SELECT account_id,username,password_hash,role FROM ACCOUNT WHERE username='bsmith';
INSERT INTO ACCOUNT(username,password_hash,first_name,last_name,email,role,points_balance) VALUES('pjones','$2y$12$Ki0HakfpabT9Si6pp8c8KeZ2x7XXIhY5Udb0453zMnUvySFnqqVm.','P','Jones','pjones@example.com','customer',5000);
INSERT INTO USER(account_id,username,password_hash,role) SELECT account_id,username,password_hash,role FROM ACCOUNT WHERE username='pjones';
