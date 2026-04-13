CREATE DATABASE kasir;

USE kasir;

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100),
    harga INT,
    stok INT
);

INSERT INTO barang (nama_barang, harga, stok) VALUES
('Indomie', 3000, 50),
('Aqua', 5000, 30),
('Teh Botol', 7000, 20);