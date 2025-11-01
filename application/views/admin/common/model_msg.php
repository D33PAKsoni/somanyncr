
	<div class="col-lg-12">
		<?php if ($this->session->flashdata('success')) { ?>
		<div class="alert alert-success alert-dismissable">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			<?= $this->session->flashdata('success'); ?>
			<a href="#" class="alert-link"></a>
		</div>
		<?php } ?>
		<?php if ($this->session->flashdata('error')) { ?>
		<div class="alert alert-danger alert-dismissable">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			<?= $this->session->flashdata('error'); ?>
			<a href="#" class="alert-link"></a>
		</div>
		<?php } ?>
	</div>
