<?php
/**
 * @var array $packages
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Master Paket & Tarif Sewa</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalPkg">+ Tambah Paket</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>Nama Paket</th><th>Konsol</th><th>Durasi</th><th>Harga Paket</th><th>Denda / Jam</th></tr></thead>
      <tbody>
        <?php foreach ($packages as $p): ?>
        <tr>
          <td><strong><?= $p['nama_paket'] ?></strong></td>
          <td><?= $p['tipe_konsol'] ?></td>
          <td><?= $p['durasi_jam'] ?> Jam</td>
          <td><?= format_rupiah($p['harga']) ?></td>
          <td><?= format_rupiah($p['denda_per_jam']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalPkg"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('packages/store') ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Paket Tarif</h5></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Paket</label><input type="text" name="nama_paket" class="form-control" required></div>
      <div class="form-group"><label>Tipe Konsol</label><select name="tipe_konsol" class="form-control"><option>PS3</option><option>PS4</option><option>PS5</option><option>Semua</option></select></div>
      <div class="form-group"><label>Durasi (Jam)</label><input type="number" name="durasi_jam" class="form-control" required></div>
      <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" class="form-control" required></div>
      <div class="form-group"><label>Denda per Jam (Rp)</label><input type="number" name="denda_per_jam" class="form-control" required></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
