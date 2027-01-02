CREATE TABLE incomes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    income_date DATE NOT NULL,
    source VARCHAR(255) NOT NULL,
    category VARCHAR(255) NULL,
    amount DECIMAL(12,2) NOT NULL,
    payment_method VARCHAR(255) NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX incomes_user_id_income_date_index (user_id, income_date),
    CONSTRAINT incomes_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS migrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INT NOT NULL
);
INSERT INTO migrations (migration, batch)
SELECT '2027_01_01_000001_create_incomes_table', COALESCE(MAX(batch), 0) + 1 FROM migrations;
