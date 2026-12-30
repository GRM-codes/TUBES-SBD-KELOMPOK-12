SET SESSION cte_max_recursion_depth = 10000;

INSERT INTO pelanggan
    (nama_pelanggan, no_telepon, kota)
WITH RECURSIVE angka AS (
    SELECT 1 AS n
    UNION ALL
    SELECT n + 1 FROM angka WHERE n < 3000
)
SELECT
    CONCAT('Pelanggan ', LPAD(n, 4, '0')),
    CONCAT('08', LPAD(n, 10, '0')),
    CASE MOD(n, 5)
        WHEN 0 THEN 'Jakarta'
        WHEN 1 THEN 'Surabaya'
        WHEN 2 THEN 'Bandung'
        WHEN 3 THEN 'Yogyakarta'
        ELSE 'Semarang'
    END
FROM angka;