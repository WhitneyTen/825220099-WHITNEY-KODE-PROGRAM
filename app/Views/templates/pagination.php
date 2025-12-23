<?php

/**
 * Reusable Pagination Partial View
 * 
 * Digunakan di semua modul untuk menampilkan pagination
 * 
 * @param object $pager Pager object dari CodeIgniter
 * @param string $itemName Nama item (karyawan, presensi, izin, dll)
 */
if (!isset($pager) || $pager->getPageCount() <= 1) {
    return; // Tidak tampilkan jika hanya 1 halaman
}
?>

<!-- Pagination Section -->
<div class="card-footer bg-white border-0 py-4">
    <div class="d-flex align-items-center justify-content-between">
        <div class="pagination-info">
            <span class="text-muted">
                Menampilkan <?= $pager->getCurrentPage() * $pager->getPerPage() - $pager->getPerPage() + 1 ?>
                sampai <?= min($pager->getCurrentPage() * $pager->getPerPage(), $pager->getTotal()) ?>
                dari <?= $pager->getTotal() ?> <?= esc($itemName ?? 'data') ?>
            </span>
        </div>
        <nav aria-label="Pagination">
            <?= $pager->links('default', 'simple') ?>
        </nav>
    </div>
</div>