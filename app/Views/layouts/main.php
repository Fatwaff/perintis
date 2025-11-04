<!doctype html>
<html lang="en" class="light-theme">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="<?= base_url() ?>assets/images/survei.png" type="image/png" />
	<!--plugins-->
	<link href="<?= base_url() ?>assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
	<link href="<?= base_url() ?>assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="<?= base_url() ?>assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="<?= base_url() ?>assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />

	<!-- <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet" /> -->
	<link href="<?= base_url() ?>assets/css/flatpickr.min.css" rel="stylesheet" />

	<!-- loader-->
	<!-- <link href="<?= base_url() ?>assets/css/pace.min.css" rel="stylesheet"/>
	<script src="<?= base_url() ?>assets/js/pace.min.js"></script> -->
	<!-- Bootstrap CSS -->
	<link href="<?= base_url() ?>assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/css/bootstrap-extended.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
	<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" /> -->
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/select2.min.css" />
	<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" /> -->
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/select2-bootstrap-5-theme.min.css" />
	<link href="<?= base_url() ?>assets/css/app.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/css/icons.css" rel="stylesheet">
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/dark-theme.css" />
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/semi-dark.css" />
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/header-colors.css" />
	<script src="<?= base_url() ?>assets/js/jquery.min.js"></script>

	<title>DAMRI | Perintis V 1.0</title>
</head>

<style type="text/css">
	.loader {
		position: fixed;
		left: 0px;
		top: 0px;
		width: 100%;
		height: 100%;
		z-index: 9999;
		background: url('<?= base_url() ?>assets/images/loading2.gif') 50% 50% no-repeat rgb(249, 249, 249);
		opacity: .8;
	}

	.blockUI {
		background-color: white !important;
		border: 0 !important;
	}

	.dataTables_scrollBody>.table[role="grid"] {
		padding-bottom: 100px;
	}
</style>

<body>
	<!--wrapper-->
	<div class="wrapper">

		<!--sidebar wrapper -->
		<?= $this->include('layouts/sidebar') ?>
		<!--end sidebar wrapper -->
		<!--start header -->
		<?= $this->include('layouts/header'); ?>
		<!--end header -->

		<div class="loader"></div>
		<!--start page wrapper -->
		<?= $this->renderSection('content'); ?>
		<!--end page wrapper -->
		<!--start overlay-->
		<div class="overlay toggle-icon"></div>
		<!--end overlay-->
		<!--Start Back To Top Button-->
		<a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>

		<?= $this->include('layouts/footer'); ?>

		<?= $this->renderSection('script'); ?>

</body>

</html>