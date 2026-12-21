-- CampusFind Claims Management
-- Member 5 implementation

USE campusfind;

CREATE TABLE IF NOT EXISTS claims (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,

    item_id INT UNSIGNED NOT NULL,

    claim_details TEXT NOT NULL,

    status ENUM('Pending', 'Approved', 'Rejected')
        NOT NULL DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_claims_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_claims_item
        FOREIGN KEY (item_id)
        REFERENCES found_items(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;