document.addEventListener('DOMContentLoaded', function () {
  var btnSidenavToggle = document.getElementById('btnSidenavToggle');
  if (btnSidenavToggle) {
    var backdrop = document.createElement('div');
    backdrop.className = 'sidenav-backdrop';
    document.body.appendChild(backdrop);

    btnSidenavToggle.addEventListener('click', function () {
      document.body.classList.toggle('nav-open');
    });

    backdrop.addEventListener('click', function () {
      document.body.classList.remove('nav-open');
    });
  }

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

  document.querySelectorAll('.btn-edit-role').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('formEditRole').action = btn.getAttribute('data-action') || '';
      document.getElementById('editRoleName').value = btn.getAttribute('data-name') || '';
      document.getElementById('editRoleDescription').value = btn.getAttribute('data-description') || '';
    });
  });

  document.querySelectorAll('.btn-edit-user').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('formEditUser').action = btn.getAttribute('data-action') || '';
      document.getElementById('editUserName').value = btn.getAttribute('data-name') || '';
      document.getElementById('editUserEmail').value = btn.getAttribute('data-email') || '';
      document.getElementById('editUserRole').value = btn.getAttribute('data-role') || '';
      document.getElementById('editUserActive').checked = btn.getAttribute('data-active') === '1';
    });
  });

  document.querySelectorAll('.btn-edit-unit').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('formEditUnit').action = btn.getAttribute('data-action') || '';
      document.getElementById('editUnitKode').value = btn.getAttribute('data-kode') || '';
      document.getElementById('editUnitNama').value = btn.getAttribute('data-nama') || '';
      document.getElementById('editUnitKonsol').value = btn.getAttribute('data-konsol') || '';
      document.getElementById('editUnitTv').value = btn.getAttribute('data-tv') || '';
      document.getElementById('editUnitStatus').value = btn.getAttribute('data-status') || '';
      document.getElementById('editUnitKeterangan').value = btn.getAttribute('data-keterangan') || '';
    });
  });

  document.querySelectorAll('.btn-edit-pkg').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('formEditPkg').action = btn.getAttribute('data-action') || '';
      document.getElementById('editPkgNama').value = btn.getAttribute('data-nama') || '';
      document.getElementById('editPkgKonsol').value = btn.getAttribute('data-konsol') || '';
      document.getElementById('editPkgDurasi').value = btn.getAttribute('data-durasi') || '';
      document.getElementById('editPkgHarga').value = btn.getAttribute('data-harga') || '';
      document.getElementById('editPkgActive').checked = btn.getAttribute('data-active') === '1';
    });
  });

  document.querySelectorAll('.btn-edit-cust').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('formEditCust').action = btn.getAttribute('data-action') || '';
      document.getElementById('editCustNama').value = btn.getAttribute('data-nama') || '';
      document.getElementById('editCustHp').value = btn.getAttribute('data-hp') || '';
      document.getElementById('editCustNik').value = btn.getAttribute('data-nik') || '';
      document.getElementById('editCustAlamat').value = btn.getAttribute('data-alamat') || '';
    });
  });
});
