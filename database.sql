-- ═══════════════════════════════════════
--  WATCH-SHOP — COMPLETE DATABASE
-- ═══════════════════════════════════════

USE watch_shop;

-- ══════════════════
--  TABLES
-- ══════════════════

CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(100)  NOT NULL UNIQUE,
  email      VARCHAR(255)  NOT NULL DEFAULT '',
  password   VARCHAR(255)  NOT NULL,
  role       VARCHAR(20)   NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(255)  NOT NULL,
  brand       VARCHAR(150),
  price       DECIMAL(10,2) NOT NULL DEFAULT 0,
  description TEXT,
  image       VARCHAR(255)  DEFAULT 'placeholder.png',
  category    VARCHAR(100),
  stock       INT           NOT NULL DEFAULT 0,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(255),
  email         VARCHAR(255),
  address       TEXT,
  total_price   DECIMAL(12,2) DEFAULT 0,
  status        VARCHAR(50)   DEFAULT 'pending',
  order_date    DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  order_id   INT NOT NULL,
  product_id INT NOT NULL,
  quantity   INT NOT NULL DEFAULT 1,
  price      DECIMAL(10,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ══════════════════
--  SAMPLE DATA
-- ══════════════════

INSERT IGNORE INTO categories (name) 
VALUES ('luxury'), ('sport'), ('classic'), ('dress'), ('dive');

INSERT IGNORE INTO products (name, brand, price, description, image, category, stock) VALUES
('Aurum Chrono',     'Aurum',  2490.00, 'Sapphire crystal, Swiss movement, 40mm polished case.',        'watch1.jpg',                              'luxury',  10),
('VeloSport Pilot',  'Velo',    495.00, 'Lightweight sport watch with chronograph and rubber strap.',   '1773656170_watch1.jpg',                   'sport',   25),
('Heritage Classic', 'Maison', 1299.00, 'Timeless dress watch with leather strap and guilloche dial.',  'armin-strom-dt-resonance-black-1024x683.jpg', 'classic', 15);

-- ══════════════════
--  ADMIN USER
--  Password: Admin@1234
-- ══════════════════

INSERT IGNORE INTO users (username, email, password, role) VALUES (
  'admin',
  'admin@luxhorloge.mn',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'admin'
);