<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$action = $_GET['action'] ?? null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = !empty($_POST['id_pembeli']) ? intval($_POST['id_pembeli']) : 0;
    $nama = trim($_POST['nama_pembeli'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if($nama === ''){
        flash('Nama pembeli wajib diisi','danger');
        redirect('pembeli_form.php' . ($id ? '?id='.$id : ''));
    }

    if($id){
        $stmt = $pdo->prepare("UPDATE pembeli SET nama_pembeli=?, alamat=? WHERE id_pembeli=?");
        $stmt->execute([$nama,$alamat,$id]);
        flash('Pembeli berhasil diupdate');
    } else {
        $stmt = $pdo->prepare("INSERT INTO pembeli (nama_pembeli,alamat) VALUES (?,?)");
        $stmt->execute([$nama,$alamat]);
        flash('Pembeli berhasil ditambahkan');
    }
    redirect('pembeli.php');
}

if($action === 'delete'){
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if($id){
        try {
            $stmt = $pdo->prepare("DELETE FROM pembeli WHERE id_pembeli = ?");
            $stmt->execute([$id]);
            flash('Pembeli dihapus');
        } catch(PDOException $e){
            flash('Gagal menghapus pembeli','danger');
        }
    }
    redirect('pembeli.php');
}
redirect('pembeli.php');
