<?php
/**
 * @var string $start_date
 * @var string $end_date
 * @var array $rentals
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="mb-0">Laporan Keuangan & Transaksi UMKM</h3>
    <a href="<?= site_url('reports/export_csv?start_date='.$start_date.'&end_date='.$end_date) ?>" class="btn btn-sm btn-success">Ekspor CSV</a>
  </div>
  <div class="card-body">
    <form method="get" class="form-inline mb-4">
      <input type="date" name="start_date" value="<?= $start_date ?>" class="form-control mr-2">
      <input type="date" name="end_date" value="<?= $end_date ?>" class="form-control mr-2">
      <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    <div class="table-responsive">
      <table class="table align-items-center table-flush">
        <thead class="thead-light"><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Unit</th><th>Harga Paket</th><th>Denda</th><th>Total Bayar</th><th>Status</th></tr></thead>
        <tbody>
          <?php $grand = 0; foreach ($rentals as $r): if ($r['status_sewa']!='Dibatalkan') $grand += $r['total_bayar']; ?>
          <tr>
            <td><?= $r['kode_transaksi'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['waktu_mulai'])) ?></td>
            <td><?= $r['nama_pelanggan'] ?></td>
            <td><?= $r['kode_unit'] ?></td>
            <td><?= format_rupiah($r['total_harga_paket']) ?></td>
            <td><?= format_rupiah($r['total_denda']) ?></td>
            <td><strong><?= format_rupiah($r['total_bayar']) ?></strong></td>
            <td><?= $r['status_sewa'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th colspan="6" class="text-right">Total Pendapatan Periode:</th><th colspan="2"><?= format_rupiah($grand) ?></th></tr></tfoot>
      </table>
    </div>
  </div>
</div>
