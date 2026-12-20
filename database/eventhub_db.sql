CREATE DATABASE IF NOT EXISTS eventhub_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE eventhub_db;

-- ---------------------------------------------------
-- Tabela: users
-- Guarda clientes e administradores (distinção por role)
-- ---------------------------------------------------
CREATE TABLE users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(120)        NOT NULL,
    email           VARCHAR(150)        NOT NULL UNIQUE,
    password_hash   VARCHAR(255)        NOT NULL,
    phone           VARCHAR(30)         NULL,
    role            ENUM('client','admin','super_admin') NOT NULL DEFAULT 'client',
    status          ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at      DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP
                                          ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Tabela: events
-- ---------------------------------------------------
CREATE TABLE events (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(150)        NOT NULL,
    description     TEXT                NULL,
    event_date      DATE                NOT NULL,
    event_time      TIME                NOT NULL,
    location        VARCHAR(180)        NOT NULL,
    ticket_price    DECIMAL(10,2)       NOT NULL DEFAULT 0.00,
    capacity        INT UNSIGNED        NOT NULL DEFAULT 0,
    image           VARCHAR(255)        NULL,
    status          ENUM('active','cancelled','deleted') NOT NULL DEFAULT 'active',
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP
                                          ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_events_created_by FOREIGN KEY (created_by)
        REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_events_date (event_date),
    INDEX idx_events_status (status)
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Tabela: cart
-- Carrinho de compras
-- ---------------------------------------------------
CREATE TABLE cart (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED        NOT NULL,
    event_id        INT UNSIGNED        NOT NULL,
    quantity        INT UNSIGNED        NOT NULL DEFAULT 1,
    added_at        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_event FOREIGN KEY (event_id)
        REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY uq_user_event (user_id, event_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Tabela: purchases
-- Histórico de compras
-- ---------------------------------------------------
CREATE TABLE purchases (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED        NOT NULL,
    total_amount    DECIMAL(10,2)       NOT NULL DEFAULT 0.00,
    status          ENUM('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
    verification_code VARCHAR(40)       NOT NULL UNIQUE,
    purchased_at    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_purchases_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_purchases_user (user_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Tabela: purchase_items
-- Histórico dos artigos comprados
-- ---------------------------------------------------
CREATE TABLE purchase_items (
    id                      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    purchase_id             INT UNSIGNED    NOT NULL,
    event_id                INT UNSIGNED    NULL,
    event_title_snapshot    VARCHAR(150)    NOT NULL,
    event_date_snapshot     DATE            NOT NULL,
    event_time_snapshot     TIME            NOT NULL,
    event_location_snapshot VARCHAR(180)    NOT NULL,
    event_price_snapshot    DECIMAL(10,2)   NOT NULL,
    quantity                INT UNSIGNED    NOT NULL DEFAULT 1,
    subtotal                DECIMAL(10,2)   NOT NULL,
    CONSTRAINT fk_items_purchase FOREIGN KEY (purchase_id)
        REFERENCES purchases(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_event FOREIGN KEY (event_id)
        REFERENCES events(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Tabela: contact_messages
-- Mensagens do formulário de contacto
-- ---------------------------------------------------
CREATE TABLE contact_messages (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED        NULL,
    name            VARCHAR(120)        NOT NULL,
    email           VARCHAR(150)        NOT NULL,
    subject         VARCHAR(180)        NOT NULL,
    message         TEXT                NOT NULL,
    is_read         TINYINT(1)          NOT NULL DEFAULT 0,
    created_at      DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_messages_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_messages_read (is_read)
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Dados de exemplo (eventos) para testes
-- ---------------------------------------------------
INSERT INTO events (
    title,
    description,
    event_date,
    event_time,
    location,
    ticket_price,
    capacity,
    status
) VALUES
(
    'Festival de Verão Lisboa',
    'Um festival de música com artistas nacionais e internacionais.',
    '2026-09-12',
    '18:00:00',
    'Parque das Nações, Lisboa',
    35.00,
    500,
    'active'
),
(
    'Conferência Tech Innovate',
    'Conferência sobre inovação tecnológica e startups.',
    '2026-10-05',
    '09:30:00',
    'Centro de Congressos de Lisboa',
    20.00,
    200,
    'active'
),
(
    'Noite de Stand-Up Comedy',
    'Noite de comédia com humoristas portugueses.',
    '2026-09-20',
    '21:00:00',
    'Teatro Maria Matos, Lisboa',
    12.50,
    150,
    'active'
);