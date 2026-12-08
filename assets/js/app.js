document.addEventListener('DOMContentLoaded', function () {
  var alerts = document.querySelectorAll('.alert-dismissible');
  if (alerts.length) {
    setTimeout(function () {
      alerts.forEach(function (el) {
        el.style.transition = 'opacity 0.3s ease';
        el.style.opacity = '0';
        setTimeout(function () {
          if (el.parentNode) {
            el.parentNode.removeChild(el);
          }
        }, 300);
      });
    }, 4500);
  }

  var formExtend = document.getElementById('formExtend');
  var extendJam = document.getElementById('extendJam');
  var extendTarif = document.getElementById('extendTarif');
  var extendTotal = document.getElementById('extendTotal');
  var currentTarif = 0;

  function formatRupiah(angka) {
    return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
  }

  function updateExtendTotal() {
    if (!extendJam || !extendTotal) {
      return;
    }
    var jam = parseInt(extendJam.value, 10) || 0;
    extendTotal.textContent = formatRupiah(jam * currentTarif);
  }

  if (formExtend && extendJam) {
    document.querySelectorAll('.btn-extend').forEach(function (btn) {
      btn.addEventListener('click', function () {
        formExtend.action = btn.getAttribute('data-action') || '';
        document.getElementById('extendKode').textContent = btn.getAttribute('data-kode') || '';
        document.getElementById('extendInfo').textContent = (btn.getAttribute('data-unit') || '') + ' - ' + (btn.getAttribute('data-pelanggan') || '');
        document.getElementById('extendEstimasi').textContent = (btn.getAttribute('data-estimasi') || '') + ' WITA';
        currentTarif = parseFloat(btn.getAttribute('data-tarif')) || 0;
        extendTarif.textContent = formatRupiah(currentTarif);
        extendJam.value = 1;
        updateExtendTotal();
      });
    });

    extendJam.addEventListener('input', updateExtendTotal);
  }
});
