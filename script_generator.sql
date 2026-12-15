USE toko_elektro_tubes;

SET @waktu_mulai = NOW(6);

INSERT INTO detail_transaksi
    (id_transaksi, id_produk, jumlah, harga_satuan, subtotal)

SELECT
    MOD(n * 13, 5000) + 1,
    p.id_produk,
    MOD(n * 7, 5) + 1,
    p.harga,
    p.harga * (MOD(n * 7, 5) + 1)

FROM (
    SELECT
        d0.n
        + d1.n * 10
        + d2.n * 100
        + d3.n * 1000
        + d4.n * 10000
        + d5.n * 100000 AS n

    FROM
        (SELECT 0 n UNION ALL SELECT 1 UNION ALL
         SELECT 2 UNION ALL SELECT 3 UNION ALL
         SELECT 4 UNION ALL SELECT 5 UNION ALL
         SELECT 6 UNION ALL SELECT 7 UNION ALL
         SELECT 8 UNION ALL SELECT 9) d0

    CROSS JOIN
        (SELECT 0 n UNION ALL SELECT 1 UNION ALL
         SELECT 2 UNION ALL SELECT 3 UNION ALL
         SELECT 4 UNION ALL SELECT 5 UNION ALL
         SELECT 6 UNION ALL SELECT 7 UNION ALL
         SELECT 8 UNION ALL SELECT 9) d1

    CROSS JOIN
        (SELECT 0 n UNION ALL SELECT 1 UNION ALL
         SELECT 2 UNION ALL SELECT 3 UNION ALL
         SELECT 4 UNION ALL SELECT 5 UNION ALL
         SELECT 6 UNION ALL SELECT 7 UNION ALL
         SELECT 8 UNION ALL SELECT 9) d2

    CROSS JOIN
        (SELECT 0 n UNION ALL SELECT 1 UNION ALL
         SELECT 2 UNION ALL SELECT 3 UNION ALL
         SELECT 4 UNION ALL SELECT 5 UNION ALL
         SELECT 6 UNION ALL SELECT 7 UNION ALL
         SELECT 8 UNION ALL SELECT 9) d3
         
    CROSS JOIN
        (SELECT 0 n UNION ALL SELECT 1 UNION ALL
         SELECT 2 UNION ALL SELECT 3 UNION ALL
         SELECT 4 UNION ALL SELECT 5 UNION ALL
         SELECT 6 UNION ALL SELECT 7 UNION ALL
         SELECT 8 UNION ALL SELECT 9) d4

    CROSS JOIN
        (SELECT 0 n UNION ALL SELECT 1 UNION ALL
         SELECT 2 UNION ALL SELECT 3 UNION ALL
         SELECT 4 UNION ALL SELECT 5 UNION ALL
         SELECT 6 UNION ALL SELECT 7 UNION ALL
         SELECT 8 UNION ALL SELECT 9) d5

) angka

JOIN produk p
    ON p.id_produk = MOD(angka.n * 37, 3000) + 1

WHERE angka.n < 1000000;

SET @waktu_selesai = NOW(6);
SELECT
    @waktu_mulai AS waktu_mulai,
    @waktu_selesai AS waktu_selesai,
    TIMEDIFF(@waktu_selesai, @waktu_mulai) AS lama_pembuatan;