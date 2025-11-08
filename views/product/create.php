<!-- Halaman ini digunakan untuk menambahkan produk -->
<!DOCTYPE html>
<html>

<head>
    <?php include("../layouts/head.php"); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include("../layouts/header.php"); ?>
        <?php include("../layouts/sidebar.php"); ?>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h3><i class="fas fa-plus"></i> Tambah Produk</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Data Produk</a></li>
                                <li class="breadcrumb-item active">Tambah Produk</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title" style="margin-top:5px;">
                            <i class="far fa-list-alt"></i> Form Tambah Produk
                        </h3>
                        <div class="card-tools">
                            <a href="index.php" class="btn btn-sm btn-warning float-right">
                                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <div class="col-sm-10 mt-3">

                    <?php if (isset($_GET['error'])): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <?= htmlspecialchars($_GET['error']); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php elseif (isset($_GET['success'])): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle"></i>
                                    <?= htmlspecialchars($_GET['success']); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>

                    </div>
                      
                    <form class="form-horizontal" action="../../controllers/productController.php" method="POST">
                        <input type="hidden" name="action" value="create">

                        <div class="card-body">
                            
                            <!-- Nama Produk -->
                            <div class="form-group row">
                                <label for="nama" class="col-sm-3 col-form-label">Nama Produk</label>

                                <div class="col-sm-7">
                                    <input type="text" class="form-control" name="nama_produk" placeholder="Masukkan nama produk">
                                </div>
                            </div>

                            <!-- Stok Produk -->
                            <div class="form-group row">
                                <label for="stok" class="col-sm-3 col-form-label">Stok</label>
                                <div class="col-sm-7">
                                    <input type="number" class="form-control" name="stok" placeholder="Masukkan jumlah stok">
                                </div>
                            </div>

                            <!-- Harga Produk -->
                            <div class="form-group row">
                                <label for="harga" class="col-sm-3 col-form-label">Harga (Rp)</label>
                                <div class="col-sm-7">
                                    <input type="number" class="form-control" name="harga" placeholder="Masukkan harga produk">
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-info float-right">
                                        <i class="fas fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>

                    </form>
                </div>
            </section>
        </div>


    </div>

    <?php include("../layouts/script.php"); ?>
</body>

</html>