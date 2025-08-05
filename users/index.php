<?php
include '../config.php';

session_start();

if (!isset($_SESSION['username'])) {
	header("Location: index.php");
}

if (isset($_POST['pesan'])) {
	$nama_pembeli = $_POST['nama_pembeli'];
	$nama_p = $_POST['nama_p'];
	$harga_paket = $_POST['harga_paket'];
	$no_wa = $_POST['no_wa'];
	header("location:https://api.whatsapp.com/send?phone=$no_wa&text=Hai Admin,saya $nama_pembeli tertarik dengan paket $nama_p seharga $harga_paket Saya berharap Admin bisa membantu saya dalam proses pembelian ini.Terima kasih!");
}

?>
<!DOCTYPE html>
<html lang="zxx">

<head>
	<!-- Meta Tag -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name='copyright' content=''>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Title Tag  -->
	<title>Eshop - FIORENTINA.</title>
	<!-- Favicon -->
	<link rel="icon" type="image/png" href="../web_images/icon Fiorentina.png	">
	<!-- Web Font -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/magnific-popup.min.css">
	<link rel="stylesheet" href="css/font-awesome.css">
	<link rel="stylesheet" href="css/jquery.fancybox.min.css">
	<link rel="stylesheet" href="css/themify-icons.css">
	<link rel="stylesheet" href="css/niceselect.css">
	<link rel="stylesheet" href="css/animate.css">
	<link rel="stylesheet" href="css/flex-slider.min.css">
	<link rel="stylesheet" href="css/owl-carousel.css">
	<link rel="stylesheet" href="css/slicknav.min.css">
	<link rel="stylesheet" href="css/reset.css">
	<link rel="stylesheet" href="style1.css">
	<link rel="stylesheet" href="css/responsive.css">
</head>

<body class="js">
	<div class=" preloader">
		<div class="preloader-inner">
			<div class="preloader-icon">
				<span></span>
				<span></span>
			</div>
		</div>
	</div>
	<header class="header shop">
		<div class="middle-inner">
			<div class="container">
				<div class="row">
					<div class="col-lg-2 col-md-2 col-12">
						<div class="search-top">
							<div class="search-top">
								<input type="text" autocomplete="off" id="live_search3" onclick="search3()" placeholder="Cari Produk..." style="border-radius: 30px;">
							</div>
						</div>
						<div class="mobile-nav"></div>
					</div>
				</div>
			</div>
		</div>
		<div class="header-inner">
			<div class="container">
				<div class="cat-nav-head">
					<div class="row">
						<div class="col-lg-9 col-12">
							<div class="menu-area">
								<nav class="navbar navbar-expand-lg">
									<div class="navbar-collapse">
										<div class="nav-inner">
											<ul class="nav main-menu menu navbar-nav">
												<li style="background-color: aliceblue;"><a><img src="../web_images/logo Fiorentina.png" alt="logo" style="width: 100px;"></a></li>
												<li class="active"><a href="#">Home</a></li>
												<li><a href="#" class="single-icon">Profil</i></a>
													<ul class="dropdown">
														<div class="shopping-item">
															<ul>
																<li>
																	<center>
																		<lord-icon src="https://cdn.lordicon.com/ljvjsnvh.json" trigger="loop" colors="primary:#4be1ec,secondary:#cb5eee" style="width:70px;height:70px">
																		</lord-icon>
																	</center>
																	<p style="text-align: center;color:black;" class="amount"><?= $_SESSION['username']; ?></p>
																	<p class="quantity" style="text-align: center;"><span class="amount"><?= $_SESSION['email']; ?></span></p>
																</li>
															</ul>
															<div class="bottom">
																<a href="../login/logout.php" style="border-radius: 50px;" class="btn">Keluar</a>
															</div>
														</div>
													</ul>
												</li>
												<li>
													<a href="#category" data-toggle="scroll" id="#category" class="nav-link">Produk</a>
												</li>
												<li><a href="#rekomen_film" data-toggle="scroll" id="#rekomen_film" class="nav-link">Movie</a></li>
												<li>
													<a href="#diskon" data-toggle="scroll" id="#diskon" class="nav-link">Diskon %</a>
												</li>
												<li>
													<div class="form-control mt-2" style="background: none;margin-right:100%;border:none" data-toggle="scroll" id="#live_search">
														<input type="text" autocomplete="off" id="live_search2" onclick="search()" placeholder="Cari Produk..." style="border-radius: 30px;">
													</div>
												</li>
											</ul>
										</div>
									</div>
								</nav>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
		<ol class="carousel-indicators">
			<li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
		</ol>
		<div class="carousel-inner">
			<div class="carousel-item active">
				<img class="d-block w-100" src="../web_images/prime.jpg" alt="First slide" style="width:100%;max-width:auto;height:400px">
				<div class="carousel-caption d-none d-md-block responsive">
					<h1 style="color :white"><span>Welcome To Website</span> FIORENTINA</h1>
					<h6 style="color :white;">Ciptakan pengalaman streaming yang tak terlupakan <br> Pembayaran yang lebih praktis menggunakan e-money. <br> Nikmati kesenangan tanpa hambatan!</h6>
					<br>
					<a href="#category" style="border-radius: 30px;" data-toggle="scroll" id="#category" class="btn btn-outline-success">Cek DISINI!</a>
					<br>
				</div>
			</div>
			<div class="carousel-item">
				<img class="d-block w-100" src="../web_images/netflix3.jpg" alt="Second slide" style="width:100%;max-width:auto;height:400px">
				<div class="carousel-caption d-none d-md-block responsive">
					<h1><span>Welcome To Website</span> FIORENTINA</h1>
					<h6 style="color: white;">Ciptakan pengalaman streaming yang tak terlupakan <br> Pembayaran yang lebih praktis menggunakan e-money. <br> Nikmati kesenangan tanpa hambatan!</h6>
					<br>
					<a href="#category" style="border-radius: 30px;" data-toggle="scroll" id="#category" class="btn btn-outline-success">Cek DISINI!</a>
					<br>
				</div>
			</div>
			<div class="carousel-item">
				<img class="d-block w-100" src="../web_images/disney3.jpg" alt="Third slide" style="width:100%;max-width:auto;height:400px">
				<div class="carousel-caption d-none d-md-block responsive">
					<h1><span>Welcome To Website</span> FIORENTINA</h1>
					<h6 style="color: white;">Ciptakan pengalaman streaming yang tak terlupakan <br> Pembayaran yang lebih praktis menggunakan e-money. <br> Nikmati kesenangan tanpa hambatan!</h6>
					<br>
					<a href="#category" style="border-radius: 30px;" data-toggle="scroll" id="#category" class="btn btn-outline-success">Cek DISINI!</a>
					<br>
				</div>
			</div>
		</div>
		<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
			<span class="carousel-control-next-icon" aria-hidden="true"></span>
			<span class="sr-only">Next</span>
		</a>
	</div>
	<section class="small-banner section">
		<div class="container">
			<div class="row">
				<div class="col-xl-3 col-lg-3 col-md-3 col-3">
					<div class="single-banner">
						<img src="../web_images/Logonetflix.png" alt="#" style="width:100%;max-width:auto;height:auto">
					</div>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-3 mb-5">
					<div class="single-banner">
						<img src="../web_images/Logo WeTV.png" alt="#" style="width:100%;max-width:auto;height:auto;margin-top:-10px;">
					</div>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-3">
					<div class="single-banner tab-height">
						<img src="../web_images/Disney Hotstar.png" alt="#" style="width:100%;max-width:auto;height:auto">
					</div>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-3">
					<div class="single-banner tab-height">
						<img src="../web_images/prime video.png" alt="#" style="width:100%;max-width:auto;height:auto">
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="small-banner section">
		<div class="container-fluid">
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-4">
					<div class="single-banner">
						<img src="../web_images/movie 1.png" alt="#" style="width:100%;max-width:auto;height:auto">
					</div>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-4">
					<div class="single-banner">
						<img src="../web_images/movie 2.png" alt="#" style="width:100%;max-width:auto;height:auto">
					</div>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-4">
					<div class="single-banner tab-height">
						<img src="../web_images/movie 3.png" alt="#" style="width:100%;max-width:auto;height:auto">
					</div>
				</div>
			</div>
		</div>
	</section>
	<div class="product-area most-popular section" data-target="diskon" id="diskon">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="section-title">
						<h2>Paket Diskon</h2>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="owl-carousel popular-slider">
						<?php
						$data =  mysqli_query($conn, "SELECT * FROM data_produk WHERE ket_d='Ada'");
						while ($tampil = mysqli_fetch_array($data)) {
							$harga =  $tampil['harga_paket'];
							$d = $tampil['diskon'];
							$diskon = ($harga * $d) / 100;
							$hasil_diskon =  $harga - $diskon; ?>
							<div class="single-product">
								<div class="product-img">
									<a>
										<img class="default-img" src="../web_images/<?= $tampil['gambar_p'] ?>" alt="#">
										<img class="hover-img" src="../web_images/<?= $tampil['gambar_hover'] ?>" alt="#">
										<span class="out-of-stock"><?= $tampil['diskon'] ?>%</span>
									</a>
									<div class="button-head">
										<div class="product-action">
											<a data-toggle="modal" data-target="#detail_d<?= $tampil['id_p'] ?>" title="Quick View" href="#">
												<i class=" ti-eye"></i><span>Lihat Detail</span>
											</a>
										</div>
										<div class="product-action-2">
											<form action="" method="POST" target="_blank">
												<input type="hidden" name="nama_pembeli" value="<?= $_SESSION['username'] ?>">
												<input type="hidden" name="nama_p" value="<?= $tampil['nama_p'] ?>">
												<input type="hidden" name="no_wa" value="+6287788371414">
												<button name="pesan" class="form-control" style="border-radius: 30px;">Pesan</button>
										</div>
									</div>
								</div>
								<div class="product-content">
									<h3><a><?= $tampil['nama_p'] ?></a></h3>
									<?php if ($d == 0) { ?>
										<input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
										<span>Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
									<?php } else { ?>
										<div class="product-price">
											<input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
											<span class="old">Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
											<span><b>Rp. <?= number_format($hasil_diskon) ?>,-</b></span>
										</div>
								</div>
							</div>
							</form>
					<?php }
								} ?>
					</div>
				</div>
			</div>
		</div>
		<?php
		$data =  mysqli_query($conn, "SELECT * FROM data_produk WHERE ket_d='Ada'");
		while ($tampil = mysqli_fetch_array($data)) {
			$harga =  $tampil['harga_paket'];
			$d = $tampil['diskon'];
			$diskon = ($harga * $d) / 100;
			$hasil_diskon =  $harga - $diskon; ?>
			<div class="modal fade" id="detail_d<?= $tampil['id_p'] ?>" tabindex="-1" role="dialog">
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
		<div data-target="live_search2" id="live_search">
			<div id="searchresult" id="live_search"></div>
		</div>
		<div class="product-area section" id="category" data-target="#category">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title">
							<h2>Category</h2>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						<div class="product-info">
							<div class="nav-main">
								<ul class="nav nav-tabs" id="myTab" role="tablist">
									<li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#netflix" role="tab">Netflix</a></li>
									<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#viu" role="tab">Viu</a></li>
									<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#disney" role="tab">Disney Hostart+</a></li>
									<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#wetv" role="tab">We Tv</a></li>
									<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#prime" role="tab">Prime Vidio</a></li>
								</ul>
							</div>
							<div class="tab-content" id="myTabContent">
								<div class="tab-pane fade show active" id="netflix" role="tabpanel">
									<div class="tab-single">
										<div class="row">
											<?php
											$data =  mysqli_query($conn, "SELECT * FROM data_produk WHERE nama_p='Netflix'");
											while ($tampil = mysqli_fetch_array($data)) {
												$harga =  $tampil['harga_paket'];
												$d = $tampil['diskon'];
												$diskon = ($harga * $d) / 100;
												$hasil_diskon =  $harga - $diskon; ?>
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
																		<button name="pesan" class="form-control" style="border-radius: 30px;">Pesan</button>
																</div>
															</div>
														</div>
														<div class="product-content">
															<h3><a><?= $tampil['nama_p'] ?></a></h3>
															<?php if ($d == 0) { ?>
																<input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
																<span>Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
															<?php } else { ?>
																<div class="product-price">
																	<input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
																	<span class="old">Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
																	<br>
																	<span><b>Rp. <?= number_format($hasil_diskon) ?>,-</b></span>
																</div>
															<?php } ?>
															</form>
														</div>
													</div>
												</div>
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
										</div>
									</div>
								</div>
								<div class="tab-pane fade show" id="wetv" role="tabpanel">
									<div class="tab-single">
										<div class="row">
											<?php
											$data =  mysqli_query($conn, "SELECT * FROM data_produk WHERE nama_p='We Tv'");
											while ($tampil = mysqli_fetch_array($data)) {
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
																		<button name="pesan" class="form-control" style="border-radius: 30px;">Pesan</button>
																</div>
															</div>
														</div>
														<div class="product-content">
															<h3><a><?= $tampil['nama_p'] ?></a></h3>
															<?php if ($d == 0) { ?>
																<input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
																<span>Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
															<?php } else { ?>
																<div class="product-price">
																	<input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
																	<span class="old">Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
																	<br>
																	<span><b>Rp. <?= number_format($hasil_diskon) ?>,-</b></span>
																</div>
															<?php } ?>
															</form>
														</div>
													</div>
												</div>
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
										</div>
									</div>
								</div>
								<div class="tab-pane fade show" id="viu" role="tabpanel">
									<div class="tab-single">
										<div class="row">
											<?php
											$data =  mysqli_query($conn, "SELECT * FROM data_produk WHERE nama_p='Viu'");
											while ($tampil = mysqli_fetch_array($data)) {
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
																		<button name="pesan" class="form-control" style="border-radius: 30px;">Pesan</button>
																</div>
															</div>
														</div>
														<div class="product-content">
															<h3><a><?= $tampil['nama_p'] ?></a></h3>
															<?php if ($d == 0) { ?>
																<input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
																<span>Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
															<?php } else { ?>
																<div class="product-price">
																	<input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
																	<span class="old">Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
																	<br>
																	<span><b>Rp. <?= number_format($hasil_diskon) ?>,-</b></span>
																</div>
															<?php } ?>
															</form>
														</div>
													</div>
												</div>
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
										</div>
									</div>
								</div>
								<!--/ End Single Tab -->
								<!-- Start Single Tab -->
								<div class="tab-pane fade show " id="disney" role="tabpanel">
									<div class="tab-single">
										<div class="row">
											<?php
											$data =  mysqli_query($conn, "SELECT * FROM data_produk WHERE nama_p='Disney Hostar +'");
											while ($tampil = mysqli_fetch_array($data)) {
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
																		<button name="pesan" class="form-control" style="border-radius: 30px;">Pesan</button>
																</div>
															</div>
														</div>
														<div class="product-content">
															<h3><a><?= $tampil['nama_p'] ?></a></h3>
															<?php if ($d == 0) { ?>
																<input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
																<span>Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
															<?php } else { ?>
																<div class="product-price">
																	<input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
																	<span class="old">Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
																	<br>
																	<span><b>Rp. <?= number_format($hasil_diskon) ?>,-</b></span>
																</div>
															<?php } ?>
															</form>
														</div>
													</div>
												</div>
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
										</div>
									</div>
								</div>
								<div class="tab-pane fade show " id="prime" role="tabpanel">
									<div class="tab-single">
										<div class="row">
											<?php
											$data =  mysqli_query($conn, "SELECT * FROM data_produk WHERE nama_p='Prime Vidio'");
											while ($tampil = mysqli_fetch_array($data)) {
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
																		<button name="pesan" class="form-control" style="border-radius: 30px;">Pesan</button>
																</div>
															</div>
														</div>
														<div class="product-content">
															<h3><a><?= $tampil['nama_p'] ?></a></h3>
															<?php if ($d == 0) { ?>
																<input type="hidden" name="harga_paket" value="Rp.<?= number_format($tampil['harga_paket']) ?>,-">
																<span>Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
															<?php } else { ?>
																<div class="product-price">
																	<input type="hidden" name="harga_paket" value="Rp.<?= number_format($hasil_diskon) ?>,-">
																	<span class="old">Rp. <?= number_format($tampil['harga_paket']) ?>,-</span>
																	<br>
																	<span><b>Rp. <?= number_format($hasil_diskon) ?>,-</b></span>
																</div>
															<?php } ?>
															</form>
														</div>
													</div>
												</div>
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
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="product-area most-popular section" data-target="rekomen_film" id="rekomen_film">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title">
							<h2>Rekomendasi Tontonan Hari Ini</h2>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						<div class="owl-carousel popular-slider">
							<div class="single-product">
								<div class="product-img">
									<a>
										<img class="default-img" style="width: 480px;height: 286px;" src="../web_images/barbie.jpg" alt="#">
										<img class="hover-img" style="width: 480px;height: 286px;" src="../web_images/barbie.jpg" alt="#">
									</a>
								</div>
								<div class="product-content">
									<b>
										<h3 style="text-align:center;color:#19df2f"><a>BARBIE
											</a></h3>
									</b>
									<div class="product-price">
										<!-- <span class="old">$60.00</span> -->
										<span>Berkisah tentang kehidupan para Barbie yang memiliki karakter berbeda-beda. Semua perempuan dipanggil Barbie dan laki-laki dipanggil Ken, tetapi mereka dapat saling mengenal. Tinggal di Barbie Land berarti menjadi makhluk sempurna di tempat yang sempurna. Sampai akhirnya ada sebuah krisis eksistensi yang membuat Barbie (Margot Robbie) dan Ken (Ryan Gosling) bertualang ke dunia nyata.</span>
									</div>
								</div>
								<span><b>Rating :</b> <i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-half"></i></span>
							</div>
							<!-- End Single Product -->
							<!-- Start Single Product -->
							<div class="single-product">
								<div class="product-img">
									<a>
										<img class="default-img" style="width: 480px;height: 286px;" src="../web_images/doraemon.jpg" alt="#">
										<img class="hover-img" style="width: 480px;height: 286px;" src="../web_images/doraemon.jpg" alt="#">
									</a>

								</div>
								<div class="product-content">
									<h3 style="text-align: center;color:#19df2f"><a>DORAEMON THE MOVIE: NOBITA'S SKY UTOPIA
										</a></h3>
									<div class="product-price">
										<span>Kali ini Nobita, Doraemon, dan teman-teman lainnya memulai petualangan untuk mencari Utopia yang legendaris seperti Atlantis atau Istana Naga di bawah laut yang telah diimpikan orang sejak zaman kuno. Dengan bantuan kapal penjelajah waktu, mereka menemukan Paradapia, peradaban pulau terapung tempat semua orang hidup bahagia dan segalanya sempurna.</span>
									</div>
								</div>
								<div class="product-price">
									<span><b>Rating :</b> <i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-half"></i></span>
								</div>
							</div>
							<div class="single-product">
								<div class="product-img">
									<a>
										<img class="default-img" style="width: 480px;height: 286px;" src="../web_images/conan.jpg" alt="#">
										<img class="hover-img" style="width: 480px;height: 286px;" src="../web_images/conan.jpg" alt="#">
										<span class="new">New</span>
									</a>
								</div>
								<div class="product-content">
									<h3 style="text-align: center;color:#19df2f"><a>DETECTIVE CONAN THE MOVIE: BLACK IRON SUBMARINE
										</a></h3>
									<div class="product-price">
										<span>Insinyur dari seluruh dunia telah berkumpul di laut dekat pulau Hachijo-jima, Tokyo untuk operasi skala penuh "Pacific Buoy". Sebuah fasilitas lepas pantai untuk menghubungkan kamera keamanan yang dimiliki oleh pasukan polisi di seluruh dunia. Pengujian teknologi baru yang menggunakan sistem pengenalan wajah.
											Sementara itu Conan dan Detektif Boys mengunjungi Hachijo-jima.</span>
									</div>
								</div>
								<div class="product-price">
									<span><b>Rating :</b> <i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-half"></i></span>
								</div>
							</div>
							<div class="single-product">
								<div class="product-img">
									<a>
										<img class="default-img" style="width: 480px;height: 286px;" src="../web_images/drakor.jpg" alt="#">
										<img class="hover-img" style="width: 480px;height: 286px;" src="../web_images/drakor.jpg" alt="#">
									</a>
								</div>
								<div class="product-content">
									<h3 style="text-align: center;color:#19df2f"><a>Fireworks of My Heart
										</a></h3>
									<div class="product-price">
										<span>Kisah cinta Xu Qin, seorang dokter UGD wanita yang dipisahkan oleh kesalahpahaman dan kecurigaan, dan Song Yan, seorang petugas pemadam kebakaran, yang bersatu kembali setelah sepuluh tahun berpisah. Mereka pikir mereka bisa melupakan satu sama lain dan memulai hidup mereka kembali, tetapi angin kehidupan menyapu mereka bertemu karena dipersatukan pekerjaan.</span>
									</div>
								</div>
								<div class="product-price">
									<span><b>Rating :</b> <i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-fill"></i><i style="color: gold;" class="bi bi-star-half"></i></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<footer class="footer">
			<div class="footer-top section">
				<div class="container">
					<div class="row">
						<div class="col-lg-5 col-md-6 col-12">
							<div class="single-footer about">
								<div class="logo">
									<a href="index.html"><img src="../web_images/logo Fiorentina.png" alt="#"></a>
								</div>
								<p class="text">proyek ini adalah mengembangkan sebuah situs web yang bertujuan untuk menjual paket aplikasi streaming dan memfasilitasi pembayaran menggunakan e-money. Situs web ini akan menyediakan layanan kepada pengguna yang ingin membeli paket aplikasi streaming seperti Netflix, Disney+, Hulu, atau platform streaming lainnya.
								</p>
								<p class="call">Hubungi<span><a href="#">+6287788371414</a></span></p>
							</div>
						</div>
						<div class="col-lg-4 col-md-12 col-12">
							<div class="single-footer links">
								<h3 style="color: #19df2f;">Team Fiorentina</h3>
								<ul>
									<br>
									<li><a href="#">Muhammad Ridho Sayyidina (Database Create)</a></li>
									<li><a href="#">Muhammad Avin Maulana (Programmer)</a></li>
									<li><a href="#">Muhamad Fajar Al Muslih (Bug Hunter)</a></li>
									<li><a href="#">Muhammad Nafal Ramadhan (Reseach & Content Writer)</a></li>
									<li><a href="#">Moh Son (Desain Interface)</a></li>
									<li><a href="#">Adila Hikmatiar Muchsin (Bug Hunter)</a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="copyright">
				<div class="container">
					<div class="inner">
						<div class="row">
							<div class="col-lg-6 col-12">
								<div class="left">
									<p>Copyright © 2023 <a href="#" target="_blank">Fiorentina</a> - All Rights Reserved.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</footer>
		<!-- /End Footer Area -->
		<script>
			function search() {
				$(document).ready(function() {
					$("#live_search2").keyup(function() {
						var l_search = $(this).val();
						if (l_search != "") {
							$.ajax({
								url: "searchresult.php",
								method: "POST",
								data: {
									l_search: l_search
								},
								success: function(data) {
									$("#searchresult").html(data);
									$("#searchresult").css("display", "block");
								}
							});
						} else {
							$("#searchresult").css("display", "none");
						}
					});
				});
			}
		</script>
		<script>
			function search3() {
				$(document).ready(function() {
					$("#live_search3").keyup(function() {
						var l_search = $(this).val();
						if (l_search != "") {
							$.ajax({
								url: "searchresult.php",
								method: "POST",
								data: {
									l_search: l_search
								},
								success: function(data) {
									$("#searchresult").html(data);
									$("#searchresult").css("display", "block");
								}
							});
						} else {
							$("#searchresult").css("display", "none");
						}
					});
				});
			}
		</script>
		<!-- Jquery -->
		<script src="js/jquery.min.js"></script>
		<script src="js/jquery-migrate-3.0.0.js"></script>
		<script src="js/jquery-ui.min.js"></script>
		<!-- Popper JS -->
		<script src="js/popper.min.js"></script>
		<!-- Bootstrap JS -->
		<script src="js/bootstrap.min.js"></script>
		<!-- Color JS -->
		<script src="js/colors.js"></script>
		<!-- Slicknav JS -->
		<script src="js/slicknav.min.js"></script>
		<!-- Owl Carousel JS -->
		<script src="js/owl-carousel.js"></script>
		<!-- Magnific Popup JS -->
		<script src="js/magnific-popup.js"></script>
		<!-- Waypoints JS -->
		<script src="js/waypoints.min.js"></script>
		<!-- Countdown JS -->
		<script src="js/finalcountdown.min.js"></script>
		<!-- Nice Select JS -->
		<script src="js/nicesellect.js"></script>
		<!-- Flex Slider JS -->
		<script src="js/flex-slider.js"></script>
		<!-- ScrollUp JS -->
		<script src="js/scrollup.js"></script>
		<!-- Onepage Nav JS -->
		<script src="js/onepage-nav.min.js"></script>
		<!-- Easing JS -->
		<script src="js/easing.js"></script>
		<!-- Active JS -->
		<script src="js/active.js"></script>
		<script src="https://cdn.lordicon.com/bhenfmcm.js"></script>
</body>

</html>