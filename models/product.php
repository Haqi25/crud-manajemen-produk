<?php
//memanggil koneksi
include_once(__DIR__ . '/../config/koneksi.php');

function getAllProduct()
{
    global $connect;
    $query = "SELECT * FROM product ORDER BY id DESC";
    $result = mysqli_query($connect, $query);
    return $result;
}
// fungsi untuk menambahkan produk
function addProduct($nama, $harga, $stok)
{
    global $connect;
    $query = "INSERT INTO product (nama_produk, harga, stok) VALUES ('$nama', '$harga', '$stok')";
    return mysqli_query($connect, $query);
}
// fungsi untuk menampilkan produk berdasarkan id, ini digunakan di detail produk
function getProductById($id)
{
    global $connect;
    $query = "SELECT * FROM product WHERE id = '$id' LIMIT 1";
    $result = mysqli_query($connect, $query);
    return mysqli_fetch_assoc($result);
}

// fungsi untuk mengudate data produk
function updateProduct($id, $nama_product, $stok, $harga)
{
    global $connect;
    $query = "UPDATE product SET nama_produk='$nama_product', stok='$stok', harga='$harga'  WHERE id='$id'";
    return mysqli_query($connect, $query);
}
// fungsi untuk menghapus produk
function deleteProductByid($id)
{
    global $connect;
    $query = "DELETE FROM product where id='$id'";
    return mysqli_query($connect, $query);
}
