<!-- menangani logika aplikasi menjadi penghubung antara Model yang mengelola data dan View yang menampilkan data kepada penggun.  -->

<?php
//hubungkan ke file koneksi.php
require_once(__DIR__ . '/../config/koneksi.php');
//hubungkan ke file product.php yang ada di folder models
require_once(__DIR__ . '/../models/product.php');

//Menambahkan Produk Baru
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
       //untuk cek input jika kosong
     if (empty($nama) || empty($stok) || empty($harga)) {
        header("Location: ../views/product/create.php?error=Semua field wajib diisi!");
        exit;
    }
     $query = "INSERT INTO product (nama_produk, stok, harga) VALUES ('$nama', '$stok', '$harga')";
    if (addProduct($nama, $harga, $stok)) {
        header("Location: ../views/product/index.php?success=berhasilditambah");
        exit;
    } else {
        header("Location: ../views/product/index.php?error=gagalditambah");
        exit;
    }
}

//  Edit produk (ambil data untuk form) 
if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    if (!isset($_GET['id'])) {
        header("Location: ../views/product/index.php?error=ID produk tidak ditemukan");
        exit;
    }

    $id = (int)$_GET['id'];
    $product = getProductById($id);

    if (!$product) {
        header("Location: ../views/product/index.php?error=Produk tidak ditemukan");
        exit;
    }

    // kirim data ke view
    $nama_produk = $product['nama_produk'];
    $stok = $product['stok'];
    $harga = $product['harga'];

    include("../views/product/edit.php");
    exit;
}


//Mengedit Produk Yang Sudah Ada

if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['id'];
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // validasi input
    if (empty($nama_produk) || empty($harga) || empty($stok)) {
        header("Location: ../views/product/edit.php?id=$id&error=Semua field wajib diisi!");
        exit;
    }

    // panggil fungsi update
    if (updateProduct($id, $nama_produk, $harga, $stok)) {
        header("Location: ../views/product/index.php?success=Produk berhasil diubah");
        exit;
    } else {
        header("Location: ../views/product/index.php?error=Gagal mengubah produk");
        exit;
    }
}

//menghapus product

if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)$_GET['id'];
    if (deleteProductByid($id)) {
        header("Location: ../views/product/index.php?success=Produk berhasil dihapus");
        exit;
    } else {
        header("Location: ../views/product/index.php?error=Gagal menghapus produk");
        exit;
    }
}


?>