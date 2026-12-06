USE eshop;
ALTER TABLE products ADD COLUMN old_price DECIMAL(10,3) NULL;
CREATE TABLE login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  attempt_key CHAR(64) NOT NULL,
  attempted_at INT NOT NULL,
  INDEX (attempt_key, attempted_at)
) ENGINE=InnoDB;
