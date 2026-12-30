INSERT INTO produk
    (sku, nama_produk, kategori, harga, stok)
WITH RECURSIVE angka AS (
    SELECT 1 AS n
    UNION ALL
    SELECT n + 1 FROM angka WHERE n < 3000
)
SELECT
    CONCAT('SKU-', LPAD(n, 4, '0')),
    CONCAT('Produk Elektronik ', n),
    CASE MOD(n, 5)
        WHEN 0 THEN 'Pendingin Ruangan'
        WHEN 1 THEN 'Peralatan Dapur'
        WHEN 2 THEN 'Komputer'
        WHEN 3 THEN 'Perangkat Audio'
        ELSE 'Peralatan Rumah Tangga'
    END,
    100000 + MOD(n * 7919, 5000000),
    MOD(n * 37, 101)
FROM angka;