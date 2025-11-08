<!-- Halaman Index.php ini untuk menampikan daftar produk dalam tabel -->


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("../layouts/head.php") ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include("../layouts/header.php") ?>

        <?php include("../layouts/sidebar.php") ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h3><i class="nav-icon fas fa-box"></i> Produk</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item active">Produk</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title" style="margin-top:5px;"><i class="fas fa-list-ul"></i> Daftar Produk</h3>
                        <div class="card-tools">
                            <a href="create.php" class="btn btn-sm btn-info float-right">
                                <i class="fas fa-plus"></i> Tambah Produk</a>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="col-md-12">
                            <form method="get" action="product.php">
                                <div class="row">
                                    <div class="col-md-4 bottom-10">
                                        <input type="text" class="form-control" id="kata_kunci" name="katakunci">
                                    </div>
                                    <div class="col-md-5 bottom-10">
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i>&nbsp; Search</button>
                                    </div>
                                </div><!-- .row -->
                            </form>
                        </div><br>
                        <div class="col-sm-12">


                        </div>
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success">
                                <?= htmlspecialchars($_GET['success']); ?>
                            </div>
                        <?php elseif (isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($_GET['error']); ?>
                            </div>
                        <?php endif; ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%">Nama Produk</th>
                                    <th width="30%">Stok</th>
                                    <th width="20%">Harga Produk</th>
                                    <th width="15%">
                                        <center>Aksi</center>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include('../../models/product.php');
                                $product = getAllProduct();

                                $no = 1;
                                while ($row = mysqli_fetch_assoc($product)) {
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                         <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                                        <td><?= htmlspecialchars($row['stok']); ?></td>
                                        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <center>
                                               <a href="../../controllers/productController.php?action=edit&id=<?= $row['id']; ?>"  class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                <a href="../../controllers/productController.php?action=delete&id=<?= $row['id']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </center>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>

                        </table>

                        <div class="card-footer clearfix">
                            <ul class="pagination pagination-sm m-0 float-right">

                            </ul>
                            </ul>

                        </div>
                    </div>
                    <!-- /.card -->

            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->


    </div>
    <!-- ./wrapper -->

    <?php include("../layouts/script.php") ?>
</body>

</html>