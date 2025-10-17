<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$action = $_GET['action'] ?? null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = !empty($_POST['id_barang']) ? intval($_POST['id_barang']) : 0;
    $nama = ucase($_POST['nama_barang'] ?? '');
    $harga = floatval($_POST['harga'] ?? 0);
    $stok = intval($_POST['stok'] ?? 0);

    if($stok < 0){
        flash('Stok tidak boleh negatif','danger');
        redirect('barang_form.php' . ($id ? '?id='.$id : ''));
    }

    if($id){
        $stmt = $pdo->prepare("UPDATE barang SET nama_barang=?, harga=?, stok=? WHERE id_barang=?");
        $stmt->execute([$nama,$harga,$stok,$id]);
        flash('Barang berhasil diupdate');
    } else {
        $stmt = $pdo->prepare("INSERT INTO barang (nama_barang,harga,stok) VALUES (?,?,?)");
        $stmt->execute([$nama,$harga,$stok]);
        flash('Barang berhasil ditambahkan');
    }
    redirect('barang.php');
}

if($action === 'delete'){
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if($id){
        try {
            $stmt = $pdo->prepare("DELETE FROM barang WHERE id_barang = ?");
            $stmt->execute([$id]);
            flash('Barang dihapus');
        } catch(PDOException $e){
            flash('Gagal menghapus barang. Mungkin sudah ada transaksi untuk barang ini.','danger');
        }
    }
    redirect('barang.php');
}
redirect('barang.php');
