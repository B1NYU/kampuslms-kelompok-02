/**
 * Script untuk Manajemen Pendaftaran Mahasiswa ke Mata Kuliah oleh Admin
 */
document.addEventListener('DOMContentLoaded', function () {
    const enrollConfig = document.getElementById('enrollConfig');
    let currentMkFilter = enrollConfig ? (enrollConfig.dataset.selectedCode || 'all') : 'all';

    // Modal Daftarkan Mahasiswa
    const enrollModal = document.getElementById('enrollModalOverlay');
    const btnOpenEnroll = document.getElementById('btnOpenEnrollModal');
    const btnCloseEnrollModal = document.getElementById('btnCloseEnrollModal');
    const btnCancelEnrollModal = document.getElementById('btnCancelEnrollModal');

    function openEnrollModal() {
        if (enrollModal) enrollModal.classList.add('active');
    }

    function closeEnrollModal() {
        if (enrollModal) enrollModal.classList.remove('active');
    }

    if (btnOpenEnroll) btnOpenEnroll.addEventListener('click', openEnrollModal);
    if (btnCloseEnrollModal) btnCloseEnrollModal.addEventListener('click', closeEnrollModal);
    if (btnCancelEnrollModal) btnCancelEnrollModal.addEventListener('click', closeEnrollModal);

    if (enrollModal) {
        enrollModal.addEventListener('click', (e) => {
            if (e.target === enrollModal) closeEnrollModal();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && enrollModal && enrollModal.classList.contains('active')) {
            closeEnrollModal();
        }
    });

    function applyEnrollFilters() {
        const q = (document.getElementById('searchEnrollInput')?.value || '').toLowerCase().trim();
        const dataRows = document.querySelectorAll('#enrollTableBody tr[data-mk]');
        let visible = 0;

        dataRows.forEach(row => {
            const matchMk = (currentMkFilter === 'all' || row.dataset.mk === currentMkFilter);
            const matchSearch = !q || row.textContent.toLowerCase().includes(q);
            const show = matchMk && matchSearch;

            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const countEl = document.getElementById('enrollCount');
        if (countEl) countEl.textContent = visible;

        const searchEmptyRow = document.getElementById('enrollSearchEmptyRow');
        if (searchEmptyRow) {
            searchEmptyRow.style.display = (dataRows.length > 0 && visible === 0) ? '' : 'none';
        }
    }

    document.querySelectorAll('.btn-filter-mk').forEach(btn => {
        btn.addEventListener('click', function () {
            const mk = this.dataset.mk;
            window.location.href = `?mk=${encodeURIComponent(mk)}`;
        });
    });

    const searchInput = document.getElementById('searchEnrollInput');
    if (searchInput) {
        searchInput.addEventListener('input', applyEnrollFilters);
    }

    const btnResetEnrollSearch = document.getElementById('btnResetEnrollSearch');
    if (btnResetEnrollSearch) {
        btnResetEnrollSearch.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            applyEnrollFilters();
        });
    }

    // Terapkan filter awal saat halaman dimuat
    applyEnrollFilters();
});
