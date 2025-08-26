<div class="container-fluid">
  <table class="table table-bordered table-striped text-center">
    <h3>PESANANMU</h3>
    <tr>
      <th>No</th>
      <th>Nama Kue</th>
      <th>Jumlah</th>
      <th>Harga</th>
      <th>Sub Total</th>
    </tr>

    <?php $no = 1;
    foreach ($this->cart->contents() as $items) : ?>

      <tr>
        <td><?= $no++ ?></td>
        <td><?= $items['name'] ?></td>
        <td><?= $items['qty'] ?></td>
        <td>Rp. <?= number_format($items['price'], 0, ',', '.') ?></td>
        <td>Rp. <?= number_format($items['subtotal'], 0, ',', '.') ?></td>
        <td><a href="<?= base_url() . 'Dashboard_user/hapus_item/' . $items['rowid']; ?>"><button class="btn btn sm btn-danger"><i class="fa fa-trash"></i></button></a></td>
      </tr>
    <?php endforeach; ?>

    <tr>
      <td colspan="4"></td>
      <td>Rp.
        <?= number_format($this->cart->total(), 0, ',', '.') ?>
      </td>
    </tr>
  </table>

  <div align="right">
    <a href="<?= base_url('Welcome/index') ?>"><button class="btn btn-sm btn-primary">Lanjut Belanja</button></a>
    <a href="<?= base_url('Dashboard_user/pembayaran') ?>"><button class="btn btn-sm btn-success">Lanjut Bayar</button></a>
    <a href="<?= base_url('Dashboard_user/hapus_keranjang') ?>"><button class="btn btn-sm btn-danger">Hapus Produk</button></a>
  </div>
</div>