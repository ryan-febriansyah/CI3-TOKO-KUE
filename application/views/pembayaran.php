<div class="container">
	<div class="row">
		<div class="col-md-1"></div>
		<div class="col-md-8">
			<div class="btn btn-success btn-sm">
				<?php $total = 0;
				if ($keranjang = $this->cart->contents()) {
					foreach ($keranjang as $item) {
						$total = $total + $item['subtotal'];
					}
					echo "Total Yang Harus Dibayar: Rp. " . number_format($total, 0, ',', '.');
				}
				?>
			</div><br><br>

			<h3>MASUKAN ALAMAT PENGIRIMAN DAN PEMBAYARAN</h3>
			<form action="<?= base_url('Dashboard_user/pembayaran'); ?>" method="post">
				<div class="form-group">
					<label for="">Nama Lengkap</label>
					<input type="text" name="nama" class="form-control" value="<?= set_value('nama'); ?>">
					<?= form_error('nama', '<div class="text-danger small ml-3 mt-2">', '</div>') ?>
				</div>
				<div class="form-group">
					<label for="">No Telepon</label>
					<input type="text" name="notelp" class="form-control" value="<?= set_value('notelp'); ?>">
					<?= form_error('notelp', '<div class="text-danger small ml-3 mt-2">', '</div>') ?>
				</div>
				<div class="form-group">
					<label for="">Alamat</label>
					<input type="text" name="alamat" class="form-control" value="<?= set_value('alamat'); ?>"></input>
					<?= form_error('alamat', '<div class="text-danger small ml-3 mt-2">', '</div>') ?>
				</div><br>
				<div class="form-group">
					<label for="">Pengiriman</label>
					<select name="pengiriman" class="form-control">
						<option value="">Pilih Pengiriman</option>
						<option value="Gojek">Gojek</option>
						<option value="Gojek">Grab</option>
						<option value="JNE">JNE</option>
						<option value="J&T">J&T</option>
					</select><br><br>
					<div class="form-group">
						<label for="">Pembayaran</label>
						<select name="pembayaran" class="form-control">
							<option value="">Pilih Pembayaran</option>
							<option value="BNI-XXXXXXXX">BNI-XXXXXXXX</option>
							<option value="BCA-XXXXXXXX">BCA-XXXXXXXX</option>
							<option value="MANDIRI-XXXXXXXX">MANDIRI-XXXXXXXX</option>
							<option value="COD">COD</option>
						</select><br><br>

						<button type="submit" class="btn btn-primary">Pesan</button>
					</div>
			</form>
		</div>
		<div class="col-md-2"></div>
	</div>
</div>