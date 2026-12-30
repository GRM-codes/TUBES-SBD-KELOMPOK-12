INSERT INTO transaksi
    (id_pelanggan, tanggal_transaksi,
     total_bayar, metode_pembayaran, status_transaksi)
WITH RECURSIVE angka AS (
    SELECT 1 AS n
    UNION ALL
    SELECT n + 1 FROM angka WHERE n < 5000
)
SELECT
    MOD(n - 1, 3000) + 1,
    DATE_ADD(
        '2025-01-01',
        INTERVAL MOD(n * 17, 730) DAY
    ),
    0,
    CASE MOD(n, 3)
        WHEN 0 THEN 'Transfer'
        WHEN 1 THEN 'Tunai'
        ELSE 'E-Wallet'
    END,
    CASE MOD(n, 3)
        WHEN 0 THEN 'Selesai'
        WHEN 1 THEN 'Diproses'
        ELSE 'Dibatalkan'
    END
FROM angka;