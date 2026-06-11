    <script src="/Assets/js/jquery-1.11.1.min.js"></script>
	<script src="/Assets/js/bootstrap.min.js"></script>
	<script src="/Assets/js/chart.min.js"></script>
	<script src="/Assets/js/chart-data.js"></script>
	<script src="/Assets/js/easypiechart.js"></script>
	<script src="/Assets/js/easypiechart-data.js"></script>
	<script src="/Assets/js/bootstrap-datepicker.js"></script>
	<script src="/Assets/js/bootstrap-table.js"></script>
	<script src="/Assets/js/sweetalert2.min.js"></script>
	<script>
		!function ($) {
			$(document).on("click","ul.nav li.parent > a > span.icon", function(){		  
				$(this).find('em:first').toggleClass("glyphicon-minus");	  
			}); 
			$(".sidebar span.icon").find('em:first').addClass("glyphicon-plus");
		}(window.jQuery);

		$(window).on('resize', function () {
		  if ($(window).width() > 768) $('#sidebar-collapse').collapse('show')
		})
		$(window).on('resize', function () {
		  if ($(window).width() <= 767) $('#sidebar-collapse').collapse('hide')
		})
	</script>
	<?php if ($success = session()->getFlashdata('success')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Success!", "<?= $success ?>", "success");
    });
</script>
<?php endif; ?>

<?php if ($error = session()->getFlashdata('error')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Sorry!", "<?= $error ?>", "error");
    });
</script>
<?php endif; ?>

<?php if ($warning = session()->getFlashdata('warning')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Warning!", "<?= $warning ?>", "warning");
    });
</script>
<?php endif; ?>

<?php if ($info = session()->getFlashdata('info')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Info!", "<?= $info ?>", "info");
    });
</script>
<?php endif; ?>	
</body>

</html>
