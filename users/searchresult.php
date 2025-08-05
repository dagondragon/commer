<?php
include '../config.php';
session_start();
if (isset($_POST['l_search'])) {
    $l_search = $_POST['l_search'];
    $query = mysqli_query($conn, "SELECT * FROM data_produk WHERE nama_p LIKE '{$l_search}%' OR harga_paket LIKE '{$l_search}%'");
    if (mysqli_num_rows($query) > 0) { ?>
        <div class="product-area section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <h2>Hasil Pencarian</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="product-info">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active">
                                    <div class="tab-single">
                                        <div class="row">
                                            <?php
                                            while ($tampil = mysqli_fetch_array($query)) {
                                                $harga =  $tampil['harga_paket'];
                                                $d = $tampil['diskon'];
                                                $diskon = ($harga * $d) / 100;
                                                $hasil_diskon =  $harga - $diskon;
                                            ?>
                                                <div class="col-xl-3 col-lg-4 col-md-4 col-6">
                                                    <div class="single-product">
                                                        <div class="product-img">
                                                            <a>
                                                                <img class="default-img" src="../web_images/<?= $tampil['gambar_p'] ?>" alt="#">
                                                                <img class="hover-img" src="../web_images/<?= $tampil['gambar_hover'] ?>" alt="#">
                                                                <?php if ($d == 0) { ?>
                                                                <?php } else { ?>
                                                                    <span class="out-of-stock" style="background: none;color:red;margin-right:auto;margin-top: -20px">
                                                                        <b>Diskon <?= $tampil['diskon'] ?>%</b>
                                                                    </span>
                                                                <?php } ?>
                                                            </a>
                                                            <div class="button-head">
                                                                <div class="product-action">
                                                                    <a data-toggle="modal" data-target="#detail<?= $tampil['id_p'] ?>" title="Quick View" href="#">
                                                                        <i class=" ti-eye"></i><span>Lihat Detail</span>
                                                                    </a>
                                                                </div>
                                                                <div class="product-action-2">
                                                                    <form action="" method="POST" target="_blank">
                                                                        <input type="hidden" name="nama_pembeli" value="<?= $_SESSION['username'] ?>">
                                                                        <input type="hidden" name="nama_p" value="<?= $tampil['nama_p'] ?>">
                                                                        <input type="hidden" name="no_wa" value="+6287788371414">
                                                                        <?php if ($d == 0) { ?>
                                                                            <input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
                                                                        <?php } else { ?>
                                                                            <input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
                                                                        <?php } ?>
                                                                        <button name="pesan" class="form-control" style="border-radius: 30px;">Pesan</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="product-content">
                                                            <h3><a><?= $tampil['nama_p'] ?></a></h3>
                                                            <?php if ($d == 0) { ?>
                                                                <span>Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
                                                            <?php } else { ?>
                                                                <div class="product-price">
                                                                    <input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
                                                                    <span class="old">Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
                                                                    <span><b>Rp. <?= number_format($hasil_diskon) ?>,-</b></span>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                </form>
                                                <div class="modal fade" id="detail<?= $tampil['id_p'] ?>" tabindex="-1" role="dialog">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="ti-close" aria-hidden="true"></span></button>
                                                            </div>
                                                            <form action="" method="POST" target="_blank">
                                                                <input type="hidden" name="no_wa" value="+6287788371414">
                                                                <div class="modal-body">
                                                                    <div class="row no-gutters">
                                                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                            <div class="product-gallery">
                                                                                <div class="quickview-slider-active">
                                                                                    <div class="single-slider">
                                                                                        <img src="../web_images/<?= $tampil['gambar_detail'] ?>" alt="#">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                            <div class="quickview-content">
                                                                                <input type="hidden" name="nama_pembeli" value="<?= $_SESSION['username'] ?>">
                                                                                <input type="hidden" name="nama_p" value="<?= $tampil['nama_p'] ?>">
                                                                                <h2><?= $tampil['nama_p'] ?></h2>
                                                                                <div class="quickview-ratting-review">
                                                                                    <div class="quickview-ratting-wrap">
                                                                                        <div class="quickview-ratting">
                                                                                            <i class="yellow fa fa-star"></i>
                                                                                            <i class="yellow fa fa-star"></i>
                                                                                            <i class="yellow fa fa-star"></i>
                                                                                            <i class="yellow fa fa-star"></i>
                                                                                            <i class="fa fa-star"></i>
                                                                                        </div>
                                                                                        <a href="#"> (1 customer review)</a>
                                                                                    </div>
                                                                                    <div class="quickview-stock">
                                                                                        <span><i class="fa fa-check-circle-o"></i> in stock</span>
                                                                                    </div>
                                                                                </div>
                                                                                <?php if ($d == 0) { ?>
                                                                                    <input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
                                                                                    <h3>Rp.<?= number_format($tampil['harga_paket']) ?>,-</h3>
                                                                                <?php } else { ?>
                                                                                    <input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
                                                                                    <span class="old"><s>Rp.<?= number_format($tampil['harga_paket']) ?>,-</s></span>
                                                                                    <h3>Rp.<?= number_format($hasil_diskon) ?>,-</h3>
                                                                                <?php } ?>
                                                                                <div class="quickview-peragraph">
                                                                                    <p><?= $tampil['deskripsi_p'] ?></p>
                                                                                </div>
                                                                                <div class="add-to-cart">
                                                                                    <button name="pesan" class="btn">Pesan</button>
                                                                                </div>
                                                                                <div class="default-social">
                                                                                    <h4 class="share-now">Share:</h4>
                                                                                    <ul>
                                                                                        <li><a class="facebook" href="#"><i class="fa fa-facebook"></i></a></li>
                                                                                        <li><a class="twitter" href="#"><i class="fa fa-twitter"></i></a></li>
                                                                                        <li><a class="youtube" href="#"><i class="fa fa-pinterest-p"></i></a></li>
                                                                                        <li><a class="dribbble" href="#"><i class="fa fa-google-plus"></i></a></li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <?php }
                                } else { ?>
                                        <div class="product-area section">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="section-title">
                                                            <h2>Hasil Pencarian</h2>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="product-info">
                                                            <div class="tab-content" id="myTabContent">
                                                                <div class="tab-pane fade show active">
                                                                    <div class="tab-single">
                                                                        <div class="row">
                                                                            <h3>Paket yang anda cari tidak ada</h3>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php }
    ?>