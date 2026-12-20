USE eventhub_db;

ALTER TABLE users
    MODIFY role ENUM('client','admin','super_admin') NOT NULL DEFAULT 'client';

UPDATE users
    SET role = 'super_admin'
    WHERE email = 'admin@eventhub.com' AND role = 'admin';


ALTER TABLE purchases
    ADD COLUMN verification_code VARCHAR(40) NOT NULL DEFAULT '' AFTER status;


UPDATE purchases
    SET verification_code = CONCAT('EH-', LPAD(id, 8, '0'), '-', SUBSTRING(MD5(RAND()), 1, 8))
    WHERE verification_code = '';

ALTER TABLE purchases
    ADD UNIQUE KEY uq_purchases_verification_code (verification_code);


ALTER TABLE purchase_items
    ADD COLUMN event_date_snapshot DATE NULL AFTER event_title_snapshot,
    ADD COLUMN event_time_snapshot TIME NULL AFTER event_date_snapshot,
    ADD COLUMN event_location_snapshot VARCHAR(180) NULL AFTER event_time_snapshot;


UPDATE purchase_items pi
    INNER JOIN events e ON e.id = pi.event_id
    SET pi.event_date_snapshot = e.event_date,
        pi.event_time_snapshot = e.event_time,
        pi.event_location_snapshot = e.location
    WHERE pi.event_date_snapshot IS NULL;

ALTER TABLE purchase_items
    MODIFY event_date_snapshot DATE NOT NULL,
    MODIFY event_time_snapshot TIME NOT NULL,
    MODIFY event_location_snapshot VARCHAR(180) NOT NULL;

ALTER TABLE events
    ADD COLUMN image VARCHAR(255) NULL AFTER capacity;

CREATE TABLE IF NOT EXISTS contact_messages (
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
