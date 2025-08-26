<div class="container-fluid">
  <button class="btn btn-sm btn-primary mb-3" data-toggle="modal" data-target="#tambahproduk"><i class="fas fa-plus fa-sm"></i>
    Tambah Produk
  </button>
  <table class="table table-bordered text-center">
    <tr>
      <th>NO</th>
      <th>NAMA PRODUK</th>
      <th>HARGA</th>
      <th>STOK</th>
      <th colspan="3">AKSI</th>
    </tr>
    <?php $no = 1;
    foreach ($produk as $pdk) : ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $pdk->nama_brg; ?></td>
        <td>Rp. <?= number_format($pdk->harga, 0, ',', '.'); ?></td>
        <td><?= $pdk->stok; ?></td>
        <td><?= anchor('admin/Dataproduk/edit/' . $pdk->id_brg, '<button class="btn btn-success btn-sm"><i class="fas fa-edit"></i></button>') ?></td>
        <td><?= anchor('admin/Dataproduk/hapus/' . $pdk->id_brg, '<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- Modal -->
<div class="modal fade" id="tambahproduk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Produk/Barang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url() . 'admin/Dataproduk/tambahproduk' ?>" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label>Nama Kue</label>
            <input type="text" name="nama_brg" class="form-control">
          </div>
          <div class="form-group">
            <label>Harga</label>
            <input type="text" name="harga" class="form-control">
          </div>
          <div class="form-group">
            <label>Stok</label>
            <input type="text" name="stok" class="form-control">
          </div>
          <div class="form-group">
            <label>Gambar</label><br>
            <input type="file" name="gambar" class="form-control">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">SIMPAN</button>
          </div>
        </form>
      </div>
    </div>
  </div>