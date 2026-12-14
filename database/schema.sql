-- AirAsia Rewards Redemption System - database schema (HW3)
-- Database: database/rewards.db (SQLite)
-- Build:  sqlite3 database/rewards.db < database/schema.sql
--         sqlite3 database/rewards.db < database/seed.sql

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS REDEMPTION;
DROP TABLE IF EXISTS USER;
DROP TABLE IF EXISTS GIFTCARD;
DROP TABLE IF EXISTS ACCOUNT;

-- ACCOUNT: rewards members and administrators.
-- Required now so the HW4 login, customer and redemption features can use it.
CREATE TABLE ACCOUNT (
    account_id     INTEGER PRIMARY KEY AUTOINCREMENT,
    username       TEXT    NOT NULL UNIQUE,
    password_hash  TEXT    NOT NULL,
    first_name     TEXT    NOT NULL,
    last_name      TEXT    NOT NULL,
    email          TEXT    NOT NULL UNIQUE,
    role           TEXT    NOT NULL DEFAULT 'customer'
                           CHECK (role IN ('customer', 'admin')),
    points_balance INTEGER NOT NULL DEFAULT 0
                           CHECK (points_balance >= 0),
    created_at     TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- GIFTCARD: gift cards that members can redeem with their points.
-- created_by links each card to the admin ACCOUNT that added it.
CREATE TABLE GIFTCARD (
    card_id         INTEGER PRIMARY KEY AUTOINCREMENT,
    card_name       TEXT    NOT NULL CHECK (length(card_name) BETWEEN 2 AND 100),
    card_type       TEXT    NOT NULL
                            CHECK (card_type IN ('Food & Beverage', 'Shopping', 'Travel',
                                                 'Transportation', 'Electronics', 'Beauty')),
    card_value      REAL    NOT NULL CHECK (card_value > 0),
    points_required INTEGER NOT NULL CHECK (points_required > 0),
    card_image      TEXT    NOT NULL DEFAULT 'gift-card.png',
    created_by      INTEGER REFERENCES ACCOUNT (account_id) ON DELETE SET NULL
);

CREATE TABLE USER (
 user_id INTEGER PRIMARY KEY AUTOINCREMENT,
 account_id INTEGER NOT NULL UNIQUE REFERENCES ACCOUNT(account_id),
 username TEXT NOT NULL UNIQUE,
 password_hash TEXT NOT NULL,
 role TEXT NOT NULL CHECK(role IN ('admin','customer'))
);
CREATE TABLE REDEMPTION (
 redemption_id INTEGER PRIMARY KEY AUTOINCREMENT,
 account_id INTEGER NOT NULL REFERENCES ACCOUNT(account_id),
 card_id INTEGER REFERENCES GIFTCARD(card_id) ON DELETE SET NULL,
 card_name TEXT NOT NULL,
 points_used INTEGER NOT NULL CHECK(points_used > 0),
 redeemed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
