<?php

$produk = [
    ["kode" => "A001", "nama" => "Indomie Goreng", "harga" => 3500, "stok" => 100],
    ["kode" => "A002", "nama" => "Teh Botol Sosro", "harga" => 4000, "stok" => 50],
    ["kode" => "A003", "nama" => "Susu Ultra Milk", "harga" => 12000, "stok" => 30],
    ["kode" => "A004", "nama" => "Roti Tawar Sari Roti", "harga" => 15000, "stok" => 20],
    ["kode" => "A005", "nama" => "Minyak Goreng Bimoli 1L", "harga" => 18000, "stok" => 15]
];

function cariProduk($array_produk, $kode) {
    foreach ($array_produk as $item) {
        if ($item["kode"] == $kode) {
            return $item;
        }
    }
    return null;
}

function hitungSubtotal($harga, $jumlah) {
    return $harga * $jumlah;
}

function hitungDiskon($total) {
    if ($total >= 100000) {
        return $total * 0.1;
    } else if ($total >= 50000) {
        return $total * 0.05;
    } else {
        return 0;
    }
}

function hitungPajak($total, $persen = 11) {
    return $total * ($persen / 100);
}

function kurangiStock(&$produk, $jumlah) {
    $produk["stok"] -= $jumlah;
}

function formatRupiah($angka) {
    return "Rp" . number_format($angka, 0, ',', '.');
}

function buatStrukBelanja($transaksi, &$array_produk) {
    echo "========================================<br>";
    echo "         MINIMARKET SEJAHTERA           <br>";
    echo "========================================<br>";
    echo "Tanggal: " . date('d F Y') . "<br><br>";

    $subtotal = 0;

    foreach ($transaksi as $item) {
        $produk = cariProduk($array_produk, $item["kode"]);
        if ($produk) {
            $sub = hitungSubtotal($produk["harga"], $item["jumlah"]);
            $subtotal += $sub;

            echo $produk["nama"] . "<br>";
            echo formatRupiah($produk["harga"]) . " x " . $item["jumlah"] .
                " = " . formatRupiah($sub) . "<br><br>";

            foreach ($array_produk as &$p) {
                if ($p["kode"] == $item["kode"]) {
                    kurangiStock($p, $item["jumlah"]);
                    break;
                }
            }
        }
    }

    $diskon = hitungDiskon($subtotal);
    $setelahDiskon = $subtotal - $diskon;
    $pajak = hitungPajak($setelahDiskon);
    $totalBayar = $setelahDiskon + $pajak;

    echo "--------------------------------------------<br>";
    echo "Subtotal                = " . formatRupiah($subtotal) . "<br>";
    echo "Diskon                  = " . formatRupiah($diskon) . "<br>";
    echo "Subtotal setelah diskon = " . formatRupiah($setelahDiskon) . "<br>";
    echo "PPN (11%)               = " . formatRupiah($pajak) . "<br>";
    echo "--------------------------------------------<br>";
    echo "TOTAL BAYAR             = " . formatRupiah($totalBayar) . "<br>";
    echo "========================================<br><br>";

    echo "Status Stok Setelah Transaksi:<br>";
    foreach ($array_produk as $p) {
        echo "- {$p['nama']}: {$p['stok']} pcs<br>";
    }

    echo "========================================<br>";
    echo "     Terima kasih atas kunjungan Anda<br>";
    echo "========================================<br>";
}

$transaksi = [
    ["kode" => "A001", "jumlah" => 5],
    ["kode" => "A003", "jumlah" => 2],
    ["kode" => "A004", "jumlah" => 1],
];

buatStrukBelanja($transaksi, $produk);

?>
