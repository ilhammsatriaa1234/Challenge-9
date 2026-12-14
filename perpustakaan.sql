CREATE DATABASE IF NOT EXISTS perpustakaan 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

CREATE TABLE kategori (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kategori_nama (nama)
);

CREATE TABLE buku (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kategori_id INT UNSIGNED NULL,
    judul       VARCHAR(150) NOT NULL,
    penulis     VARCHAR(100) NOT NULL,
    tahun       SMALLINT UNSIGNED NOT NULL,
    stok        INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    CONSTRAINT fk_buku_kategori
        FOREIGN KEY (kategori_id) REFERENCES kategori (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

INSERT INTO kategori (nama) VALUES ('Novel'), ('Pengembangan Diri'), ('Teknologi');

INSERT INTO buku (kategori_id, judul, penulis, tahun, stok) VALUES
(1, 'Laskar Pelangi', 'Andrea Hirata', 2005, 5),
(1, 'Bumi Manusia', 'Pramoedya A. Toer', 1980, 3),
(2, 'Filosofi Teras', 'Henry Manampiring', 2018, 4),
(1, 'Laut Bercerita', 'Leila S. Chudori', 2017, 2),
(3, 'Clean Code', 'Robert C. Martin', 2008, 1),
(1, 'Kembalinya Kekasihku', 'Ngurah Aja', 2022, 1),
(, 'Menunggu Kekasihku Kembali Dari Toilet', 'Ngurah Aja', 2023, 1);
