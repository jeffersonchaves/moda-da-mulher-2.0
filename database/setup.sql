CREATE DATABASE IF NOT EXISTS moda_mulher;
USE moda_mulher;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') ON DUPLICATE KEY UPDATE id=id;

-- Insert some dummy products
INSERT INTO products (name, description, price, image) VALUES 
('Cropped rosa', 'Cropped rosa lindo e confortável', 59.90, 'cropped-rosa.jpg'),
('Camiseta manga comprida', 'Camiseta manga comprida ideal para o frio', 59.90, 'camiseta-manga-comprida.jpg');
