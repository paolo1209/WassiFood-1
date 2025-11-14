-- Esquema inicial de base de datos para WassiFood
CREATE DATABASE IF NOT EXISTS wassifood CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wassifood;

-- Usuarios finales
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  status ENUM('active','blocked') DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Direcciones de entrega
CREATE TABLE addresses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  label VARCHAR(50) DEFAULT 'Casa',
  address_line VARCHAR(255) NOT NULL,
  reference VARCHAR(255),
  district VARCHAR(80),
  city VARCHAR(80),
  latitude DECIMAL(10,8),
  longitude DECIMAL(11,8),
  is_default TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_addresses_user FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Restaurantes
CREATE TABLE restaurants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT,
  address VARCHAR(255),
  phone VARCHAR(20),
  delivery_fee DECIMAL(8,2) DEFAULT 0,
  eta_minutes INT DEFAULT 30,
  rating DECIMAL(2,1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  image_url VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Categorías de comida
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  icon VARCHAR(80),
  color VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Platos / comidas
CREATE TABLE dishes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  restaurant_id INT NOT NULL,
  category_id INT,
  name VARCHAR(120) NOT NULL,
  short_description VARCHAR(255),
  price DECIMAL(8,2) NOT NULL,
  image_url VARCHAR(255),
  is_available TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_dishes_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
  CONSTRAINT fk_dishes_category FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Repartidores
CREATE TABLE couriers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  vehicle_type VARCHAR(50),
  status ENUM('available','busy','inactive') DEFAULT 'available',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Pedidos
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  restaurant_id INT NOT NULL,
  address_id INT NOT NULL,
  courier_id INT,
  status ENUM('pending','preparing','on_the_way','delivered','cancelled') DEFAULT 'pending',
  payment_method ENUM('cash','card','other') DEFAULT 'cash',
  payment_status ENUM('pending','paid','refunded') DEFAULT 'pending',
  subtotal DECIMAL(10,2) NOT NULL,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(10,2) NOT NULL,
  notes TEXT,
  placed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  delivered_at DATETIME,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_orders_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
  CONSTRAINT fk_orders_address FOREIGN KEY (address_id) REFERENCES addresses(id),
  CONSTRAINT fk_orders_courier FOREIGN KEY (courier_id) REFERENCES couriers(id)
);

-- Detalle de pedido
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  dish_id INT NOT NULL,
  dish_name VARCHAR(120) NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(8,2) NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id),
  CONSTRAINT fk_order_items_dish FOREIGN KEY (dish_id) REFERENCES dishes(id)
);

-- Administradores
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') DEFAULT 'admin',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
