<div class="container-fluid">
  <h3>Invoice Pesanan Kue</h3>

  <table class="table table-bordered table-striped table-hover">
    <tr>
      <th>Id Invoice</th>
      <th>Nama Pemesan</th>
      <th>Alamat Pengiriman</th>
      <th>No Telepon</th>
      <th>Pengiriman</th>
      <th>Pembayaran</th>
      <th>Tanggal Pemesanan</th>
      <th>Batas Pembayaran</th>
      <th>Dikirim Pada</th>

      <th colspan="2" style="text-align: center;">Aksi</th>
    </tr>

    <?php foreach ($invoice as $inv) : ?>
      <tr>
        <td><?= $inv->id ?></td>
        <td><?= $inv->nama ?></td>
        <td><?= $inv->alamat ?></td>
        <td><?= $inv->no_telp ?></td>
        <td><?= $inv->pengiriman ?></td>
        <td><?= $inv->pembayaran ?></td>
        <td><?= $inv->tgl_pesan ?></td>
        <td><?= $inv->batas_bayar ?></td>
        <td><?= $inv->batas_kirim ?></td>

        <td>
          <?= anchor('admin/Invoice/detail/' . $inv->id, '<div class="btn btn-sm btn-info">Detail</div>') ?>
        </td>
        <td><?= anchor('admin/Invoice/delete_item/' . $inv->id, '<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>