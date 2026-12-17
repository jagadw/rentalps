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
      <thead class="thead-light"><tr><th>Kode</th><th>Pelanggan</th><th>Unit</th><th>Paket</th><th>Durasi</th><th>Estimasi Selesai</th><th>Total Bayar</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($rentals as $r): ?>
        <tr>
          <td><strong><?= html_escape($r['kode_transaksi']) ?></strong></td>
          <td><?= html_escape($r['nama_pelanggan']) ?></td>
          <td><?= html_escape($r['kode_unit']) ?></td>
          <td><?= html_escape($r['nama_paket']) ?></td>
          <td><?= (int)$r['durasi_paket_jam'] ?> Jam</td>
          <td><?= date('d/m H:i', strtotime($r['waktu_selesai_estimasi'])) ?></td>
          <td><?= format_rupiah($r['total_bayar']) ?></td>
          <td><span class="badge badge-<?= $r['status_sewa']=='Selesai'?'success':($r['status_sewa']=='Dibatalkan'?'danger':'warning') ?>"><?= html_escape($r['status_sewa']) ?></span></td>
          <td>
            <?php if ($r['status_sewa'] == 'Berjalan'): ?>
              <button type="button" class="btn btn-sm btn-outline-primary btn-extend" title="Tambah Durasi" aria-label="Tambah Durasi" data-toggle="modal" data-target="#modalExtend" data-action="<?= site_url('rentals/extend/'.$r['id']) ?>" data-kode="<?= htmlspecialchars($r['kode_transaksi'], ENT_QUOTES, 'UTF-8') ?>" data-unit="<?= htmlspecialchars($r['kode_unit'], ENT_QUOTES, 'UTF-8') ?>" data-pelanggan="<?= htmlspecialchars($r['nama_pelanggan'], ENT_QUOTES, 'UTF-8') ?>" data-estimasi="<?= date('d/m H:i', strtotime($r['waktu_selesai_estimasi'])) ?>" data-tarif="<?= round((float)$r['harga_paket'] / max(1, (int)$r['durasi_paket'])) ?>"><i class="fas fa-clock"></i></button>
              <form method="post" action="<?= site_url('rentals/checkout/'.$r['id']) ?>" class="d-inline" onsubmit="return confirm('Proses Check-out transaksi ini?')">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <button type="submit" class="btn btn-sm btn-success" title="Check-out" aria-label="Check-out"><i class="fas fa-check"></i></button>
              </form>
            <?php else: ?>
              <span class="text-muted text-xs"><?= html_escape($r['status_sewa']) ?></span>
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
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Transaksi Sewa Baru</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Pelanggan</label>
        <select name="customer_id" class="form-control" required>
          <?php foreach ($customers as $c): ?><option value="<?= (int)$c['id'] ?>"><?= html_escape($c['nama_pelanggan']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Unit PS Tersedia</label>
        <select name="unit_id" class="form-control" required>
          <?php foreach ($units as $u): ?><option value="<?= (int)$u['id'] ?>"><?= html_escape($u['kode_unit']) ?> - <?= html_escape($u['nama_unit']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Paket Tarif</label>
        <select name="package_id" class="form-control" required>
          <?php foreach ($packages as $p): ?><option value="<?= (int)$p['id'] ?>"><?= html_escape($p['nama_paket']) ?> (<?= format_rupiah($p['harga']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Metode Bayar</label>
        <select name="metode_bayar" class="form-control"><option>Tunai</option><option>QRIS</option><option>Transfer</option></select>
      </div>
      <div class="form-group"><label>Catatan</label><input type="text" name="catatan" class="form-control"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Mulai Sewa</button></div>
  </form>
</div></div></div>
<div class="modal fade" id="modalExtend"><div class="modal-dialog"><div class="modal-content">
  <form method="post" id="formExtend" action="">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Durasi Sewa</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="mb-3">
        <div class="text-xs text-muted text-uppercase">Transaksi</div>
        <strong id="extendKode"></strong>
        <div class="text-sm text-muted" id="extendInfo"></div>
      </div>
      <div class="mb-3">
        <div class="text-xs text-muted text-uppercase">Estimasi Selesai Saat Ini</div>
        <strong id="extendEstimasi"></strong>
      </div>
      <div class="form-group">
        <label>Tambah Durasi (Jam)</label>
        <input type="number" name="tambah_jam" id="extendJam" class="form-control" min="1" max="24" value="1" required>
      </div>
      <div class="d-flex justify-content-between text-sm">
        <span class="text-muted">Tarif per jam: <strong id="extendTarif"></strong></span>
        <span class="text-muted">Tambahan biaya: <strong id="extendTotal"></strong></span>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Tambah Durasi</button></div>
  </form>
</div></div></div>
