<?php
/**
 * @var array $kpi
 * @var array $active_list
 * @var array $console_util
 */
?>
<div class="row">
  <div class="col-xl-3 col-md-6">
    <div class="card card-stats"><div class="card-body">
      <div class="row"><div class="col"><h5 class="card-title text-uppercase text-muted mb-0">Pendapatan Hari Ini</h5>
      <span class="h2 font-weight-bold mb-0"><?= format_rupiah($kpi['rev_today']) ?></span></div></div>
    </div></div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="card card-stats"><div class="card-body">
      <div class="row"><div class="col"><h5 class="card-title text-uppercase text-muted mb-0">Pendapatan Bulan Ini</h5>
      <span class="h2 font-weight-bold mb-0"><?= format_rupiah($kpi['rev_month']) ?></span></div></div>
    </div></div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="card card-stats"><div class="card-body">
      <div class="row"><div class="col"><h5 class="card-title text-uppercase text-muted mb-0">Sedang Bermain</h5>
      <span class="h2 font-weight-bold mb-0"><?= (int)$kpi['active_rentals'] ?> Unit</span></div></div>
    </div></div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="card card-stats"><div class="card-body">
      <div class="row"><div class="col"><h5 class="card-title text-uppercase text-muted mb-0">Unit Tersedia</h5>
      <span class="h2 font-weight-bold mb-0"><?= (int)$kpi['available_units'] ?> / <?= (int)$kpi['total_units'] ?></span></div></div>
    </div></div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-xl-8">
    <div class="card">
      <div class="card-header"><h3 class="mb-0">Transaksi Sedang Berjalan</h3></div>
      <div class="table-responsive">
        <table class="table align-items-center table-flush">
          <thead class="thead-light"><tr><th>Kode</th><th>Unit</th><th>Pelanggan</th><th>Estimasi Selesai</th><th>Total</th></tr></thead>
          <tbody>
            <?php foreach ($active_list as $r): ?>
            <tr>
              <td><?= html_escape($r['kode_transaksi']) ?></td>
              <td><span class="badge badge-info"><?= html_escape($r['kode_unit']) ?></span></td>
              <td><?= html_escape($r['nama_pelanggan']) ?></td>
              <td><?= date('H:i', strtotime($r['waktu_selesai_estimasi'])) ?> WITA</td>
              <td><?= format_rupiah($r['total_bayar']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card">
      <div class="card-header"><h3 class="mb-0">Performa per Tipe Konsol</h3></div>
      <div class="card-body">
        <?php foreach ($console_util as $c): ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <strong><?= html_escape($c['tipe_konsol']) ?></strong>
            <span><?= $c['jumlah_sewa'] ?>x Sewa (<?= format_rupiah($c['pendapatan']) ?>)</span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
