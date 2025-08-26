<div class="container-fluid">
  <div class="row">

    <?php foreach ($produk as $pdk) : ?>
      <div class="card m-2 align-items-center" style="width: 16rem;">
        <img src="<?= base_url() . '/uploads/' . $pdk->gambar; ?>" class="card-img-top">
        <div class="card-body text-center m-auto" style="width: 80%;">
          <h5 class="card-title text-dark fs-4 fw-medium"><?= $pdk->nama_brg; ?></h5>
          <p class="card-text text-dark fs-6 fst-normal text-center">Rp. <?= number_format($pdk->harga, 0, ',', '.'); ?></p>
          <?= anchor('Dashboard_user/tambah_keranjang/' . $pdk->id_brg, '<div class="btn btn-sm btn-warning">Tambah Ke Keranjang</div>') ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>