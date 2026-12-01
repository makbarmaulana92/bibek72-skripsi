#!/usr/bin/env python3
"""
RestoQR Flowchart PDF Generator
Generates high-resolution, enterprise-grade vector flowcharts for RestoQR.
Strictly adheres to:
- 0% Emoji (pure SVG icons only)
- Poppins typography
- Color Palette: #2563EB (Primary), #FFFFFF (Background), #64748B (Secondary/Muted), #22C55E (Success)
- Multi-role architecture: Pelanggan, Kasir, Dapur, Administrator
"""

import os
import subprocess
import pypdf

HTML_CONTENT = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>RestoQR - Dokumentasi & Diagram Alur Sistem</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

  @page {
    size: A4 landscape;
    margin: 8mm 10mm;
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }

  body {
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #0f172a;
    background-color: #ffffff;
    font-size: 11px;
    line-height: 1.4;
  }

  .page {
    width: 277mm;
    height: 194mm;
    max-height: 194mm;
    page-break-after: always;
    page-break-inside: avoid;
    overflow: hidden;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 2mm 0;
  }

  .page:last-child {
    page-break-after: avoid;
  }

  /* Header Bar */
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 6px;
    margin-bottom: 8px;
  }

  .brand-group {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .brand-logo {
    width: 28px;
    height: 28px;
    background: #2563eb;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
  }

  .brand-text h2 {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.3px;
    line-height: 1.1;
  }

  .brand-text span {
    font-size: 10px;
    color: #64748b;
    font-weight: 500;
  }

  .page-meta {
    text-align: right;
  }

  .page-badge {
    display: inline-block;
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
    padding: 2px 10px;
    border-radius: 9999px;
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  .page-subtitle {
    font-size: 11px;
    font-weight: 600;
    color: #334155;
    margin-top: 2px;
  }

  /* Footer Bar */
  .page-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #e2e8f0;
    padding-top: 5px;
    margin-top: 6px;
    font-size: 9px;
    color: #64748b;
  }

  .footer-legend {
    display: flex;
    gap: 12px;
    align-items: center;
  }

  .legend-item {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 8.5px;
  }

  .legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
  }

  /* Cards & Flow Components */
  .flow-card {
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    position: relative;
  }

  .flow-card.primary {
    border-color: #93c5fd;
    background: #f8fbff;
  }

  .flow-card.success {
    border-color: #86efac;
    background: #f0fdf4;
  }

  .flow-card.warning {
    border-color: #fde68a;
    background: #fffbeb;
  }

  .flow-card.danger {
    border-color: #fca5a5;
    background: #fef2f2;
  }

  .flow-card.purple {
    border-color: #d8b4fe;
    background: #faf5ff;
  }

  .flow-step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #2563eb;
    color: #ffffff;
    font-size: 9.5px;
    font-weight: 700;
    margin-bottom: 4px;
  }

  .flow-title {
    font-size: 11px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
    line-height: 1.2;
  }

  .flow-desc {
    font-size: 9.5px;
    color: #64748b;
    line-height: 1.35;
  }

  .flow-badge {
    display: inline-block;
    padding: 1px 6px;
    border-radius: 4px;
    font-size: 8px;
    font-weight: 600;
    margin-top: 4px;
    text-transform: uppercase;
  }

  .badge-blue { background: #dbeafe; color: #1e40af; }
  .badge-green { background: #dcfce7; color: #166534; }
  .badge-amber { background: #fef3c7; color: #92400e; }
  .badge-red { background: #fee2e2; color: #991b1b; }
  .badge-purple { background: #f3e8ff; color: #6b21a8; }
  .badge-slate { background: #f1f5f9; color: #475569; }

  /* Grid Layouts */
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
  .grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 8px; }
  .grid-5 { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
  .grid-6 { display: grid; grid-template-columns: repeat(6, 1fr); gap: 6px; }

  /* SVG Icons */
  .icon-sm { width: 14px; height: 14px; vertical-align: middle; display: inline-block; }
  .icon-md { width: 18px; height: 18px; vertical-align: middle; }
</style>
</head>
<body>

<!-- ============================================================== -->
<!-- HALAMAN 1: COVER & RINGKASAN ARSITEKTUR SISTEM               -->
<!-- ============================================================== -->
<div class="page">
  <div class="page-header">
    <div class="brand-group">
      <div class="brand-logo">
        <svg class="icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
          <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
          <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
          <circle cx="17.5" cy="17.5" r="3.5"></circle>
        </svg>
      </div>
      <div class="brand-text">
        <h2>RestoQR Nusantara</h2>
        <span>Sistem Pemesanan Restoran Berbasis QR Code</span>
      </div>
    </div>
    <div class="page-meta">
      <span class="page-badge">Spesifikasi Sistem</span>
      <div class="page-subtitle">Halaman 1 dari 7</div>
    </div>
  </div>

  <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-around;">
    <!-- Banner Utama -->
    <div style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #ffffff; border-radius: 10px; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center;">
      <div style="max-width: 70%;">
        <div style="background: rgba(255,255,255,0.18); display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 9.5px; font-weight: 600; margin-bottom: 6px; letter-spacing: 0.5px;">
          DOKUMENTASI RESMI ARSITEKTUR & DIAGRAM ALUR
        </div>
        <h1 style="font-size: 22px; font-weight: 800; line-height: 1.2; margin-bottom: 6px;">
          Diagram Alur Sistem Pemesanan Restoran Berbasis QR Code
        </h1>
        <p style="font-size: 11px; opacity: 0.92; line-height: 1.45;">
          Spesifikasi alur kerja terintegrasi mencakup pemesanan mandiri pelanggan via scan QR meja fisik, verifikasi kasir POS multi-metode dengan cetak struk thermal, Kitchen Display System (KDS) FIFO dengan penguncian pesanan anti-race-condition, serta dasbor analitik administrator.
        </p>
      </div>
      <div style="background: #ffffff; color: #0f172a; padding: 12px 18px; border-radius: 8px; text-align: center; min-width: 170px; box-shadow: 0 4px 6px rgba(0,0,0,0.15);">
        <div style="font-size: 9px; font-weight: 700; color: #64748b; text-transform: uppercase;">Lingkungan Sistem</div>
        <div style="font-size: 14px; font-weight: 800; color: #2563eb; margin: 3px 0;">Laravel 12</div>
        <div style="font-size: 9.5px; color: #334155; font-weight: 600;">PHP 8.5 - SQLite 3</div>
        <div style="margin-top: 4px; padding-top: 4px; border-top: 1px dashed #cbd5e1; font-size: 8.5px; color: #22c55e; font-weight: 700;">
          Status: Produksi Siap
        </div>
      </div>
    </div>

    <!-- 4 Peran Utama Sistem -->
    <div class="grid-4" style="margin-top: 6px;">
      <div class="flow-card primary">
        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
          <div style="background: #2563eb; color: #ffffff; width: 22px; height: 22px; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          </div>
          <div class="flow-title">1. Pelanggan (Guest)</div>
        </div>
        <div class="flow-desc">Scan QR meja tanpa login akun, katalog interaktif dengan filter kategori, keranjang belanja dengan catatan khusus, dan pelacakan status pesanan real-time via polling.</div>
        <span class="flow-badge badge-blue">Akses Publik QR</span>
      </div>

      <div class="flow-card success">
        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
          <div style="background: #22c55e; color: #ffffff; width: 22px; height: 22px; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
          </div>
          <div class="flow-title">2. Kasir (POS)</div>
        </div>
        <div class="flow-desc">Antrean pesanan menunggu bayar, modal kasir terintegrasi (Tunai, QRIS, Kartu Debit), kalkulasi kembalian otomatis, penerbitan struk thermal 78mm, dan rekap transaksi harian.</div>
        <span class="flow-badge badge-green">Peran Kasir</span>
      </div>

      <div class="flow-card warning">
        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
          <div style="background: #d97706; color: #ffffff; width: 22px; height: 22px; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 13.8V4a2 2 0 1 1 4 0v9.8"></path><path d="M14 13.8V4a2 2 0 1 1 4 0v9.8"></path><path d="M4 10h16"></path><path d="M2 14h20v2a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4v-2z"></path></svg>
          </div>
          <div class="flow-title">3. Petugas Dapur</div>
        </div>
        <div class="flow-desc">Kitchen Display System (KDS) terurut FIFO, mekanisme penguncian pesanan (Order Lock) untuk mencegah duplikasi masak, pembaruan status 'dimasak' hingga 'siap_saji'.</div>
        <span class="flow-badge badge-amber">Peran Dapur</span>
      </div>

      <div class="flow-card purple">
        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
          <div style="background: #7c3aed; color: #ffffff; width: 22px; height: 22px; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
          </div>
          <div class="flow-title">4. Administrator</div>
        </div>
        <div class="flow-desc">Dasbor analitik omset, master data kategori & menu makanan/minuman, generator QR code meja fisik, manajemen akun staf (RBAC), serta riwayat transaksi dengan ekspor CSV.</div>
        <span class="flow-badge badge-purple">Peran Admin</span>
      </div>
    </div>

    <!-- Standar Desain & Aturan Visual -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
      <div>
        <div style="font-weight: 700; font-size: 11px; color: #0f172a; margin-bottom: 2px;">Standar Visual & Desain Sistem RestoQR</div>
        <div style="font-size: 9.5px; color: #64748b;">Kepatuhan ketat terhadap spesifikasi proyek: Tipografi Poppins Google Fonts, 0% Karakter Emoji, Palet Warna Resmi.</div>
      </div>
      <div style="display: flex; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 5px; font-size: 9px; font-weight: 600;">
          <span style="display: inline-block; width: 14px; height: 14px; background: #2563EB; border-radius: 3px;"></span> #2563EB (Primary)
        </div>
        <div style="display: flex; align-items: center; gap: 5px; font-size: 9px; font-weight: 600;">
          <span style="display: inline-block; width: 14px; height: 14px; background: #FFFFFF; border: 1px solid #cbd5e1; border-radius: 3px;"></span> #FFFFFF (Background)
        </div>
        <div style="display: flex; align-items: center; gap: 5px; font-size: 9px; font-weight: 600;">
          <span style="display: inline-block; width: 14px; height: 14px; background: #64748B; border-radius: 3px;"></span> #64748B (Muted)
        </div>
        <div style="display: flex; align-items: center; gap: 5px; font-size: 9px; font-weight: 600;">
          <span style="display: inline-block; width: 14px; height: 14px; background: #22C55E; border-radius: 3px;"></span> #22C55E (Success)
        </div>
        <div style="display: flex; align-items: center; gap: 5px; font-size: 9px; font-weight: 700; color: #dc2626;">
          <span style="display: inline-block; width: 14px; height: 14px; background: #fee2e2; border: 1px solid #fca5a5; border-radius: 3px; color: #dc2626; text-align: center; line-height: 13px; font-size: 8px;">0%</span> 0% Emoji
        </div>
      </div>
    </div>
  </div>

  <div class="page-footer">
    <div>RestoQR Nusantara - Dokumentasi Arsitektur Sistem Informasi Restoran</div>
    <div>Hak Cipta 2026 - Format Standar Rekayasa Perangkat Lunak</div>
  </div>
</div>

<!-- ============================================================== -->
<!-- HALAMAN 2: END-TO-END SWIMLANE ARCHITECTURE                  -->
<!-- ============================================================== -->
<div class="page">
  <div class="page-header">
    <div class="brand-group">
      <div class="brand-logo">
        <svg class="icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
      </div>
      <div class="brand-text">
        <h2>Diagram Alur Arsitektur End-to-End</h2>
        <span>Korelasi Multi-Jalur (Swimlane) Antar Peran & Entitas Database</span>
      </div>
    </div>
    <div class="page-meta">
      <span class="page-badge">Arsitektur Terintegrasi</span>
      <div class="page-subtitle">Halaman 2 dari 7</div>
    </div>
  </div>

  <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
    <!-- Swimlane Container -->
    <div style="border: 1.5px solid #cbd5e1; border-radius: 8px; overflow: hidden; background: #ffffff;">
      <!-- Lane 1: Pelanggan -->
      <div style="display: grid; grid-template-columns: 140px 1fr; border-bottom: 1.5px solid #e2e8f0; min-height: 38px;">
        <div style="background: #eff6ff; padding: 6px 10px; font-weight: 700; font-size: 10px; color: #1e40af; border-right: 1.5px solid #bfdbfe; display: flex; align-items: center; gap: 6px;">
          <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          PELANGGAN
        </div>
        <div style="display: flex; align-items: center; gap: 8px; padding: 5px 10px; background: #fafcff; overflow-x: hidden;">
          <div class="flow-card primary" style="padding: 4px 8px; flex: 1;">
            <div style="font-weight: 700; font-size: 9.5px; color: #1e3a8a;">Scan QR Meja Fisik</div>
            <div style="font-size: 8px; color: #64748b;">URL /order/meja/{token}</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card primary" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #1e3a8a;">Pilih Menu & Keranjang</div>
            <div style="font-size: 8px; color: #64748b;">Filter kategori & catatan rasa</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card primary" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #1e3a8a;">Checkout Tanpa Login</div>
            <div style="font-size: 8px; color: #64748b;">Input nama & submit order</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card success" style="padding: 4px 8px; flex: 1.3;">
            <div style="font-weight: 700; font-size: 9.5px; color: #166534;">Pantau Status Polling</div>
            <div style="font-size: 8px; color: #64748b;">Real-time update tahapan pesanan</div>
          </div>
        </div>
      </div>

      <!-- Lane 2: Kasir -->
      <div style="display: grid; grid-template-columns: 140px 1fr; border-bottom: 1.5px solid #e2e8f0; min-height: 38px;">
        <div style="background: #f0fdf4; padding: 6px 10px; font-weight: 700; font-size: 10px; color: #166534; border-right: 1.5px solid #bbf7d0; display: flex; align-items: center; gap: 6px;">
          <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
          KASIR (POS)
        </div>
        <div style="display: flex; align-items: center; gap: 8px; padding: 5px 10px; background: #fcfdfd;">
          <div class="flow-card success" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #166534;">Antrean Pesanan Masuk</div>
            <div style="font-size: 8px; color: #64748b;">Status menunggu_pembayaran</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card success" style="padding: 4px 8px; flex: 1.4;">
            <div style="font-weight: 700; font-size: 9.5px; color: #166534;">Modal Multi-Pembayaran</div>
            <div style="font-size: 8px; color: #64748b;">Tunai (kembalian), QRIS, Debit</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card success" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #166534;">Cetak Struk POS 78mm</div>
            <div style="font-size: 8px; color: #64748b;">Bukti transaksi sah & serahkan</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card success" style="padding: 4px 8px; flex: 1;">
            <div style="font-weight: 700; font-size: 9.5px; color: #166534;">Rekap Kasir Harian</div>
            <div style="font-size: 8px; color: #64748b;">Audit omset shift berjalan</div>
          </div>
        </div>
      </div>

      <!-- Lane 3: Dapur -->
      <div style="display: grid; grid-template-columns: 140px 1fr; border-bottom: 1.5px solid #e2e8f0; min-height: 38px;">
        <div style="background: #fffbeb; padding: 6px 10px; font-weight: 700; font-size: 10px; color: #92400e; border-right: 1.5px solid #fde68a; display: flex; align-items: center; gap: 6px;">
          <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 13.8V4a2 2 0 1 1 4 0v9.8"></path><path d="M14 13.8V4a2 2 0 1 1 4 0v9.8"></path></svg>
          PETUGAS DAPUR
        </div>
        <div style="display: flex; align-items: center; gap: 8px; padding: 5px 10px; background: #fffdfa;">
          <div class="flow-card warning" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #92400e;">KDS Display (FIFO)</div>
            <div style="font-size: 8px; color: #64748b;">Pesanan status antrean_dapur</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card warning" style="padding: 4px 8px; flex: 1.4;">
            <div style="font-weight: 700; font-size: 9.5px; color: #92400e;">Kunci Pesanan (Lock)</div>
            <div style="font-size: 8px; color: #64748b;">Anti-race-condition multi staf</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card warning" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #92400e;">Mulai Masak (dimasak)</div>
            <div style="font-size: 8px; color: #64748b;">Proses olah bahan pesanan</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card warning" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #92400e;">Selesai Masak (siap_saji)</div>
            <div style="font-size: 8px; color: #64748b;">Lepas kunci & sajikan ke meja</div>
          </div>
        </div>
      </div>

      <!-- Lane 4: Admin & Database -->
      <div style="display: grid; grid-template-columns: 140px 1fr; min-height: 38px;">
        <div style="background: #f3e8ff; padding: 6px 10px; font-weight: 700; font-size: 10px; color: #6b21a8; border-right: 1.5px solid #d8b4fe; display: flex; align-items: center; gap: 6px;">
          <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path></svg>
          ADMIN & DATABASE
        </div>
        <div style="display: flex; align-items: center; gap: 8px; padding: 5px 10px; background: #faf8fd;">
          <div class="flow-card purple" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">Master Data Menu & Meja</div>
            <div style="font-size: 8px; color: #64748b;">CRUD Menu, Meja & QR generator</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card purple" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">Manajemen Staf RBAC</div>
            <div style="font-size: 8px; color: #64748b;">Kelola akun kasir & dapur</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card purple" style="padding: 4px 8px; flex: 1.3;">
            <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">Analitik 7 Hari & Omset</div>
            <div style="font-size: 8px; color: #64748b;">Grafik penjualan & produk terlaris</div>
          </div>
          <svg width="18" height="12" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <div class="flow-card purple" style="padding: 4px 8px; flex: 1.2;">
            <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">Laporan & Ekspor CSV</div>
            <div style="font-size: 8px; color: #64748b;">Filter tanggal & unduh berkas</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Catatan Integrasi Relasional -->
    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 12px; display: flex; justify-content: space-between; align-items: center; font-size: 8.5px; color: #475569;">
      <div><strong>Integritas Transaksi:</strong> Sinkronisasi status pesanan dilakukan secara atomic menggunakan <code>DB::transaction()</code> dan penguncian baris pesanan untuk menjamin integritas data operasional.</div>
      <div style="font-weight: 700; color: #2563eb;">RestoQR Core State Engine v1.0</div>
    </div>
  </div>

  <div class="page-footer">
    <div class="footer-legend">
      <div class="legend-item"><span class="legend-dot" style="background: #2563eb;"></span> Pelanggan</div>
      <div class="legend-item"><span class="legend-dot" style="background: #22c55e;"></span> Kasir POS</div>
      <div class="legend-item"><span class="legend-dot" style="background: #d97706;"></span> Kitchen KDS</div>
      <div class="legend-item"><span class="legend-dot" style="background: #7c3aed;"></span> Administrator</div>
    </div>
    <div>Halaman 2 dari 7 - Diagram Swimlane Sistem</div>
  </div>
</div>

<!-- ============================================================== -->
<!-- HALAMAN 3: FLOWCHART 1 - ALUR PEMESANAN PELANGGAN            -->
<!-- ============================================================== -->
<div class="page">
  <div class="page-header">
    <div class="brand-group">
      <div class="brand-logo">
        <svg class="icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
      </div>
      <div class="brand-text">
        <h2>Flowchart 1: Alur Pemesanan Pelanggan (Customer Journey)</h2>
        <span>Pemesanan Mandiri Tanpa Registrasi via Pemindaian QR Code Meja</span>
      </div>
    </div>
    <div class="page-meta">
      <span class="page-badge">Modul Pelanggan</span>
      <div class="page-subtitle">Halaman 3 dari 7</div>
    </div>
  </div>

  <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
    <!-- Step Row 1 -->
    <div class="grid-5">
      <div class="flow-card primary">
        <span class="flow-step-num">1</span>
        <div class="flow-title">Scan QR Meja Fisik</div>
        <div class="flow-desc">Pelanggan memindai stiker QR pada meja restoran melalui kamera smartphone.</div>
        <span class="flow-badge badge-blue">Awal Pemesanan</span>
      </div>

      <div class="flow-card" style="border: 2px dashed #3b82f6; background: #f8fbff;">
        <span class="flow-step-num" style="background: #3b82f6;">?</span>
        <div class="flow-title">Validasi Token Meja</div>
        <div class="flow-desc">Sistem memverifikasi apakah <code>qr_token</code> valid dan meja aktif di basis data.</div>
        <div style="display: flex; gap: 4px; margin-top: 4px;">
          <span class="flow-badge badge-green">Valid: Lanjut</span>
          <span class="flow-badge badge-red">Invalid: Error 404</span>
        </div>
      </div>

      <div class="flow-card primary">
        <span class="flow-step-num">2</span>
        <div class="flow-title">Katalog Menu Terbuka</div>
        <div class="flow-desc">Sistem memuat daftar menu makanan & minuman beserta foto, harga, dan filter kategori.</div>
        <span class="flow-badge badge-blue">/order/meja/{token}</span>
      </div>

      <div class="flow-card primary">
        <span class="flow-step-num">3</span>
        <div class="flow-title">Eksplorasi & Pencarian</div>
        <div class="flow-desc">Pelanggan mencari menu, memfilter kategori, serta melihat deskripsi detail hidangan.</div>
        <span class="flow-badge badge-blue">Filter Kategori</span>
      </div>

      <div class="flow-card primary">
        <span class="flow-step-num">4</span>
        <div class="flow-title">Tambah ke Keranjang</div>
        <div class="flow-desc">Pelanggan menentukan kuantitas serta memasukkan catatan khusus (e.g. tanpa cabai).</div>
        <span class="flow-badge badge-blue">Catatan Khusus</span>
      </div>
    </div>

    <!-- Divider Arrow Row -->
    <div style="text-align: right; padding-right: 40px;">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg>
    </div>

    <!-- Step Row 2 -->
    <div class="grid-5">
      <div class="flow-card primary">
        <span class="flow-step-num">5</span>
        <div class="flow-title">Halaman Checkout</div>
        <div class="flow-desc">Review rincian pesanan, nomor meja, total belanja, dan form nama pelanggan.</div>
        <span class="flow-badge badge-blue">Guest Checkout</span>
      </div>

      <div class="flow-card warning">
        <span class="flow-step-num" style="background: #d97706;">6</span>
        <div class="flow-title">Submit Pesanan (DB)</div>
        <div class="flow-desc">Membuat record di <code>orders</code> dan <code>order_items</code>. Status: <code>menunggu_pembayaran</code>.</div>
        <span class="flow-badge badge-amber">DB Transaction</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #22c55e;">7</span>
        <div class="flow-title">Redirect ke Tracker</div>
        <div class="flow-desc">Dialihkan otomatis ke <code>/order/status/{order_code}</code> dengan nomor pesanan unik.</div>
        <span class="flow-badge badge-green">Order Code Unik</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #22c55e;">8</span>
        <div class="flow-title">Pelacakan Real-Time</div>
        <div class="flow-desc">Polling otomatis setiap interval detik untuk memantau perubahan status tanpa reload.</div>
        <span class="flow-badge badge-green">Polling Status</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #166534;">9</span>
        <div class="flow-title">Pesanan Disajikan</div>
        <div class="flow-desc">Status beralih ke <code>siap_saji</code>. Pramusaji mengantar hidangan ke nomor meja.</div>
        <span class="flow-badge badge-green">Pemesanan Selesai</span>
      </div>
    </div>

    <!-- Info Box -->
    <div style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: 6px; padding: 6px 12px; font-size: 8.5px; color: #1e40af; display: flex; justify-content: space-between; align-items: center;">
      <div><strong>Keunggulan Guest Ordering:</strong> Pelanggan tidak dibebankan pembuatan akun atau login sandi. Cukup scan QR code dan mengisi nama, pesanan langsung terhubung akurat dengan nomor meja fisik.</div>
      <div style="font-weight: 700;">Zero Friction Ordering</div>
    </div>
  </div>

  <div class="page-footer">
    <div>RestoQR Nusantara - Diagram Alur Pemesanan Mandiri Pelanggan</div>
    <div>Halaman 3 dari 7</div>
  </div>
</div>

<!-- ============================================================== -->
<!-- HALAMAN 4: FLOWCHART 2 - ALUR KASIR & MANAJEMEN PEMBAYARAN    -->
<!-- ============================================================== -->
<div class="page">
  <div class="page-header">
    <div class="brand-group">
      <div class="brand-logo" style="background: #22c55e;">
        <svg class="icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
      </div>
      <div class="brand-text">
        <h2>Flowchart 2: Alur Kasir & Manajemen Pembayaran (Cashier POS)</h2>
        <span>Verifikasi Pembayaran Multi-Metode & Pencetakan Struk Thermal POS</span>
      </div>
    </div>
    <div class="page-meta">
      <span class="page-badge" style="background: #f0fdf4; color: #166534; border-color: #bbf7d0;">Modul Kasir</span>
      <div class="page-subtitle">Halaman 4 dari 7</div>
    </div>
  </div>

  <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
    <!-- Step Row 1 -->
    <div class="grid-4">
      <div class="flow-card success">
        <span class="flow-step-num" style="background: #22c55e;">1</span>
        <div class="flow-title">Login Dashboard Kasir</div>
        <div class="flow-desc">Kasir mengautentikasi akun ke <code>/kasir/orders</code>. Dilindungi RBAC RoleMiddleware.</div>
        <span class="flow-badge badge-green">Autentikasi Kasir</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #22c55e;">2</span>
        <div class="flow-title">Monitoring Antrean Masuk</div>
        <div class="flow-desc">Melihat daftar pesanan baru dengan status <code>menunggu_pembayaran</code> terurut waktu.</div>
        <span class="flow-badge badge-green">Antrean Aktif</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #22c55e;">3</span>
        <div class="flow-title">Buka Modal Pembayaran</div>
        <div class="flow-desc">Klik tombol "Proses Pembayaran" untuk menampilkan ringkasan tagihan & menu pesanan.</div>
        <span class="flow-badge badge-green">Modal POS Kasir</span>
      </div>

      <div class="flow-card" style="border: 2px dashed #22c55e; background: #f0fdf4;">
        <span class="flow-step-num" style="background: #22c55e;">?</span>
        <div class="flow-title">Pemilihan Metode Bayar</div>
        <div class="flow-desc">Kasir memilih opsi metode pembayaran yang disepakati bersama pelanggan.</div>
        <span class="flow-badge badge-green">Pilihan 3 Metode</span>
      </div>
    </div>

    <!-- Branching 3 Opsi Pembayaran -->
    <div class="grid-3" style="margin: 4px 0;">
      <div class="flow-card" style="border-left: 4px solid #2563eb; background: #f8fafc;">
        <div style="font-weight: 700; font-size: 10px; color: #1e3a8a;">Metode A: Pembayaran Tunai</div>
        <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">
          Kasir memasukkan jumlah uang tunai yang diterima dari pelanggan. Sistem memvalidasi uang >= total tagihan dan menghitung uang kembalian secara presisi.
        </div>
        <span class="flow-badge badge-blue">Kalkulasi Kembalian</span>
      </div>

      <div class="flow-card" style="border-left: 4px solid #22c55e; background: #f8fafc;">
        <div style="font-weight: 700; font-size: 10px; color: #166534;">Metode B: Pembayaran QRIS</div>
        <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">
          Pelanggan memindai barcode QRIS restoran via e-wallet / mobile banking. Kasir memverifikasi saldo masuk sebelum melakukan konfirmasi pembayaran.
        </div>
        <span class="flow-badge badge-green">Verifikasi Saldo Masuk</span>
      </div>

      <div class="flow-card" style="border-left: 4px solid #7c3aed; background: #f8fafc;">
        <div style="font-weight: 700; font-size: 10px; color: #6b21a8;">Metode C: Kartu Debit</div>
        <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">
          Pelanggan menggesek / tap kartu debit pada mesin EDC kasir. Kasir memasukkan nomor persetujuan / referensi transaksi EDC ke dalam formulir.
        </div>
        <span class="flow-badge badge-purple">Mesin EDC Restoran</span>
      </div>
    </div>

    <!-- Step Row 2: Konfirmasi & Cetak -->
    <div class="grid-4">
      <div class="flow-card warning">
        <span class="flow-step-num" style="background: #d97706;">4</span>
        <div class="flow-title">Simpan Transaksi (DB)</div>
        <div class="flow-desc">Membuat record di <code>payments</code>, memperbarui status pesanan menjadi <code>antrean_dapur</code>.</div>
        <span class="flow-badge badge-amber">DB::transaction</span>
      </div>

      <div class="flow-card primary">
        <span class="flow-step-num">5</span>
        <div class="flow-title">Kirim ke Layar Dapur</div>
        <div class="flow-desc">Pesanan yang telah lunas otomatis muncul seketika pada antrean Kitchen Display System.</div>
        <span class="flow-badge badge-blue">KDS Ingestion</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #22c55e;">6</span>
        <div class="flow-title">Cetak Struk Thermal 78mm</div>
        <div class="flow-desc">Sistem memicu window print format struk thermal standar kasir dengan barcode & rincian resmi.</div>
        <span class="flow-badge badge-green">Thermal Receipt</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #166534;">7</span>
        <div class="flow-title">Rekap Harian Kasir</div>
        <div class="flow-desc">Setiap transaksi terangkum pada rekapitulasi harian kasir untuk rekonsiliasi kas di akhir shift.</div>
        <span class="flow-badge badge-green">Shift Reconciliation</span>
      </div>
    </div>

    <!-- Alert Keamanan Kasir -->
    <div style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 6px; padding: 6px 12px; font-size: 8.5px; color: #166534; display: flex; justify-content: space-between; align-items: center;">
      <div><strong>Validasi Transaksi Ketat:</strong> Sistem menolak konfirmasi jika jumlah uang tunai yang diinput kasir kurang dari total belanja, mencegah selisih kas fisik.</div>
      <div style="font-weight: 700;">Anti Under-Payment Guard</div>
    </div>
  </div>

  <div class="page-footer">
    <div>RestoQR Nusantara - Diagram Alur Kasir & Manajemen Pembayaran POS</div>
    <div>Halaman 4 dari 7</div>
  </div>
</div>

<!-- ============================================================== -->
<!-- HALAMAN 5: FLOWCHART 3 - KDS & ORDER LOCKING MECHANISM        -->
<!-- ============================================================== -->
<div class="page">
  <div class="page-header">
    <div class="brand-group">
      <div class="brand-logo" style="background: #d97706;">
        <svg class="icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 13.8V4a2 2 0 1 1 4 0v9.8"></path><path d="M14 13.8V4a2 2 0 1 1 4 0v9.8"></path><path d="M4 10h16"></path></svg>
      </div>
      <div class="brand-text">
        <h2>Flowchart 3: Kitchen Display System (KDS) & Order Locking Mechanism</h2>
        <span>Antrean Masak FIFO & Mekanisme Penguncian Pesanan Anti Race-Condition</span>
      </div>
    </div>
    <div class="page-meta">
      <span class="page-badge" style="background: #fffbeb; color: #92400e; border-color: #fde68a;">Modul Dapur</span>
      <div class="page-subtitle">Halaman 5 dari 7</div>
    </div>
  </div>

  <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
    <!-- Step Row 1: KDS & Claim -->
    <div class="grid-4">
      <div class="flow-card warning">
        <span class="flow-step-num" style="background: #d97706;">1</span>
        <div class="flow-title">Login Antarmuka KDS</div>
        <div class="flow-desc">Petugas dapur membuka dashboard <code>/dapur</code>. Sistem menampilkan kartu pesanan secara FIFO.</div>
        <span class="flow-badge badge-amber">FIFO Order Board</span>
      </div>

      <div class="flow-card warning">
        <span class="flow-step-num" style="background: #d97706;">2</span>
        <div class="flow-title">Analisis Kartu Pesanan</div>
        <div class="flow-desc">Petugas meninjau item menu, nomor meja, kuantitas, dan catatan khusus pesanan.</div>
        <span class="flow-badge badge-amber">Status antrean_dapur</span>
      </div>

      <div class="flow-card warning">
        <span class="flow-step-num" style="background: #d97706;">3</span>
        <div class="flow-title">Petugas Klik "Ambil Pesanan"</div>
        <div class="flow-desc">Aksi klaim pesanan untuk dikerjakan secara eksklusif oleh staf dapur bersangkutan.</div>
        <span class="flow-badge badge-amber">Claim / Lock Request</span>
      </div>

      <div class="flow-card" style="border: 2px dashed #d97706; background: #fffdfa;">
        <span class="flow-step-num" style="background: #d97706;">?</span>
        <div class="flow-title">Verifikasi Kunci (order_locks)</div>
        <div class="flow-desc">Pengecekan apakah pesanan sudah dikunci staf lain pada tabel <code>order_locks</code>.</div>
        <div style="display: flex; gap: 4px; margin-top: 4px;">
          <span class="flow-badge badge-red">Terkunci: Ditolak</span>
          <span class="flow-badge badge-green">Tersedia: Kunci</span>
        </div>
      </div>
    </div>

    <!-- Mekanisme Anti-Race-Condition Highlight -->
    <div class="grid-2" style="margin: 4px 0;">
      <div class="flow-card danger" style="padding: 6px 12px;">
        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
          <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
          <div class="flow-title" style="color: #991b1b;">Skenario A: Pesanan Telah Dikunci Petugas Lain</div>
        </div>
        <div class="flow-desc" style="font-size: 8.5px;">
          Jika staf dapur lain telah mengunci pesanan terlebih dahulu, sistem menampilkan label indikator: <strong>"Sedang Dikerjakan oleh [Nama Petugas]"</strong> dan menonaktifkan tombol klaim. Hal ini secara mutlak mencegah duplikasi pengerjaan dan pemborosan bahan baku (Anti Race-Condition).
        </div>
      </div>

      <div class="flow-card success" style="padding: 6px 12px;">
        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
          <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="9 11 12 14 22 4"></polyline></svg>
          <div class="flow-title" style="color: #166534;">Skenario B: Penguncian Berhasil Dibuat</div>
        </div>
        <div class="flow-desc" style="font-size: 8.5px;">
          Sistem mencatat entri baru pada tabel <code>order_locks</code> (order_id, user_id, locked_at, status: locked). Tombol aksi di kartu pesanan beralih menjadi <strong>"Mulai Masak"</strong> khusus bagi petugas yang memegang kunci aktif.
        </div>
      </div>
    </div>

    <!-- Step Row 2: Masak & Selesai -->
    <div class="grid-4">
      <div class="flow-card warning">
        <span class="flow-step-num" style="background: #d97706;">4</span>
        <div class="flow-title">Aksi "Mulai Masak"</div>
        <div class="flow-desc">Status pesanan diubah menjadi <code>dimasak</code>. Status di layar pelanggan ter-update otomatis.</div>
        <span class="flow-badge badge-amber">Status: dimasak</span>
      </div>

      <div class="flow-card warning">
        <span class="flow-step-num" style="background: #d97706;">5</span>
        <div class="flow-title">Proses Olah & Masak</div>
        <div class="flow-desc">Petugas dapur memasak seluruh menu pesanan sesuai pedoman resep dan catatan khusus.</div>
        <span class="flow-badge badge-amber">Kitchen Cooking</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #22c55e;">6</span>
        <div class="flow-title">Aksi "Selesai Masak"</div>
        <div class="flow-desc">Status pesanan berubah ke <code>siap_saji</code>. Kunci di <code>order_locks</code> dilepaskan.</div>
        <span class="flow-badge badge-green">Status: siap_saji</span>
      </div>

      <div class="flow-card success">
        <span class="flow-step-num" style="background: #166534;">7</span>
        <div class="flow-title">Penyajian ke Meja</div>
        <div class="flow-desc">Pramusaji mengantar pesanan ke meja pelanggan. Pesanan ditandai selesai (<code>selesai</code>).</div>
        <span class="flow-badge badge-green">Pramusaji Mengantar</span>
      </div>
    </div>

    <!-- Info Box -->
    <div style="background: #fffbeb; border: 1.5px solid #fde68a; border-radius: 6px; padding: 6px 12px; font-size: 8.5px; color: #92400e; display: flex; justify-content: space-between; align-items: center;">
      <div><strong>Stabilitas Operasional Dapur:</strong> Urutan pengerjaan berbasis waktu masuk pesanan (FIFO) menjamin pelanggan yang datang lebih awal dilayani terlebih dahulu secara adil dan transparan.</div>
      <div style="font-weight: 700;">Fair Queue Management</div>
    </div>
  </div>

  <div class="page-footer">
    <div>RestoQR Nusantara - Diagram Alur Kitchen Display System & Mekanisme Penguncian Pesanan</div>
    <div>Halaman 5 dari 7</div>
  </div>
</div>

<!-- ============================================================== -->
<!-- HALAMAN 6: FLOWCHART 4 - ALUR ADMINISTRATOR                   -->
<!-- ============================================================== -->
<div class="page">
  <div class="page-header">
    <div class="brand-group">
      <div class="brand-logo" style="background: #7c3aed;">
        <svg class="icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
      </div>
      <div class="brand-text">
        <h2>Flowchart 4: Alur Administrator & Manajemen Sistem (Admin Workflow)</h2>
        <span>Pengelolaan Master Data, Meja, QR Code, Manajemen Staf & Laporan Transaksi</span>
      </div>
    </div>
    <div class="page-meta">
      <span class="page-badge" style="background: #f3e8ff; color: #6b21a8; border-color: #d8b4fe;">Modul Admin</span>
      <div class="page-subtitle">Halaman 6 dari 7</div>
    </div>
  </div>

  <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
    <!-- Step Row 1: Login & Modul Utama -->
    <div class="grid-5">
      <div class="flow-card purple">
        <span class="flow-step-num" style="background: #7c3aed;">1</span>
        <div class="flow-title">Login Administrator</div>
        <div class="flow-desc">Masuk melalui <code>/login</code> dengan akun ber-role <code>admin</code>. Dilindungi RoleMiddleware.</div>
        <span class="flow-badge badge-purple">Role Admin</span>
      </div>

      <div class="flow-card purple">
        <span class="flow-step-num" style="background: #7c3aed;">2</span>
        <div class="flow-title">Dasbor Analitik</div>
        <div class="flow-desc">Statistik omset, pesanan hari ini, meja aktif, menu terlaris, dan diagram tren 7 hari.</div>
        <span class="flow-badge badge-purple">Ringkasan KPI</span>
      </div>

      <div class="flow-card purple">
        <span class="flow-step-num" style="background: #7c3aed;">3</span>
        <div class="flow-title">Master Kategori & Menu</div>
        <div class="flow-desc">CRUD Kategori makanan/minuman, upload foto menu, input harga, toggle ketersediaan stok.</div>
        <span class="flow-badge badge-purple">CRUD Menu & Foto</span>
      </div>

      <div class="flow-card purple">
        <span class="flow-step-num" style="background: #7c3aed;">4</span>
        <div class="flow-title">Master Meja & QR Code</div>
        <div class="flow-desc">Tambah meja fisik, kapasitas, otomatis generate token & SVG QR Code siap unduh/cetak.</div>
        <span class="flow-badge badge-purple">Auto QR Generator</span>
      </div>

      <div class="flow-card purple">
        <span class="flow-step-num" style="background: #7c3aed;">5</span>
        <div class="flow-title">Manajemen Staf RBAC</div>
        <div class="flow-desc">Tambah akun kasir & dapur, ubah sandi, proteksi tidak bisa menghapus akun sendiri.</div>
        <span class="flow-badge badge-purple">User Safety Guard</span>
      </div>
    </div>

    <!-- Alur Detail Modul Laporan & Ekspor -->
    <div style="background: #faf5ff; border: 1.5px solid #d8b4fe; border-radius: 8px; padding: 10px 14px; margin: 4px 0;">
      <div style="font-weight: 700; font-size: 11px; color: #581c87; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        Alur Modul Laporan Riwayat Transaksi & Ekspor Data
      </div>
      <div class="grid-4">
        <div style="background: #ffffff; border: 1px solid #e9d5ff; border-radius: 6px; padding: 6px 10px;">
          <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">1. Filter Rentang Waktu</div>
          <div style="font-size: 8px; color: #64748b;">Admin memilih tanggal mulai & tanggal akhir transaksi.</div>
        </div>
        <div style="background: #ffffff; border: 1px solid #e9d5ff; border-radius: 6px; padding: 6px 10px;">
          <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">2. Filter Status Pembayaran</div>
          <div style="font-size: 8px; color: #64748b;">Opsi filter status: Semua, Lunas (paid), atau Pending.</div>
        </div>
        <div style="background: #ffffff; border: 1px solid #e9d5ff; border-radius: 6px; padding: 6px 10px;">
          <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">3. Agregasi & Ringkasan</div>
          <div style="font-size: 8px; color: #64748b;">Kalkulasi otomatis total pendapatan dan jumlah pesanan.</div>
        </div>
        <div style="background: #ffffff; border: 1px solid #e9d5ff; border-radius: 6px; padding: 6px 10px;">
          <div style="font-weight: 700; font-size: 9.5px; color: #6b21a8;">4. Ekspor File CSV</div>
          <div style="font-size: 8px; color: #64748b;">Unduh berkas spreadsheet CSV untuk audit akuntansi.</div>
        </div>
      </div>
    </div>

    <!-- Diagram Meja Generator -->
    <div class="grid-2">
      <div class="flow-card primary" style="padding: 6px 10px;">
        <div style="font-weight: 700; font-size: 10px; color: #1e3a8a;">Siklus Master Meja & QR Code Generator</div>
        <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">
          Saat admin membuat data meja baru di <code>/admin/tables</code>, sistem secara otomatis meng-generate <code>qr_token</code> unik (UUID aman) dan merender gambar QR Code berformat SVG vektor yang disimpan pada direktori publik untuk dicetak pada akrilik meja fisik.
        </div>
      </div>
      <div class="flow-card purple" style="padding: 6px 10px;">
        <div style="font-weight: 700; font-size: 10px; color: #6b21a8;">Proteksi Keamanan Akun Administrator</div>
        <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">
          Pengendalian hapus pengguna dilengkapi filter penjaga: Administrator yang sedang aktif login tidak diizinkan menghapus akunnya sendiri demi menjamin keberlangsungan akses sistem manajemen (Self-Deletion Prevention).
        </div>
      </div>
    </div>

    <!-- Info Box -->
    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 12px; font-size: 8.5px; color: #475569; display: flex; justify-content: space-between; align-items: center;">
      <div><strong>Kontrol Terpusat:</strong> Seluruh konfigurasi operasional restoran berada dalam satu dasbor terpadu yang aman, responsif, dan mudah dioperasikan.</div>
      <div style="font-weight: 700; color: #7c3aed;">Full Operational Control</div>
    </div>
  </div>

  <div class="page-footer">
    <div>RestoQR Nusantara - Diagram Alur Administrator & Manajemen Sistem</div>
    <div>Halaman 6 dari 7</div>
  </div>
</div>

<!-- ============================================================== -->
<!-- HALAMAN 7: ORDER LIFECYCLE & ROLE AUTHORIZATION MATRIX       -->
<!-- ============================================================== -->
<div class="page">
  <div class="page-header">
    <div class="brand-group">
      <div class="brand-logo" style="background: #0f172a;">
        <svg class="icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
      </div>
      <div class="brand-text">
        <h2>Diagram Transisi Status Pesanan & Matriks Akses Multi-Peran</h2>
        <span>Finite State Machine (FSM) Pesanan & Kebijakan Hak Akses (RBAC)</span>
      </div>
    </div>
    <div class="page-meta">
      <span class="page-badge" style="background: #f1f5f9; color: #334155; border-color: #cbd5e1;">State Machine</span>
      <div class="page-subtitle">Halaman 7 dari 7</div>
    </div>
  </div>

  <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
    <!-- State Progression Visual -->
    <div style="background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 10px 14px;">
      <div style="font-weight: 700; font-size: 11px; color: #0f172a; margin-bottom: 8px;">
        Siklus Hidup Status Pesanan (Order State Machine)
      </div>
      <div style="display: flex; align-items: center; justify-content: space-between; position: relative;">
        <!-- State 1 -->
        <div style="text-align: center; flex: 1;">
          <div style="background: #eff6ff; border: 1.5px solid #3b82f6; border-radius: 6px; padding: 6px; color: #1e40af;">
            <div style="font-weight: 800; font-size: 10px;">menunggu_pembayaran</div>
            <div style="font-size: 7.5px; color: #64748b; margin-top: 2px;">Inisiasi oleh Pelanggan</div>
          </div>
          <div style="font-size: 8px; font-weight: 600; color: #2563eb; margin-top: 4px;">Tahap 1: Pemesanan</div>
        </div>

        <svg width="24" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>

        <!-- State 2 -->
        <div style="text-align: center; flex: 1;">
          <div style="background: #f0fdf4; border: 1.5px solid #22c55e; border-radius: 6px; padding: 6px; color: #166534;">
            <div style="font-weight: 800; font-size: 10px;">antrean_dapur</div>
            <div style="font-size: 7.5px; color: #64748b; margin-top: 2px;">Dibayar & Dikonfirmasi Kasir</div>
          </div>
          <div style="font-size: 8px; font-weight: 600; color: #22c55e; margin-top: 4px;">Tahap 2: Lunas & KDS</div>
        </div>

        <svg width="24" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>

        <!-- State 3 -->
        <div style="text-align: center; flex: 1;">
          <div style="background: #fffbeb; border: 1.5px solid #d97706; border-radius: 6px; padding: 6px; color: #92400e;">
            <div style="font-weight: 800; font-size: 10px;">dimasak</div>
            <div style="font-size: 7.5px; color: #64748b; margin-top: 2px;">Dikunci & Dimasak Staf Dapur</div>
          </div>
          <div style="font-size: 8px; font-weight: 600; color: #d97706; margin-top: 4px;">Tahap 3: Pengerjaan</div>
        </div>

        <svg width="24" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>

        <!-- State 4 -->
        <div style="text-align: center; flex: 1;">
          <div style="background: #eff6ff; border: 1.5px solid #2563eb; border-radius: 6px; padding: 6px; color: #1e3a8a;">
            <div style="font-weight: 800; font-size: 10px;">siap_saji</div>
            <div style="font-size: 7.5px; color: #64748b; margin-top: 2px;">Masakan Selesai Diolah</div>
          </div>
          <div style="font-size: 8px; font-weight: 600; color: #2563eb; margin-top: 4px;">Tahap 4: Siap Antar</div>
        </div>

        <svg width="24" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>

        <!-- State 5 -->
        <div style="text-align: center; flex: 1;">
          <div style="background: #ecfdf5; border: 1.5px solid #059669; border-radius: 6px; padding: 6px; color: #065f46;">
            <div style="font-weight: 800; font-size: 10px;">selesai</div>
            <div style="font-size: 7.5px; color: #64748b; margin-top: 2px;">Disajikan ke Meja Pelanggan</div>
          </div>
          <div style="font-size: 8px; font-weight: 600; color: #059669; margin-top: 4px;">Tahap 5: Tuntas</div>
        </div>
      </div>
      <!-- Exception Path -->
      <div style="margin-top: 8px; padding-top: 6px; border-top: 1px dashed #e2e8f0; display: flex; justify-content: space-between; align-items: center; font-size: 8.5px;">
        <div style="color: #64748b;"><strong>Jalur Eksepsi:</strong> Pesanan dapat dialihkan ke status <code>dibatalkan</code> oleh Kasir/Admin jika pelanggan membatalkan pesanan sebelum pembayaran.</div>
        <span class="flow-badge badge-red">Status: dibatalkan</span>
      </div>
    </div>

    <!-- Matriks Otorisasi RBAC Table -->
    <div style="background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 8px; overflow: hidden;">
      <div style="background: #f8fafc; padding: 6px 12px; font-weight: 700; font-size: 10px; color: #0f172a; border-bottom: 1px solid #cbd5e1;">
        Matriks Otorisasi Peran & Hak Akses Fitur (Role-Based Access Control)
      </div>
      <table style="width: 100%; border-collapse: collapse; font-size: 8.5px; text-align: left;">
        <thead>
          <tr style="background: #f1f5f9; color: #334155; border-bottom: 1px solid #cbd5e1;">
            <th style="padding: 5px 10px;">Fitur & Endpoint Sistem</th>
            <th style="padding: 5px 8px; text-align: center;">Pelanggan (Guest)</th>
            <th style="padding: 5px 8px; text-align: center;">Kasir</th>
            <th style="padding: 5px 8px; text-align: center;">Petugas Dapur</th>
            <th style="padding: 5px 8px; text-align: center;">Administrator</th>
          </tr>
        </thead>
        <tbody>
          <tr style="border-bottom: 1px solid #e2e8f0;">
            <td style="padding: 4px 10px; font-weight: 600;">Scan QR, Menu Catalog & Checkout</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan (Publik)</td>
            <td style="padding: 4px 8px; text-align: center; color: #64748b;">-</td>
            <td style="padding: 4px 8px; text-align: center; color: #64748b;">-</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan</td>
          </tr>
          <tr style="border-bottom: 1px solid #e2e8f0; background: #fafcff;">
            <td style="padding: 4px 10px; font-weight: 600;">Pelacakan Status Pesanan (/order/status/{code})</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan (Polling)</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan</td>
          </tr>
          <tr style="border-bottom: 1px solid #e2e8f0;">
            <td style="padding: 4px 10px; font-weight: 600;">Verifikasi Pembayaran & Struk (/kasir/*)</td>
            <td style="padding: 4px 8px; text-align: center; color: #dc2626; font-weight: 700;">Ditolak (403)</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan Penuh</td>
            <td style="padding: 4px 8px; text-align: center; color: #dc2626; font-weight: 700;">Ditolak (403)</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan</td>
          </tr>
          <tr style="border-bottom: 1px solid #e2e8f0; background: #fafcff;">
            <td style="padding: 4px 10px; font-weight: 600;">Kitchen Display System & Order Lock (/dapur/*)</td>
            <td style="padding: 4px 8px; text-align: center; color: #dc2626; font-weight: 700;">Ditolak (403)</td>
            <td style="padding: 4px 8px; text-align: center; color: #dc2626; font-weight: 700;">Ditolak (403)</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan Penuh</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan</td>
          </tr>
          <tr>
            <td style="padding: 4px 10px; font-weight: 600;">Master Data, Staf & Laporan Ekspor (/admin/*)</td>
            <td style="padding: 4px 8px; text-align: center; color: #dc2626; font-weight: 700;">Ditolak (403)</td>
            <td style="padding: 4px 8px; text-align: center; color: #dc2626; font-weight: 700;">Ditolak (403)</td>
            <td style="padding: 4px 8px; text-align: center; color: #dc2626; font-weight: 700;">Ditolak (403)</td>
            <td style="padding: 4px 8px; text-align: center; color: #166534; font-weight: 700;">Diizinkan Penuh</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Penutup Verifikasi Mutu -->
    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 12px; font-size: 8.5px; color: #475569; display: flex; justify-content: space-between; align-items: center;">
      <div><strong>Verifikasi Kualitas:</strong> Sistem telah melalui 109 unit & feature tests terotomatisasi dengan 418 asersi valid dan kepatuhan 100% PSR-12 kode Pint.</div>
      <div style="font-weight: 700; color: #22c55e;">109/109 Tests Passed</div>
    </div>
  </div>

  <div class="page-footer">
    <div>RestoQR Nusantara - Diagram Transisi State & Matriks Otorisasi RBAC</div>
    <div>Halaman 7 dari 7 (Akhir Dokumen)</div>
  </div>
</div>

</body>
</html>
"""

def generate_pdf():
    html_path = "/tmp/flowchart_document.html"
    public_pdf = "/Users/laodesaady/Documents/Documents - MacBook Pro Laode/jokiit/WEBSITE/client-1990/public/docs/flowchart-sistem-restoqr.pdf"
    root_pdf = "/Users/laodesaady/Documents/Documents - MacBook Pro Laode/jokiit/WEBSITE/client-1990/FLOWCHART_SISTEM_RESTOQR.pdf"

    # Write HTML file
    with open(html_path, "w", encoding="utf-8") as f:
        f.write(HTML_CONTENT)
    print(f"HTML file written to {html_path}")

    # Run Chrome Headless to compile PDF
    chrome_path = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
    cmd = [
        chrome_path,
        "--headless=new",
        "--disable-gpu",
        "--no-pdf-header-footer",
        "--disable-extensions",
        "--disable-background-networking",
        "--disable-sync",
        "--disable-default-apps",
        "--no-sandbox",
        f"--print-to-pdf={public_pdf}",
        html_path
    ]

    print("Running Chrome Headless PDF export...")
    result = subprocess.run(cmd, stdout=subprocess.PIPE, stderr=subprocess.PIPE)
    
    # Check if PDF created
    if not os.path.exists(public_pdf):
        print("Error: PDF was not generated:", result.stderr.decode('utf-8'))
        return False

    file_size = os.path.getsize(public_pdf)
    print(f"PDF generated successfully at {public_pdf} ({file_size} bytes)")

    # Verify with pypdf
    reader = pypdf.PdfReader(public_pdf)
    num_pages = len(reader.pages)
    print(f"Total pages in PDF: {num_pages}")

    # Copy to workspace root
    import shutil
    shutil.copy2(public_pdf, root_pdf)
    print(f"Copied to workspace root: {root_pdf}")

    return True

if __name__ == "__main__":
    success = generate_pdf()
    if not success:
        exit(1)

