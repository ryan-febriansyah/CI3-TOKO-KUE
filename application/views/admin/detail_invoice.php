<div class="container-fluid">
  <h4>Detail Pesanan <dib class="btn btn-sm btn-success">No Invoice: <?= $invoice->id ?></dib>
  </h4>

  <table class="table table-bordered table-hover table-striped">
    <tr>
      <th>No</th>
      <th>Nama Kue</th>
      <th>Jumlah Pesanan</th>
      <th>Harga Satuan</th>
      <th>Sub Total</th>
    </tr>

    <?php $total = 0;
    foreach ($pesanan as $psn) :
      $subtotal = $psn->jumlah * $psn->harga;
      $total += $subtotal;
    ?>
      <tr>
        <td><?= $psn->id_brg ?></td>
        <td><?= $psn->nama_brg ?></td>
        <td><?= $psn->jumlah ?></td>
        <td><?= number_format($psn->harga, 0, ',', '.') ?></td>
        <td><?= number_format($subtotal, 0, ',', '.') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <a href="<?= base_url('admin/Invoice/index'); ?>"><button class="btn btn-sm btn-primary">Kembali</button></a>
</div>