/**
 * SIPERLAB - Frontend Interaction, Dynamic Validation & Custom Confirmation Dialogs
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Inisialisasi Tooltip Bootstrap jika ada
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // 2. Dynamic Reactive Form Validation:
    // Nonaktifkan tombol submit jika kolom berstatus required masih kosong, dan aktifkan jika sudah terisi.
    window.evaluateFormValidity = function (form) {
        if (!form) return;
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!submitBtn) return;

        const requiredFields = form.querySelectorAll('input[required], select[required], textarea[required]');
        if (requiredFields.length === 0) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('disabled');
            return;
        }

        let allFilled = true;
        requiredFields.forEach(function (field) {
            if (field.type === 'checkbox' || field.type === 'radio') {
                const group = form.querySelectorAll(`input[name="${field.name}"]`);
                let anyChecked = false;
                group.forEach(g => { if (g.checked) anyChecked = true; });
                if (!anyChecked) allFilled = false;
            } else {
                if (!field.value || field.value.trim() === '') {
                    allFilled = false;
                }
            }
        });

        submitBtn.disabled = !allFilled;
        if (!allFilled) {
            submitBtn.classList.add('disabled');
        } else {
            submitBtn.classList.remove('disabled');
        }
    };

    function setupReactiveFormValidation() {
        document.querySelectorAll('form').forEach(function (form) {
            // Abaikan form filter GET
            if (form.method && form.method.toLowerCase() === 'get') return;

            const allInputs = form.querySelectorAll('input, select, textarea');
            allInputs.forEach(function (field) {
                field.addEventListener('input', () => window.evaluateFormValidity(form));
                field.addEventListener('change', () => window.evaluateFormValidity(form));
                field.addEventListener('keyup', () => window.evaluateFormValidity(form));
            });

            // Jalankan pengecekan awal saat halaman selesai dimuat
            window.evaluateFormValidity(form);
        });

        // Re-evaluasi form saat modal Bootstrap dibuka
        document.querySelectorAll('.modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () {
                const form = modal.querySelector('form');
                if (form) window.evaluateFormValidity(form);
            });
        });
    }

    setupReactiveFormValidation();

    // 3. Helper Pengisian Akun Demo Cepat (1-Click Fill) pada Halaman Login
    window.fillLogin = function (identity, pass) {
        const idInput = document.getElementById('identity');
        const passInput = document.getElementById('password');
        if (idInput && passInput) {
            idInput.value = identity;
            passInput.value = pass;
            // Picu event input agar tombol submit langsung otomatis aktif (enabled)
            idInput.dispatchEvent(new Event('input', { bubbles: true }));
            passInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
    };

    // 4. Toggle Show / Hide Password
    document.querySelectorAll('.btn-toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) {
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    }
                } else {
                    input.type = 'password';
                    if (icon) {
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                }
            }
        });
    });

    // 5. Validasi & Pengecekan Jadwal Form Peminjaman Ruangan
    const formPinjam = document.getElementById('formPeminjamanRuangan');
    if (formPinjam) {
        const inputTanggal = document.getElementById('tanggal_pinjam');
        const inputJamMulai = document.getElementById('jam_mulai');
        const inputJamSelesai = document.getElementById('jam_selesai');
        const selectRuangan = document.getElementById('ruangan_id');
        const boxJadwalTerpakai = document.getElementById('boxJadwalTerpakai');
        const listJadwalTerpakai = document.getElementById('listJadwalTerpakai');

        // Set minimal tanggal hari ini
        const today = new Date().toISOString().split('T')[0];
        if (inputTanggal) {
            inputTanggal.setAttribute('min', today);
        }

        // Helper pembaruan live preview ringkasan
        function updateSummaryPreview() {
            const previewRuangan = document.getElementById('previewRuangan');
            const previewTanggal = document.getElementById('previewTanggal');
            const previewWaktu = document.getElementById('previewWaktu');
            const previewPeserta = document.getElementById('previewPeserta');
            const inputPeserta = document.getElementById('jumlah_peserta');

            if (previewRuangan && selectRuangan) {
                const opt = selectRuangan.options[selectRuangan.selectedIndex];
                previewRuangan.textContent = (opt && opt.value) ? opt.text : 'Belum dipilih';
            }
            if (previewTanggal && inputTanggal && inputTanggal.value) {
                previewTanggal.textContent = inputTanggal.value;
            }
            if (previewWaktu && inputJamMulai && inputJamSelesai) {
                previewWaktu.textContent = `${inputJamMulai.value || '--:--'} - ${inputJamSelesai.value || '--:--'} WIB`;
            }
            if (previewPeserta && inputPeserta) {
                previewPeserta.textContent = `${inputPeserta.value || 0} Orang`;
            }
        }

        // Fungsi fetch jadwal terpakai via AJAX
        function cekJadwalTerpakai() {
            updateSummaryPreview();
            if (!selectRuangan || !inputTanggal) return;

            const ruanganId = selectRuangan.value;
            const tanggal = inputTanggal.value;

            if (ruanganId && tanggal) {
                fetch(`index.php?page=ajax-jadwal&ruangan_id=${ruanganId}&tanggal=${tanggal}`)
                    .then(response => response.json())
                    .then(data => {
                        if (boxJadwalTerpakai && listJadwalTerpakai) {
                            listJadwalTerpakai.innerHTML = '';
                            if (data.length > 0) {
                                boxJadwalTerpakai.classList.remove('d-none');
                                data.forEach(item => {
                                    const li = document.createElement('div');
                                    li.className = 'schedule-slot';
                                    const badgeStatus = item.status === 'Disetujui' ? 
                                        '<span class="badge badge-status-disetujui ms-1">Disetujui</span>' : 
                                        '<span class="badge badge-status-menunggu ms-1">Menunggu</span>';
                                    li.innerHTML = `<strong><i class="bi bi-clock me-1 text-primary"></i>${item.jam_mulai.substring(0, 5)} - ${item.jam_selesai.substring(0, 5)} WIB</strong>: 
                                                    ${item.keperluan} <em class="text-muted">(${item.nama_lengkap} - ${item.prodi_unit})</em> ${badgeStatus}`;
                                    listJadwalTerpakai.appendChild(li);
                                });
                            } else {
                                boxJadwalTerpakai.classList.remove('d-none');
                                listJadwalTerpakai.innerHTML = '<div class="text-success small"><i class="bi bi-check-circle me-1"></i>Belum ada jadwal peminjaman pada tanggal ini. Ruangan bebas dipinjam!</div>';
                            }
                        }
                    })
                    .catch(err => console.error("Error fetching schedule:", err));
            }
        }

        if (selectRuangan) selectRuangan.addEventListener('change', cekJadwalTerpakai);
        if (inputTanggal) inputTanggal.addEventListener('change', cekJadwalTerpakai);
        if (inputJamMulai) inputJamMulai.addEventListener('input', updateSummaryPreview);
        if (inputJamSelesai) inputJamSelesai.addEventListener('input', updateSummaryPreview);
        const inputPesertaEl = document.getElementById('jumlah_peserta');
        if (inputPesertaEl) inputPesertaEl.addEventListener('input', updateSummaryPreview);

        updateSummaryPreview();

        if (selectRuangan && selectRuangan.value && inputTanggal && inputTanggal.value) {
            cekJadwalTerpakai();
        }

        // Validasi jam submit dengan SweetAlert2 (bukan alert bawaan browser)
        formPinjam.addEventListener('submit', function (e) {
            const mulai = inputJamMulai.value;
            const selesai = inputJamSelesai.value;

            if (mulai && selesai && selesai <= mulai) {
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Rentang Waktu Tidak Valid',
                        text: 'Jam selesai peminjaman harus lebih akhir daripada jam mulai!',
                        icon: 'warning',
                        confirmButtonColor: '#2563eb',
                        confirmButtonText: 'Perbaiki Waktu'
                    });
                } else {
                    alert('Jam selesai harus lebih akhir daripada jam mulai!');
                }
                inputJamSelesai.focus();
            }
        });
    }

    // 6. SweetAlert2 Custom Dialog untuk Form dengan Class `.form-confirm`
    document.querySelectorAll('form.form-confirm').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const title = form.getAttribute('data-title') || 'Konfirmasi Tindakan';
            const text = form.getAttribute('data-text') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            const icon = form.getAttribute('data-icon') || 'question';
            const confirmText = form.getAttribute('data-confirm-text') || 'Ya, Lanjutkan';
            const confirmColor = form.getAttribute('data-confirm-color') || '#2563eb';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonColor: confirmColor,
                    cancelButtonColor: '#64748b',
                    confirmButtonText: confirmText,
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm(text)) {
                    form.submit();
                }
            }
        });
    });

    // 7. SweetAlert2 Custom Confirmation untuk Hapus Data
    window.konfirmasiHapus = function (url, title = 'Hapus Ruangan?', text = 'Data ruangan yang dihapus tidak dapat dipulihkan kembali.') {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        } else {
            if (confirm(title + '\n' + text)) {
                window.location.href = url;
            }
        }
    };
});
