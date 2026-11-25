<?php
// 1. DATA DASAR DARI HASIL LABA RUGI (MURNI DARI TABEL_JURNAL)
$omset = $data['pendapatan'] ?? 0;
$hpp = $data['hpp'] ?? 0;
$laba_kotor = $data['laba_kotor'] ?? ($omset - $hpp);
$rincian_beban = $data['rincian_beban'] ?? [];
$total_beban = $data['total_beban'] ?? ($data['kerugian_stok'] ?? 0);
$laba_bersih = $data['laba_bersih'] ?? ($laba_kotor - $total_beban);
$pendapatan_kotor = $data['pendapatan_kotor'] ?? ($data['pendapatan'] ?? 0);
$potongan_penjualan = $data['potongan_penjualan'] ?? 0;
$omset = $data['pendapatan'] ?? 0; // Pendapatan Bersih
$hpp = $data['hpp'] ?? 0;
$laba_kotor = $data['laba_kotor'] ?? ($omset - $hpp);
$rincian_beban = $data['rincian_beban'] ?? [];
$total_beban = $data['total_beban'] ?? ($data['kerugian_stok'] ?? 0);
$laba_bersih = $data['laba_bersih'] ?? ($laba_kotor - $total_beban);

// 2. KALKULASI LAPORAN PERUBAHAN MODAL
$modal_awal = $data['modal_awal'] ?? 10000000;
$prive = $data['prive'] ?? 0;
$modal_akhir = $modal_awal + $laba_bersih - $prive;

// 3. KALKULASI NERACA (BALANCE SHEET - MURNI DARI TABEL_JURNAL)
$kas_laci = $data['kas_laci'] ?? 0;
$kas_bank = $data['kas_bank'] ?? 0;
$persediaan = $data['persediaan'] ?? 0;
$total_aktiva = $kas_laci + $kas_bank + $persediaan;
$kas_laci = $data['kas_laci'] ?? 0;
$kas_bank = $data['kas_bank'] ?? 0;
$piutang_usaha = $data['piutang_usaha'] ?? 0;
$persediaan = $data['persediaan'] ?? 0;
$total_aktiva = $kas_laci + $kas_bank + $piutang_usaha + $persediaan;

$utang_usaha = $data['utang_usaha'] ?? 0;
$total_pasiva = $utang_usaha + $modal_akhir;
$utang_usaha = $data['utang_usaha'] ?? 0;
$total_pasiva = $utang_usaha + $modal_akhir;

$selisih_neraca = round($total_aktiva - $total_pasiva);
$arus_kas = $data['arus_kas'] ?? [];
$arus_kas = $data['arus_kas'] ?? [];

$track_pendapatan = $data['track_pendapatan'] ?? [];
$track_potongan = $data['track_potongan'] ?? [];
$track_hpp = $data['track_hpp'] ?? [];
$track_beban = $data['track_beban'] ?? [];
$track_piutang = $data['track_piutang'] ?? [];
?>

<style>
    .btn-eye-track {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-size: 0.8rem;
        text-decoration: none;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        cursor: pointer;
    }

    .btn-eye-track:hover {
        color: #0d6efd;
        border-color: #0d6efd;
        background: #f0f7ff;
        transform: scale(1.15);
        box-shadow: 0 2px 6px rgba(13, 110, 253, 0.25);
    }
</style>

<div class="container mt-4">
    <!-- HEADER ATAS -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">
                <?= $data['judul'] ?? 'Laporan Keuangan (LK)'; ?>
            </h3>
            <span class="text-muted">Periode:
                <?= date('d/m/Y', strtotime($data['tgl_mulai'])); ?> -
                <?= date('d/m/Y', strtotime($data['tgl_selesai'])); ?>
            </span>
            <span class="badge bg-success-subtle text-success border border-success-subtle ms-2">
                <i class="fas fa-shield-halved me-1"></i>Audit: Jurnal Terverifikasi
            </span>
        </div>
        <div class="d-flex gap-2 d-print-none">
            <a href="<?= BASEURL; ?>/jurnal?start_date=<?= $data['tgl_mulai']; ?>&end_date=<?= $data['tgl_selesai']; ?>"
                class="btn btn-outline-primary shadow-sm" target="_blank" title="Buka Jurnal Umum untuk periode ini">
                <i class="fas fa-scroll me-1"></i>Buku Jurnal Umum
            </a>
            <button onclick="window.print()" class="btn btn-outline-dark shadow-sm">
                🖨️ Cetak Laporan (PDF)
            </button>
        </div>
    </div>
    <hr>

    <!-- FORM FILTER TANGGAL (D-PRINT-NONE) -->
    <div class="card mb-4 shadow-sm d-print-none">
        <div class="card-body bg-light">
            <form action="<?= BASEURL; ?>/laporan/labaRugi" method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Pilih Bulan</label>
                    <select class="form-select" name="bulan" id="filter_bulan" required>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Pilih Tahun</label>
                    <select class="form-select" name="tahun" id="filter_tahun" required>
                        <!-- Options populated via JS -->
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">🔍 Filter Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB NAVIGASI TAMPILAN SCREEN (D-PRINT-NONE) -->
    <ul class="nav nav-tabs nav-fill mb-4 d-print-none" id="lkTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold text-dark" id="lr-tab" data-bs-toggle="tab" data-bs-target="#tab-lr"
                type="button" role="tab">
                1. Laporan Laba Rugi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold text-dark" id="modal-tab" data-bs-toggle="tab" data-bs-target="#tab-modal"
                type="button" role="tab">
                2. Perubahan Modal
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold text-dark" id="neraca-tab" data-bs-toggle="tab" data-bs-target="#tab-neraca"
                type="button" role="tab">
                3. Neraca Keuangan
            </button>
        </li>
    </ul>

    <!-- CONTAINER KONTEN LAPORAN -->
    <div class="tab-content" id="lkTabContent">

        <!-- ==================== 1. LAPORAN LABA RUGI ==================== -->
        <div class="tab-pane fade show active print-section" id="tab-lr" role="tabpanel">
            <div class="card shadow-sm border-dark mb-4">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h5 class="mb-0 text-uppercase fw-bold">Laporan Laba Rugi (Income Statement)</h5>
                    <small>Periode:
                        <?= date('d/m/Y', strtotime($data['tgl_mulai'])); ?> -
                        <?= date('d/m/Y', strtotime($data['tgl_selesai'])); ?>
                    </small>
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless align-middle mb-0" style="font-size: 1.05rem;">
                        <tbody>
                            <!-- PENDAPATAN -->
                            <!-- PENDAPATAN -->
                            <tr>
                                <td class="fw-bold" style="width: 62%;">
                                    PENDAPATAN PENJUALAN
                                    <br><small class="text-muted fw-normal fst-italic"><i
                                            class="fas fa-check-double text-success me-1"></i>Murni dari tabel_jurnal
                                        &bull; Akun 401</small>
                                </td>
                                <td class="text-end fw-bold" style="width: 32%;">
                                    Rp
                                    <?= number_format($pendapatan_kotor, 0, ',', '.'); ?>
                                </td>
                                <td class="text-center d-print-none"
                                    style="width: 6%; border: none !important; background: transparent !important;">
                                    <button type="button" class="btn-eye-track" data-bs-toggle="modal"
                                        data-bs-target="#modalDetailPendapatan"
                                        title="Lihat detail track record pendapatan (<?= count($track_pendapatan); ?> transaksi)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php if ($potongan_penjualan > 0): ?>
                                <tr>
                                    <td class="ps-4 text-muted">
                                        Potongan / Diskon Penjualan
                                        <br><small class="text-muted fw-normal fst-italic"><i
                                                class="fas fa-check-double text-danger me-1"></i>Kontra Pendapatan &bull;
                                            Akun 402</small>
                                    </td>
                                    <td class="text-end text-danger border-bottom">
                                        (Rp
                                        <?= number_format($potongan_penjualan, 0, ',', '.'); ?>)
                                    </td>
                                    <td class="text-center d-print-none"
                                        style="border: none !important; background: transparent !important;">
                                        <button type="button" class="btn-eye-track" data-bs-toggle="modal"
                                            data-bs-target="#modalDetailPotongan"
                                            title="Lihat detail track record potongan penjualan (<?= count($track_potongan); ?> transaksi)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="table-light">
                                    <td class="fw-bold text-uppercase ps-3">PENDAPATAN BERSIH (NET REVENUE)</td>
                                    <td class="text-end fw-bold text-dark">
                                        Rp
                                        <?= number_format($omset, 0, ',', '.'); ?>
                                    </td>
                                    <td class="d-print-none"
                                        style="border: none !important; background: transparent !important;"></td>
                                </tr>
                            <?php endif; ?>
                            <!-- HPP -->
                            <tr>
                                <td class="ps-4 text-muted">
                                    Harga Pokok Penjualan (HPP)
                                    <br><small class="text-muted fw-normal fst-italic"><i
                                            class="fas fa-check-double text-success me-1"></i>Murni dari tabel_jurnal
                                        &bull; Akun 501</small>
                                </td>
                                <td class="text-end text-danger border-bottom">
                                    (Rp
                                    <?= number_format($hpp, 0, ',', '.'); ?>)
                                </td>
                                <td class="text-center d-print-none"
                                    style="border: none !important; background: transparent !important;">
                                    <button type="button" class="btn-eye-track" data-bs-toggle="modal"
                                        data-bs-target="#modalDetailHPP"
                                        title="Lihat detail track record HPP (<?= count($track_hpp); ?> transaksi)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- LABA KOTOR -->
                            <tr class="table-light">
                                <td class="fw-bold text-uppercase">LABA KOTOR (GROSS PROFIT)</td>
                                <td class="text-end fw-bold text-primary">
                                    Rp
                                    <?= number_format($laba_kotor, 0, ',', '.'); ?>
                                </td>
                                <td class="d-print-none"
                                    style="border: none !important; background: transparent !important;"></td>
                            </tr>
                            <!-- BEBAN OPERASIONAL -->
                            <tr>
                                <td class="fw-bold pt-4">
                                    BEBAN &amp; BIAYA OPERASIONAL
                                    <br><small class="text-muted fw-normal fst-italic"><i
                                            class="fas fa-check-double text-success me-1"></i>Murni dari tabel_jurnal
                                        &bull; Akun Kepala 6</small>
                                </td>
                                <td></td>
                                <td class="d-print-none"
                                    style="border: none !important; background: transparent !important;"></td>
                            </tr>
                            <?php if (empty($rincian_beban)): ?>
                                <tr>
                                    <td class="ps-4 text-muted fst-italic">Tidak ada transaksi beban pada periode ini</td>
                                    <td class="text-end text-muted border-bottom">(Rp 0)</td>
                                    <td class="d-print-none"
                                        style="border: none !important; background: transparent !important;"></td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rincian_beban as $b): ?>
                                    <tr>
                                        <td class="ps-4 text-muted">
                                            <?= htmlspecialchars($b['nama_akun']); ?>
                                            <span class="badge bg-light text-secondary border font-monospace ms-1">
                                                <?= htmlspecialchars($b['kode_akun']); ?>
                                            </span>
                                        </td>
                                        <td class="text-end text-danger">
                                            (Rp
                                            <?= number_format(floatval($b['total']), 0, ',', '.'); ?>)
                                        </td>
                                        <td class="text-center d-print-none"
                                            style="border: none !important; background: transparent !important;">
                                            <button type="button" class="btn-eye-track" data-bs-toggle="modal"
                                                data-bs-target="#modalDetailBeban_<?= str_replace('.', '_', $b['kode_akun']); ?>"
                                                title="Lihat detail <?= htmlspecialchars($b['nama_akun']); ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="fw-semibold text-secondary">
                                    <td class="ps-4">Total Beban Operasional</td>
                                    <td class="text-end text-danger border-bottom">
                                        (Rp
                                        <?= number_format($total_beban, 0, ',', '.'); ?>)
                                    </td>
                                    <td class="text-center d-print-none"
                                        style="border: none !important; background: transparent !important;">
                                        <button type="button" class="btn-eye-track" data-bs-toggle="modal"
                                            data-bs-target="#modalDetailBeban"
                                            title="Lihat seluruh track record beban (<?= count($track_beban); ?> transaksi)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <!-- LABA BERSIH -->
                            <?php $warnaLaba = $laba_bersih >= 0 ? 'text-success' : 'text-danger'; ?>
                            <tr class="table-dark" style="font-size: 1.2rem;">
                                <td class="fw-bold py-3">LABA BERSIH (NET PROFIT)</td>
                                <td class="text-end fw-bold py-3 <?= $warnaLaba; ?>">
                                    Rp
                                    <?= number_format($laba_bersih, 0, ',', '.'); ?>
                                </td>
                                <td class="text-center py-3 d-print-none"
                                    style="border: none !important; background: transparent !important;">
                                    <a href="<?= BASEURL; ?>/jurnal?start_date=<?= $data['tgl_mulai']; ?>&end_date=<?= $data['tgl_selesai']; ?>"
                                        class="btn-eye-track" target="_blank" title="Buka buku jurnal umum periode ini">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ==================== 2. LAPORAN PERUBAHAN MODAL ==================== -->
        <div class="tab-pane fade print-section" id="tab-modal" role="tabpanel">
            <div class="card shadow-sm border-primary mb-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="mb-0 text-uppercase fw-bold">Laporan Perubahan Modal</h5>
                    <small>Periode:
                        <?= date('d/m/Y', strtotime($data['tgl_mulai'])); ?> -
                        <?= date('d/m/Y', strtotime($data['tgl_selesai'])); ?>
                    </small>
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless align-middle mb-0" style="font-size: 1.05rem;">
                        <tr>
                            <td style="width: 65%;" class="fw-semibold">
                                Modal Awal Pemilik
                                <br>
                                <small class="text-muted fw-normal fst-italic">
                                    (Modal Inisial + Akumulasi Laba/Rugi s/d
                                    <?= date('d/m/Y', strtotime('-1 day', strtotime($data['tgl_mulai']))); ?> via
                                    tabel_jurnal)
                                </small>
                            </td>
                            <td class="text-end fw-bold" style="width: 35%;">
                                Rp
                                <?= number_format($modal_awal, 0, ',', '.'); ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Laba Bersih Periode Berjalan (dari Laba Rugi)</td>
                            <td class="text-end <?= $laba_bersih >= 0 ? 'text-success' : 'text-danger'; ?>">
                                <?= $laba_bersih >= 0 ? '+ ' : ''; ?>Rp
                                <?= number_format($laba_bersih, 0, ',', '.'); ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">
                                Pengambilan Pribadi (Prive)
                                <br><small class="text-muted fw-normal fst-italic"><i
                                        class="fas fa-check-double text-success me-1"></i>Akun 302 &bull;
                                    tabel_jurnal</small>
                            </td>
                            <td class="text-end text-danger border-bottom">
                                (Rp
                                <?= number_format($prive, 0, ',', '.'); ?>)
                            </td>
                        </tr>
                        <tr class="table-primary fw-bold" style="font-size: 1.15rem;">
                            <td class="py-3">MODAL AKHIR PEMILIK</td>
                            <td class="text-end py-3 text-primary">
                                Rp
                                <?= number_format($modal_akhir, 0, ',', '.'); ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- ==================== 3. NERACA KEUANGAN ==================== -->
        <div class="tab-pane fade print-section" id="tab-neraca" role="tabpanel">
            <div class="card shadow-sm border-dark mb-4">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h5 class="mb-0 text-uppercase fw-bold">Neraca Keuangan (Balance Sheet)</h5>
                    <small>Per Tanggal:
                        <?= date('d/m/Y', strtotime($data['tgl_selesai'])); ?>
                    </small>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- SISI AKTIVA (ASET) -->
                        <div class="col-md-6 border-end">
                            <h6 class="fw-bold text-uppercase text-primary border-bottom pb-2">
                                <i class="fas fa-coins me-1"></i> ASET (AKTIVA)
                            </h6>
                            <table class="table table-borderless align-middle mb-0">
                                <tr>
                                    <td>
                                        <i class="fas fa-cash-register text-success me-2"></i>Kas di Laci (Cash)
                                        <br><small class="text-muted fw-normal fst-italic ms-4">Akun 101 &bull;
                                            tabel_jurnal</small>
                                    </td>
                                    <td class="text-end fw-semibold">Rp
                                        <?= number_format($kas_laci, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-building-columns text-info me-2"></i>Kas Bank / E-Wallet (QRIS)
                                        <br><small class="text-muted fw-normal fst-italic ms-4">Akun 102 &bull;
                                            tabel_jurnal</small>
                                    </td>
                                    <td class="text-end fw-semibold">Rp
                                        <?= number_format($kas_bank, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-hand-holding-dollar text-primary me-2"></i>Piutang Dagang
                                        (Tempo)
                                        <br><small class="text-muted fw-normal fst-italic ms-4">Akun 103 &bull;
                                            tabel_jurnal</small>
                                    </td>
                                    <td class="text-end fw-semibold">Rp
                                        <?= number_format($piutang_usaha, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-boxes-stacked text-warning me-2"></i>Persediaan Barang Dagang
                                        <br><small class="text-muted fw-normal fst-italic ms-4">Akun 104 &bull;
                                            tabel_jurnal</small>
                                    </td>
                                    <td class="text-end fw-semibold border-bottom">Rp
                                        <?= number_format($persediaan, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                                <tr class="table-light fw-bold fs-6">
                                    <td class="py-3">TOTAL ASET</td>
                                    <td class="text-end py-3 text-primary">Rp
                                        <?= number_format($total_aktiva, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- SISI PASIVA (KEWAJIBAN & EKUITAS) -->
                        <div class="col-md-6">
                            <h6 class="fw-bold text-uppercase text-danger border-bottom pb-2">
                                <i class="fas fa-scale-balanced me-1"></i> KEWAJIBAN &amp; EKUITAS
                            </h6>
                            <table class="table table-borderless align-middle mb-0">
                                <tr>
                                    <td>
                                        <i class="fas fa-file-invoice text-secondary me-2"></i>Utang Usaha (Supplier)
                                        <br><small class="text-muted fw-normal fst-italic ms-4">Akun 201 &bull;
                                            tabel_jurnal</small>
                                    </td>
                                    <td class="text-end fw-semibold">Rp
                                        <?= number_format($utang_usaha, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-user-shield text-primary me-2"></i>Modal Akhir Pemilik
                                        (Ekuitas)
                                        <br><small class="text-muted fw-normal fst-italic ms-4">Akun 301 &plus; Laba
                                            Akumulasi</small>
                                    </td>
                                    <td class="text-end fw-semibold border-bottom">Rp
                                        <?= number_format($modal_akhir, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                                <tr class="table-light fw-bold fs-6">
                                    <td class="py-3">TOTAL PASIVA</td>
                                    <td class="text-end py-3 text-danger">Rp
                                        <?= number_format($total_pasiva, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- INDIKATOR AUDIT BALANCE -->
                    <div
                        class="mt-4 p-3 rounded text-center <?= ($selisih_neraca == 0) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark'; ?>">
                        <strong class="fs-6">
                            Status Neraca:
                            <?= ($selisih_neraca == 0) ? '✅ BALANCE / SEIMBANG (Rp 0)' : '⚠️ Selisih Penyeimbang: Rp ' . number_format($selisih_neraca, 0, ',', '.'); ?>
                        </strong>
                        <div class="small mt-1 text-muted">
                            <i class="fas fa-shield-halved text-success me-1"></i>Seluruh angka ditarik murni dari
                            SUM(debet) dan SUM(kredit) <code>tabel_jurnal</code> berdasarkan COA dan dapat diaudit
                            secara penuh.
                        </div>
                    </div>


                </div>
            </div>
        </div>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL DETAIL TRACK RECORD (D-PRINT-NONE)                                   -->
<!-- ========================================================================= -->

<!-- 1. MODAL DETAIL PENDAPATAN (401) -->
<div class="modal fade d-print-none" id="modalDetailPendapatan" tabindex="-1"
    aria-labelledby="modalDetailPendapatanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-3">
                <div>
                    <h5 class="modal-title fw-bold" id="modalDetailPendapatanLabel">
                        <i class="fas fa-eye me-2"></i>Track Record Jurnal: Pendapatan Penjualan (Akun 401)
                    </h5>
                    <small class="text-white-50">Periode:
                        <?= date('d M Y', strtotime($data['tgl_mulai'])); ?> &ndash;
                        <?= date('d M Y', strtotime($data['tgl_selesai'])); ?>
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 45px;">No</th>
                                <th>Tanggal</th>
                                <th>No. Bukti / Invoice</th>
                                <th>Keterangan</th>
                                <th class="text-end">Kredit (Rp)</th>
                                <th class="text-center pe-3" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($track_pendapatan)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi pendapatan
                                        penjualan pada periode ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($track_pendapatan as $i => $r): ?>
                                    <tr>
                                        <td class="ps-3 text-muted">
                                            <?= $i + 1; ?>
                                        </td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($r['tgl_transaksi'])); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-primary border font-monospace">
                                                <?= htmlspecialchars($r['no_bukti']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            <?= htmlspecialchars($r['keterangan'] ?? '-'); ?>
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            Rp
                                            <?= number_format(floatval($r['kredit']), 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="<?= BASEURL; ?>/jurnal/detail/<?= urlencode($r['no_bukti']); ?>"
                                                target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2"
                                                style="font-size: 0.75rem;" title="Lihat Bukti Jurnal">
                                                <i class="fas fa-eye me-1"></i>Jurnal
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-end ps-3">TOTAL PENDAPATAN PENJUALAN:</td>
                                <td class="text-end text-success">Rp
                                    <?= number_format($omset, 0, ',', '.'); ?>
                                </td>
                                <td class="pe-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <a href="<?= BASEURL; ?>/jurnal?tipe=penjualan&start_date=<?= $data['tgl_mulai']; ?>&end_date=<?= $data['tgl_selesai']; ?>"
                    target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-scroll me-1"></i>Buka di Jurnal Umum
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- 1b. MODAL DETAIL POTONGAN PENJUALAN (402) -->
<div class="modal fade d-print-none" id="modalDetailPotongan" tabindex="-1" aria-labelledby="modalDetailPotonganLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white py-3">
                <div>
                    <h5 class="modal-title fw-bold" id="modalDetailPotonganLabel">
                        <i class="fas fa-eye me-2"></i>Track Record Jurnal: Potongan Penjualan (Akun 402)
                    </h5>
                    <small class="text-white-50">Periode:
                        <?= date('d M Y', strtotime($data['tgl_mulai'])); ?> &ndash;
                        <?= date('d M Y', strtotime($data['tgl_selesai'])); ?>
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 45px;">No</th>
                                <th>Tanggal</th>
                                <th>No. Bukti / Invoice</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debet (Rp)</th>
                                <th class="text-center pe-3" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($track_potongan)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi potongan
                                        penjualan pada periode ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($track_potongan as $i => $r): ?>
                                    <tr>
                                        <td class="ps-3 text-muted">
                                            <?= $i + 1; ?>
                                        </td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($r['tgl_transaksi'])); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-danger border font-monospace">
                                                <?= htmlspecialchars($r['no_bukti']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            <?= htmlspecialchars($r['keterangan'] ?? '-'); ?>
                                        </td>
                                        <td class="text-end fw-bold text-danger">
                                            Rp
                                            <?= number_format(floatval($r['debet']), 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="<?= BASEURL; ?>/jurnal/detail/<?= urlencode($r['no_bukti']); ?>"
                                                target="_blank" class="btn btn-sm btn-outline-danger py-0 px-2"
                                                style="font-size: 0.75rem;" title="Lihat Bukti Jurnal">
                                                <i class="fas fa-eye me-1"></i>Jurnal
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-end ps-3">TOTAL POTONGAN PENJUALAN:</td>
                                <td class="text-end text-danger">Rp
                                    <?= number_format($potongan_penjualan, 0, ',', '.'); ?>
                                </td>
                                <td class="pe-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- 2. MODAL DETAIL HPP (501) -->
<div class="modal fade d-print-none" id="modalDetailHPP" tabindex="-1" aria-labelledby="modalDetailHPPLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white py-3">
                <div>
                    <h5 class="modal-title fw-bold" id="modalDetailHPPLabel">
                        <i class="fas fa-eye me-2"></i>Track Record Jurnal: Harga Pokok Penjualan (HPP - Akun 501)
                    </h5>
                    <small class="text-white-50">Periode:
                        <?= date('d M Y', strtotime($data['tgl_mulai'])); ?> &ndash;
                        <?= date('d M Y', strtotime($data['tgl_selesai'])); ?>
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 45px;">No</th>
                                <th>Tanggal</th>
                                <th>No. Bukti / Invoice</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debet / HPP (Rp)</th>
                                <th class="text-center pe-3" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($track_hpp)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi HPP pada periode
                                        ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($track_hpp as $i => $r): ?>
                                    <tr>
                                        <td class="ps-3 text-muted">
                                            <?= $i + 1; ?>
                                        </td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($r['tgl_transaksi'])); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace">
                                                <?= htmlspecialchars($r['no_bukti']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            <?= htmlspecialchars($r['keterangan'] ?? '-'); ?>
                                        </td>
                                        <td class="text-end fw-bold text-danger">
                                            Rp
                                            <?= number_format(floatval($r['debet']), 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="<?= BASEURL; ?>/jurnal/detail/<?= urlencode($r['no_bukti']); ?>"
                                                target="_blank" class="btn btn-sm btn-outline-danger py-0 px-2"
                                                style="font-size: 0.75rem;" title="Lihat Bukti Jurnal">
                                                <i class="fas fa-eye me-1"></i>Jurnal
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-end ps-3">TOTAL HARGA POKOK PENJUALAN (HPP):</td>
                                <td class="text-end text-danger">Rp
                                    <?= number_format($hpp, 0, ',', '.'); ?>
                                </td>
                                <td class="pe-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <a href="<?= BASEURL; ?>/jurnal?keyword=HPP&start_date=<?= $data['tgl_mulai']; ?>&end_date=<?= $data['tgl_selesai']; ?>"
                    target="_blank" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-scroll me-1"></i>Buka di Jurnal Umum
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- 3. MODAL DETAIL SEMUA BEBAN (AKUN KEPALA 6) -->
<div class="modal fade d-print-none" id="modalDetailBeban" tabindex="-1" aria-labelledby="modalDetailBebanLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark py-3">
                <div>
                    <h5 class="modal-title fw-bold" id="modalDetailBebanLabel">
                        <i class="fas fa-eye me-2"></i>Track Record Jurnal: Seluruh Beban &amp; Biaya Operasional (Akun
                        Kepala 6)
                    </h5>
                    <small class="text-dark-50">Periode:
                        <?= date('d M Y', strtotime($data['tgl_mulai'])); ?> &ndash;
                        <?= date('d M Y', strtotime($data['tgl_selesai'])); ?>
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 45px;">No</th>
                                <th>Tanggal</th>
                                <th>Akun Beban</th>
                                <th>No. Bukti</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debet (Rp)</th>
                                <th class="text-center pe-3" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($track_beban)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada transaksi beban
                                        operasional pada periode ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($track_beban as $i => $r): ?>
                                    <tr>
                                        <td class="ps-3 text-muted">
                                            <?= $i + 1; ?>
                                        </td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($r['tgl_transaksi'])); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace">
                                                <?= htmlspecialchars($r['kode_akun']); ?>
                                            </span>
                                            <small class="d-block text-secondary">
                                                <?= htmlspecialchars($r['nama_akun'] ?? ''); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-primary border font-monospace">
                                                <?= htmlspecialchars($r['no_bukti']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            <?= htmlspecialchars($r['keterangan'] ?? '-'); ?>
                                        </td>
                                        <td class="text-end fw-bold text-danger">
                                            Rp
                                            <?= number_format(floatval($r['debet']), 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="<?= BASEURL; ?>/jurnal/detail/<?= urlencode($r['no_bukti']); ?>"
                                                target="_blank" class="btn btn-sm btn-outline-warning text-dark py-0 px-2"
                                                style="font-size: 0.75rem;" title="Lihat Bukti Jurnal">
                                                <i class="fas fa-eye me-1"></i>Jurnal
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="5" class="text-end ps-3">TOTAL BEBAN OPERASIONAL:</td>
                                <td class="text-end text-danger">Rp
                                    <?= number_format($total_beban, 0, ',', '.'); ?>
                                </td>
                                <td class="pe-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <a href="<?= BASEURL; ?>/jurnal?start_date=<?= $data['tgl_mulai']; ?>&end_date=<?= $data['tgl_selesai']; ?>"
                    target="_blank" class="btn btn-sm btn-outline-dark">
                    <i class="fas fa-scroll me-1"></i>Buka di Jurnal Umum
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- 4. MODAL DETAIL PER AKUN BEBAN SPESIFIK -->
<?php if (!empty($rincian_beban)): ?>
    <?php foreach ($rincian_beban as $b):
        $targetModalId = 'modalDetailBeban_' . str_replace('.', '_', $b['kode_akun']);
        $subBebanTrx = array_filter($track_beban, function ($item) use ($b) {
            return $item['kode_akun'] === $b['kode_akun'];
        });
        ?>
        <div class="modal fade d-print-none" id="<?= $targetModalId; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-secondary text-white py-3">
                        <div>
                            <h5 class="modal-title fw-bold">
                                <i class="fas fa-eye me-2"></i>Track Record:
                                <?= htmlspecialchars($b['nama_akun']); ?> (Akun
                                <?= htmlspecialchars($b['kode_akun']); ?>)
                            </h5>
                            <small class="text-white-50">Periode:
                                <?= date('d M Y', strtotime($data['tgl_mulai'])); ?> &ndash;
                                <?= date('d M Y', strtotime($data['tgl_selesai'])); ?>
                            </small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3" style="width: 45px;">No</th>
                                        <th>Tanggal</th>
                                        <th>No. Bukti</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Debet (Rp)</th>
                                        <th class="text-center pe-3" style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($subBebanTrx)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi untuk akun ini.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $noSub = 1;
                                        foreach ($subBebanTrx as $st): ?>
                                            <tr>
                                                <td class="ps-3 text-muted">
                                                    <?= $noSub++; ?>
                                                </td>
                                                <td>
                                                    <?= date('d/m/Y', strtotime($st['tgl_transaksi'])); ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-primary border font-monospace">
                                                        <?= htmlspecialchars($st['no_bukti']); ?>
                                                    </span>
                                                </td>
                                                <td class="text-muted">
                                                    <?= htmlspecialchars($st['keterangan'] ?? '-'); ?>
                                                </td>
                                                <td class="text-end fw-bold text-danger">
                                                    Rp
                                                    <?= number_format(floatval($st['debet']), 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-center pe-3">
                                                    <a href="<?= BASEURL; ?>/jurnal/detail/<?= urlencode($st['no_bukti']); ?>"
                                                        target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2"
                                                        style="font-size: 0.75rem;" title="Lihat Bukti Jurnal">
                                                        <i class="fas fa-eye me-1"></i>Jurnal
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot class="table-light fw-bold">
                                    <tr>
                                        <td colspan="4" class="text-end ps-3">TOTAL
                                            <?= strtoupper(htmlspecialchars($b['nama_akun'])); ?>:
                                        </td>
                                        <td class="text-end text-danger">Rp
                                            <?= number_format(floatval($b['total']), 0, ',', '.'); ?>
                                        </td>
                                        <td class="pe-3"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () { const monthSelect = document.getElementById('filter_bulan');
        const yearSelect = document.getElementById('filter_tahun');

        // Get current date
        const currentDate = new Date();
        const currentYear = currentDate.getFullYear();
        const currentMonth = currentDate.getMonth() + 1; // 1-12

        // Get selected values from query parameters if they exist
        const urlParams = new URLSearchParams(window.location.search);
        const selectedMonth = urlParams.get('bulan') || currentMonth.toString();
        const selectedYear = urlParams.get('tahun') || currentYear.toString();

        // Set initial month
        monthSelect.value = selectedMonth;

        function updateYears() {
            const selectedM = parseInt(monthSelect.value);
            yearSelect.innerHTML = ''; // Clear options

            let maxYear = currentYear;
            // If selected month hasn't happened yet in the current year, max year is last year
            if (selectedM > currentMonth) {
                maxYear = currentYear - 1;
            }

            // Populate years (e.g., from 2020 to maxYear)
            for (let y = maxYear; y >= 2020; y--) {
                const option = document.createElement('option');
                option.value = y;
                option.textContent = y;
                if (y.toString() === selectedYear && y <= maxYear) {
                    option.selected = true;
                }
                yearSelect.appendChild(option);
            }
        }

        monthSelect.addEventListener('change', updateYears);

        // Initial call
        updateYears();
    });
</script>

<!-- ATURAN PRINT: Saat dicetak ke PDF/kertas, semua tab dibuka serentak memanjang ke bawah -->
<style>
    @media print {

        .d-print-none,
        navbar,
        header,
        footer,
        .nav-tabs {
            display: none !important;
        }

        .tab-content>.tab-pane {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            page-break-after: always;
        }

        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
            margin-bottom: 25px !important;
        }
    }
</style>