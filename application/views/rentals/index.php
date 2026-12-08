<?php
/**
 * @var array $rentals
 * @var array $customers
 * @var array $units
 * @var array $packages
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Transaksi Penyewaan PlayStation</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalRental">+ Sewa Baru (Check-in)</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>Kode</th><th>Pelanggan</th><th>Unit</th><th>Paket</th><th>Mulai</th><th>Total Bayar</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($rentals as $r): ?>
        <tr>
          <td><strong><?= $r['kode_transaksi'] ?></strong></td>
          <td><?= $r['nama_pelanggan'] ?></td>
          <td><?= $r['kode_unit'] ?></td>
          <td><?= $r['nama_paket'] ?></td>
          <td><?= date('d/m H:i', strtotime($r['waktu_mulai'])) ?></td>
          <td><?= format_rupiah($r['total_bayar']) ?></td>
          <td><span class="badge badge-<?= $r['status_sewa']=='Selesai'?'success':($r['status_sewa']=='Dibatalkan'?'danger':'warning') ?>"><?= $r['status_sewa'] ?></span></td>
          <td>
            <?php if ($r['status_sewa'] == 'Berjalan'): ?>
              <a href="<?= site_url('rentals/checkout/'.$r['id']) ?>" class="btn btn-sm btn-success" onclick="return confirm('Proses Check-out transaksi ini?')">Check-out</a>
            <?php else: ?>
              <span class="text-muted text-xs"><?= $r['status_sewa'] ?></span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalRental"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('rentals/store') ?>">
    <div class="modal-header"><h5 class="modal-title">Transaksi Sewa Baru</h5></div>
    <div class="modal-body">
      <div class="form-group"><label>Pelanggan</label>
        <select name="customer_id" class="form-control" required>
          <?php foreach ($customers as $c): ?><option value="<?= $c['id'] ?>"><?= $c['nama_pelanggan'] ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Unit PS Tersedia</label>
        <select name="unit_id" class="form-control" required>
          <?php foreach ($units as $u): ?><option value="<?= $u['id'] ?>"><?= $u['kode_unit'] ?> - <?= $u['nama_unit'] ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Paket Tarif</label>
        <select name="package_id" class="form-control" required>
          <?php foreach ($packages as $p): ?><option value="<?= $p['id'] ?>"><?= $p['nama_paket'] ?> (<?= format_rupiah($p['harga']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Metode Bayar</label>
        <select name="metode_bayar" class="form-control"><option>Tunai</option><option>QRIS</option><option>Transfer</option></select>
      </div>
      <div class="form-group"><label>Catatan</label><input type="text" name="catatan" class="form-control"></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary">Mulai Sewa</button></div>
  </form>
</div></div></div>
