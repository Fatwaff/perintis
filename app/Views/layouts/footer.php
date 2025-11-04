		<!--End Back To Top Button-->
		<footer class="page-footer">
			<p class="mb-0">Copyright © 2025. All right reserved.</p>
		</footer>
		</div>
		<!--end wrapper-->




		<!-- Bootstrap JS -->
		<script src="<?= base_url() ?>assets/js/bootstrap.bundle.min.js"></script>
		<!--plugins-->

		<script src="<?= base_url() ?>assets/plugins/simplebar/js/simplebar.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/metismenu/js/metisMenu.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
		<script src="<?= base_url() ?>assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
		<script src="<?= base_url() ?>assets/plugins/chartjs/js/chart.js"></script>
		<script src="<?= base_url() ?>assets/plugins/sparkline-charts/jquery.sparkline.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/jquery-knob/excanvas.js"></script>
		<script src="<?= base_url() ?>assets/plugins/jquery-knob/jquery.knob.js"></script>
		<script src="<?= base_url() ?>assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/sweet-alert/sweet-alert.js"></script>
		<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
		<script src="<?= base_url() ?>assets/plugins/select2/js/select2-custom.js"></script>
		<script src="<?= base_url() ?>assets/plugins/ckeditor/ckeditor.js"></script>
		<script src="<?= base_url() ?>assets/plugins/block-ui/jquery.blockUI.min.js"></script>

		<!-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> -->
		<script src="<?= base_url() ?>assets/js/flatpickr.min.js"></script>
		<script src="<?= base_url() ?>assets/js/select2.min.js"></script>

		<script>
			$(function() {
				$(".knob").knob();
			});
		</script>
		<!-- <script src="<?= base_url() ?>assets/js/index.js"></script> -->
		<!--app JS-->
		<script src="<?= base_url() ?>assets/js/app.js"></script>
		<script>
			new PerfectScrollbar(".app-container")
		</script>

		<script>
			// 	$( '.select2' ).select2( {
			//     theme: "bootstrap-5",
			//     // width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
			//     // placeholder: $( this ).data( 'placeholder' ),
			// 	dropdownParent: $('#addModal').parent()
			// } );

			$('.select2').each(function() {
				$(this).select2({
					theme: 'bootstrap-5',
					dropdownParent: $(this).parent(),
				});
			});


			const rupiah = (number) => {
				// Convert number to string and split into integer and decimal parts
				let [integerPart, decimalPart] = Math.abs(number).toFixed(0).split(".");

				// Add thousands separator to integer part
				integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

				// Add currency symbol
				let result = integerPart;

				// Add decimal part if exists
				if (decimalPart) {
					result += "," + decimalPart;
				}

				// Add minus sign if number is negative
				if (number < 0) {
					result = result.replace("Rp ", "Rp -");
				}

				return result;
			}

			const showAlert = (message, icon = "success") => {
				Swal.fire({
					title: icon === "success" ? "Berhasil!" : "Gagal!",
					text: message,
					icon: icon
				});
			}

			const showLoading = () => {
				$.blockUI({
					message: '<div class="spinner-grow text-primary" role="status"> <span class="visually-hidden">Loading...</span></div>',
				});
			}

			const hideLoading = () => {
				$.unblockUI();
			}

			$(function() {
				$('[data-bs-toggle="popover"]').popover();
				$('[data-bs-toggle="tooltip"]').tooltip();
			})

			$('.loader').hide();
		</script>