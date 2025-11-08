<!-- Halaman Ini untuk mengedit atau mengubah produk -->

<!DOCTYPE html>

<html>

<head>
   <?php include(__DIR__ . '/../layouts/head.php'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

   <?php include(__DIR__ . '/../layouts/header.php'); ?>
     <?php include(__DIR__ . '/../layouts/sidebar.php'); ?>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h3><i class="fas fa-edit"></i> Edit Produk</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="/manajemen_produk/views/product/index.php">Data Produk</a></li>
                                <li class="breadcrumb-item active">Edit Produk</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title" style="margin-top:5px;">
                            <i class="far fa-list-alt"></i> Form Edit Produk
                        </h3>
                        <div class="card-tools">
                            <a href="/manajemen_produk/views/product/index.php" class="btn btn-sm btn-warning float-right">
                                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                  <form class="form-horizontal" action="/manajemen_produk/controllers/productController.php" method="POST">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>"> 

                        <div class="card-body">

                            <!-- Nama Produk -->
                            <div class="form-group row">
                                <label for="nama_produk" class="col-sm-3 col-form-label">Nama Produk</label>
                                <div class="col-sm-7">
                                    <input type="text"
                                        class="form-control"
                                        name="nama_produk"
                                        id="nama_produk"
                                        placeholder="Masukkan nama produk"
                                        value="<?php echo htmlspecialchars($nama_produk); ?>"
                                        required>
                                </div>
                            </div>

                            <!-- Stok Produk -->
                            <div class="form-group row">
                                <label for="stok" class="col-sm-3 col-form-label">Stok</label>
                                <div class="col-sm-7">
                                    <input type="number"
                                        class="form-control"
                                        name="stok"
                                        id="stok"
                                        placeholder="Masukkan jumlah stok"
                                        value="<?php echo htmlspecialchars($stok); ?>"
                                        required>
                                </div>
                            </div>

                            <!-- Harga Produk -->
                            <div class="form-group row">
                                <label for="harga" class="col-sm-3 col-form-label">Harga (Rp)</label>
                                <div class="col-sm-7">
                                    <input type="number"
                                        class="form-control"
                                        name="harga"
                                        id="harga"
                                        placeholder="Masukkan harga produk"
                                        value="<?php echo htmlspecialchars($harga); ?>"
                                        required>
                                </div>
                            </div>

                        </div>

                        <div class="card-footer">
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-info float-right">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>

    </div>

   <?php include(__DIR__ . '/../layouts/script.php'); ?>
</body>

</html>