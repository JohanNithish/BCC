<script src="assets/js/bootstrap.bundle.min.js"></script>
	<!--plugins-->
	<? if($Pagename !='add-post.php') { ?><script src="assets/js/jquery.min.js"></script><? } ?>
	<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
	<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
	<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
	<script src="assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
	<script src="assets/plugins/chartjs/js/Chart.min.js"></script>
	<script src="assets/plugins/chartjs/js/Chart.extension.js"></script>
	<script src="assets/js/index.js"></script>
	<!--app JS-->


	<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
	<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
	<script>
<? if($Pagename =='add-post.php') { ?>
$(".mobile-toggle-menu").on("click", function() {
$(".wrapper").addClass("toggled")
});
$(".toggle-icon").click(function() {
$(".wrapper").hasClass("toggled") ? ($(".wrapper").removeClass("toggled"), $(".sidebar-wrapper").unbind("hover")) : ($(".wrapper").addClass("toggled"), $(".sidebar-wrapper").hover(function() {
$(".wrapper").addClass("sidebar-hovered")
}, function() {
$(".wrapper").removeClass("sidebar-hovered")
}))
});
var currentLocation = window.location.href;
$(".metismenu li a").each(function () {	
if (this.href === currentLocation) {
var $parentLi = $(this).parent().addClass("mm-active");

while ($parentLi.is("li")) {
$parentLi = $parentLi.parent().closest("li").addClass("mm-active").parent().addClass("mm-show");
}
}
});$("#menu").metisMenu();
<? } ?>
		// $(document).ready(function() {
		// 	$('#example').DataTable( {
  //       "pageLength": 50 
  //   } );

		//   } );
		$(document).ready(function() {
			 $('#example').dataTable({
        "iDisplayLength": 20, 
   });
		  } );
	</script>
	<script>
		$(document).ready(function() {
			var table = $('#example2').DataTable( {
				lengthChange: false,
				pageLength: 1500,
				buttons: [ 'copy', 'excel', 'pdf', 'print']
			} );
		 
			table.buttons().container()
				.appendTo( '#example2_wrapper .col-md-6:eq(0)' );
		} );
	</script>

	<script src="assets/plugins/select2/js/select2.min.js"></script>
	<script>
		$('.single-select').select2({
			theme: 'bootstrap4',
			width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
			placeholder: $(this).data('placeholder'),
			allowClear: Boolean($(this).data('allow-clear')),
		});
		$('.multiple-select').select2({
			theme: 'bootstrap4',
			width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
			placeholder: $(this).data('placeholder'),
			allowClear: Boolean($(this).data('allow-clear')),
		});
	</script>
	
	<!--app JS-->
	<script src="assets/js/app.js"></script>