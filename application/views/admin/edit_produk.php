<div class="container-fluid">
  <h3><i class="fas fa-edit">EDIT PRODUK</i></h3>

  <?php foreach ($produk as $pdk) : ?>
    <form method="post" action="<?= base_url() . 'admin/Dataproduk/update' ?>">
      <div class="form-group">
        <input type="hidden" name="id_brg" class="form-control" value="<?= $pdk->id_brg; ?>" readonly>
      </div>
      <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" name="nama_brg" class="form-control" value="<?= $pdk->nama_brg; ?>">
      </div>
      <div class="form-group">
        <label>Harga</label>
        <input type="text" name="harga" class="form-control" value="<?= $pdk->harga; ?>">
      </div>
      <div class="form-group">
        <label>Stok</label>
        <input type="text" name="stok" class="form-control" value="<?= $pdk->stok; ?>">
      </div>

      <button type="submit" class="btn btn-info p-3">UBAH</button>
      <a href="<?= base_url('admin/Dataproduk'); ?>" class="btn btn-danger p-3">BATAL</a>
    </form>

  <?php endforeach; ?>

</div>