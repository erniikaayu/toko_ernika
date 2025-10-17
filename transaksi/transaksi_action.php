<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$action = $_GET['action'] ?? null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id_trans = !empty($_POST['id_transaksi']) ? intval($_POST['id_transaksi']) : 0;
    $id_pembeli = intval($_POST['id_pembeli'] ?? 0);
    $id_barang = intval($_POST['id_barang'] ?? 0);
    $jumlah = intval($_POST['jumlah'] ?? 0);
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');

    if($id_pembeli <= 0 || $id_barang <= 0 || $jumlah <= 0){
        flash('Data transaksi tidak lengkap atau jumlah tidak valid','danger');
        redirect('transaksi_form.php' . ($id_trans ? '?id='.$id_trans : ''));
    }

    // ambil barang (harga & stok)
    $stmt = $pdo->prepare("SELECT harga, stok FROM barang WHERE id_barang = ?");
    $stmt->execute([$id_barang]);
    $b = $stmt->fetch();
    if(!$b){ flash('Barang tidak ditemukan','danger'); redirect('transaksi_form.php'); }

    $harga = floatval($b['harga']);
    $stok_now = intval($b['stok']);

    if($id_trans === 0){
        // buat transaksi baru
        if($jumlah > $stok_now){
            flash('Jumlah melebihi stok tersedia','danger');
            redirect('transaksi_form.php');
        }
        $total = $harga * $jumlah;
        try {
            $pdo->beginTransaction();
            $ins = $pdo->prepare("INSERT INTO transaksi (id_pembeli,id_barang,jumlah,total_harga,tanggal) VALUES (?,?,?,?,?)");
            $ins->execute([$id_pembeli,$id_barang,$jumlah,$total,$tanggal]);

            $upd = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id_barang = ?");
            $upd->execute([$jumlah,$id_barang]);

            $pdo->commit();
            flash('Transaksi berhasil ditambahkan');
        } catch(Exception $e){
            $pdo->rollBack();
            flash('Gagal menambahkan transaksi: '.$e->getMessage(), 'danger');
        }
    } else {
        // update transaksi: kembalikan stok lama, lalu kurangi stok baru (atomic)
        $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
        $stmt->execute([$id_trans]);
        $old = $stmt->fetch();
        if(!$old){ flash('Transaksi tidak ditemukan','danger'); redirect('transaksi.php'); }

        try {
            $pdo->beginTransaction();
            // kembalikan stok barang lama
            $stmt = $pdo->prepare("UPDATE barang SET stok = stok + ? WHERE id_barang = ?");
            $stmt->execute([$old['jumlah'],$old['id_barang']]);

            // cek stok barang yang akan dijadikan baru (ambil stok terkini)
            $stmt = $pdo->prepare("SELECT stok FROM barang WHERE id_barang = ?");
            $stmt->execute([$id_barang]);
            $nb = $stmt->fetch();
            if(!$nb) throw new Exception("Barang baru tidak ditemukan");

            if($jumlah > $nb['stok']){
                throw new Exception("Jumlah melebihi stok tersedia setelah penyesuaian");
            }

            $total = $harga * $jumlah;
            $updTrans = $pdo->prepare("UPDATE transaksi SET id_pembeli=?, id_barang=?, jumlah=?, total_harga=?, tanggal=? WHERE id_transaksi=?");
            $updTrans->execute([$id_pembeli,$id_barang,$jumlah,$total,$tanggal,$id_trans]);

            // kurangi stok barang baru
            $stmt = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id_barang = ?");
            $stmt->execute([$jumlah,$id_barang]);

            $pdo->commit();
            flash('Transaksi berhasil diupdate');
        } catch(Exception $e){
            $pdo->rollBack();
            flash('Gagal update transaksi: '.$e->getMessage(),'danger');
        }
    }
    redirect('transaksi.php');
}

if($action === 'delete'){
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if($id){
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
            $stmt->execute([$id]);
            $t = $stmt->fetch();
            if(!$t) throw new Exception("Transaksi tidak ditemukan");

            // kembalikan stok
            $stmt = $pdo->prepare("UPDATE barang SET stok = stok + ? WHERE id_barang = ?");
            $stmt->execute([$t['jumlah'],$t['id_barang']]);

            // hapus transaksi
            $stmt = $pdo->prepare("DELETE FROM transaksi WHERE id_transaksi = ?");
            $stmt->execute([$id]);

            $pdo->commit();
            flash('Transaksi dihapus');
        } catch(Exception $e){
            $pdo->rollBack();
            flash('Gagal hapus transaksi: '.$e->getMessage(),'danger');
        }
    }
    redirect('transaksi.php');
}

redirect('transaksi.php');
