<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - TopScore</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Russo+One&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f5f5f0;
            display: flex;
            justify-content: center;
            padding: 20px;
            color: #2c2c2c;
        }

        .slip {
            width: 210mm;
            /*min-height: 297mm;*/
			min-height: 270mm;
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        /* ═══════════════════════════════════════
           HEADER — V4 style, light mode
           ═══════════════════════════════════════ */
        .slip::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2d6a4f, #40916c, #2d6a4f);
        }

        .header-area {
            padding: 24px 22mm 16px;
            border-bottom: 1px solid #e8e8e8;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-left img {
            height: 26px;
        }

        .header-left .title {
            font-family: 'Russo One', sans-serif;
            font-size: 26px;
            font-weight: 400;
            color: #1a1a1a;
            letter-spacing: 3px;
        }

        .period-badge {
            background: rgba(45, 106, 79, 0.08);
            border: 1px solid rgba(45, 106, 79, 0.25);
            padding: 5px 16px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            color: #2d6a4f;
            letter-spacing: 1px;
        }

        .header-address {
            font-size: 7.5px;
            color: #999;
            margin-top: 8px;
            letter-spacing: 0.3px;
        }

        /* ═══════════════════════════════════════
           BODY — V2 style, minimalist clean
           ═══════════════════════════════════════ */
        .content {
            padding: 20px 22mm 20mm;
        }

        /* Section labels with trailing line */
        .section-label {
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 2.5px;
            color: #2d6a4f;
            text-transform: uppercase;
            margin-bottom: 10px;
            padding: 7px 12px;
            background: rgba(45, 106, 79, 0.06);
            border-radius: 4px;
        }

        /* Employee Info */
        .emp-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 32px;
            margin-bottom: 20px;
        }

        .emp-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .emp-item .lbl {
            font-size: 8.5px;
            color: #999;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .emp-item .val {
            font-size: 9px;
            font-weight: 600;
            color: #2c2c2c;
            text-align: right;
        }

        /* Finance columns */
        .fin-cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 16px;
        }

        table.fin {
            width: 100%;
            border-collapse: collapse;
        }

        table.fin td {
            padding: 4px 0;
            font-size: 8.5px;
            border-bottom: 1px solid #f5f5f5;
        }

        table.fin td:first-child {
            color: #666;
            font-weight: 400;
        }

        table.fin td:last-child {
            text-align: right;
            font-weight: 600;
            color: #2c2c2c;
            font-variant-numeric: tabular-nums;
        }

        .total-row td {
            border-top: 1.5px solid #2c2c2c !important;
            border-bottom: none !important;
            font-weight: 700 !important;
            font-size: 9.5px !important;
            padding-top: 8px !important;
            color: #2c2c2c !important;
        }

        /* THP */
        .thp {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            border: none;
            border-radius: 8px;
            padding: 16px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            box-shadow: 0 4px 12px rgba(45, 106, 79, 0.2);
        }

        .thp-label {
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.85);
            letter-spacing: 2px;
        }

        .thp-amount {
            font-size: 22px;
            font-weight: 800;
            color: #fff;
        }

        /* Fasilitas */
        .fas-table {
            width: 55%;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }

        .sign-block {
            text-align: center;
            min-width: 170px;
        }

        .sign-date {
            font-size: 8.5px;
            color: #888;
            margin-bottom: 48px;
        }

        .sign-line {
            width: 140px;
            border-top: 1px solid #2c2c2c;
            margin: 0 auto 3px;
        }

        .sign-name {
            font-size: 9px;
            font-weight: 700;
        }

        .sign-role {
            font-size: 7.5px;
            color: #999;
            margin-top: 2px;
        }

        .notice {
            text-align: center;
            font-size: 7px;
            color: #bbb;
            margin-top: 30px;
            letter-spacing: 1px;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }

            .slip {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>
    <div class="slip">
        <!-- ══════ HEADER (V4 style, light mode) ══════ -->
        <div class="header-area">
            <div class="header-top">
                <div class="header-left">
                    <img src="https://topscore.id/upload/svg_icon/logo_topscore_b.svg" alt="TopScore">
                    <span class="title">SLIP GAJI</span>
                </div>
                <span class="period-badge">PERIODE: MEI 2026</span>
            </div>
            <div class="header-address">Jl. Komjen Pol M Jasin No. 35, Kelapa Dua, Tugu, Cimanggis Depok 16451</div>
        </div>

        <!-- ══════ BODY (V2 style, minimalist) ══════ -->
        <div class="content">
            <!-- Data Karyawan -->
            <div class="section-label">Data Karyawan</div>
            <div class="emp-grid">
                <div class="emp-item"><span class="lbl">Employee ID</span><span class="val">EMP-2026-0042</span></div>
                <div class="emp-item"><span class="lbl">Position</span><span class="val">Staff Warehouse</span></div>
                <div class="emp-item"><span class="lbl">Name</span><span class="val">Ahmad Fauzan</span></div>
                <div class="emp-item"><span class="lbl">Departement</span><span class="val">Warehouse</span></div>
                <div class="emp-item"><span class="lbl">Division</span><span class="val">Operations</span></div>
                <div class="emp-item"><span class="lbl">Status</span><span class="val">Tetap</span></div>
                <div class="emp-item"><span class="lbl">Periode</span><span class="val">Mei 2026</span></div>
                <div class="emp-item"><span class="lbl">Grade</span><span class="val">3A</span></div>
            </div>

            <!-- Penghasilan & Potongan -->
            <div class="fin-cols">
                <div>
                    <div class="section-label">Penghasilan</div>
                    <table class="fin">
                        <tr>
                            <td>Gaji Pokok</td>
                            <td>Rp 4.500.000</td>
                        </tr>
                        <tr>
                            <td>T. Kehadiran</td>
                            <td>Rp 500.000</td>
                        </tr>
                        <tr>
                            <td>T. Jabatan</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>T. Kinerja</td>
                            <td>Rp 300.000</td>
                        </tr>
                        <tr>
                            <td>T. Lembur</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>F. Stay</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>F. Posisi</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>F. Mutasi</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>Kurang Bayar Bln Lalu</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>Pengiriman Barang</td>
                            <td>Rp 150.000</td>
                        </tr>
                        <tr>
                            <td>Bonus</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>Lembur</td>
                            <td>Rp 250.000</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total Penghasilan</td>
                            <td>Rp 5.700.000</td>
                        </tr>
                    </table>
                </div>
                <div>
                    <div class="section-label">Potongan</div>
                    <table class="fin">
                        <tr>
                            <td>Terlambat</td>
                            <td>Rp 50.000</td>
                        </tr>
                        <tr>
                            <td>Tidak Absen</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>Pinjaman</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>Penggantian</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr>
                            <td>JHT Karyawan</td>
                            <td>Rp 90.000</td>
                        </tr>
                        <tr>
                            <td>JP Karyawan</td>
                            <td>Rp 45.000</td>
                        </tr>
                        <tr>
                            <td>BPJS Kes Karyawan</td>
                            <td>Rp 45.000</td>
                        </tr>
                        <tr>
                            <td>PPH 21 Karyawan</td>
                            <td>Rp 0</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total Potongan</td>
                            <td>Rp 230.000</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Take Home Pay -->
            <div class="thp">
                <span class="thp-label">TAKE HOME PAY</span>
                <span class="thp-amount">Rp 5.470.000</span>
            </div>

            <!-- Fasilitas -->
            <div class="section-label">Fasilitas</div>
            <table class="fin fas-table">
                <tr>
                    <td>JHT Perusahaan</td>
                    <td>Rp 167.400</td>
                </tr>
                <tr>
                    <td>JP Perusahaan</td>
                    <td>Rp 90.000</td>
                </tr>
                <tr>
                    <td>JKK Perusahaan</td>
                    <td>Rp 10.800</td>
                </tr>
                <tr>
                    <td>JKM Perusahaan</td>
                    <td>Rp 13.500</td>
                </tr>
                <tr>
                    <td>BPJS Kes Perusahaan</td>
                    <td>Rp 180.000</td>
                </tr>
                <tr>
                    <td>PPH 21 Perusahaan</td>
                    <td>Rp 0</td>
                </tr>
            </table>

            <!-- TTD -->
            <div class="footer">
                <div class="sign-block">
                    <div class="sign-date">Depok, 17 Mei 2026</div>
                    <div class="sign-line"></div>
                    <div class="sign-name">HR Payroll</div>
                    <div class="sign-role">Human Resources Department</div>
                </div>
            </div>
            <div class="notice">DOKUMEN INI BERSIFAT RAHASIA — HANYA UNTUK KEPERLUAN KARYAWAN YANG BERSANGKUTAN</div>
        </div>
    </div>
</body>

</html>