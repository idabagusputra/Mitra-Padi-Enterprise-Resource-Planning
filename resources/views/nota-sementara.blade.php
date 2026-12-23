<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Nota Giling Sementara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- html2canvas for PNG export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        /* ============================================
           ROOT VARIABLES - Matching buku-gilingan theme
        ============================================ */
        :root {
            --primary-gradient: linear-gradient(135deg, #cb0c9f 0%, #e91e8c 100%);
            --primary-color: #cb0c9f;
            --primary-light: rgba(203, 12, 159, 0.1);
            --primary-lighter: rgba(203, 12, 159, 0.04);
            --secondary-color: #8392ab;
            --success-gradient: linear-gradient(135deg, #17ad37 0%, #98ec2d 100%);
            --success-color: #17ad37;
            --warning-gradient: linear-gradient(135deg, #f5365c 0%, #f56036 100%);
            --warning-color: #f5365c;
            --info-gradient: linear-gradient(135deg, #2152ff 0%, #21d4fd 100%);
            --info-color: #2152ff;
            --text-dark: #344767;
            --text-muted: #8392ab;
            --border-color: #e9ecef;
            --bg-light: #f8f9fa;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --border-radius: 16px;
            --border-radius-sm: 12px;
            --border-radius-xs: 8px;
        }

        /* ============================================
           BASE STYLES
        ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-light);
            min-height: 100vh;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        html, body {
            width: 100%;
        }

        /* ============================================
           MAIN CONTAINER
        ============================================ */
        .main-container {
            padding: 1.5rem 1rem;
            max-width: 900px;
            margin: 0 auto;
        }

        /* ============================================
           CARD STYLES - Matching buku-gilingan
        ============================================ */
        .form-card {
            background: #ffffff;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
        }

        .card-header-custom {
            background: var(--primary-gradient);
            color: white;
            padding: 1.25rem 1.5rem;
            border: none;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title .icon-wrapper {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-title i {
            font-size: 1.25rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* ============================================
           SECTION TITLE - Matching buku-gilingan tabs
        ============================================ */
        .section-title {
            color: var(--primary-color);
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            padding: 0.75rem 1rem;
            background: var(--primary-lighter);
            border-radius: var(--border-radius-xs);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-left: 4px solid var(--primary-color);
        }

        .section-title i {
            font-size: 1rem;
        }

        /* ============================================
           FORM STYLES
        ============================================ */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            display: block;
            letter-spacing: 0.3px;
        }

        .form-control {
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius-xs);
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            background: #ffffff;
            color: var(--text-dark);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
            outline: none;
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        #pulang::placeholder {
            color: var(--primary-color) !important;
            opacity: 1;
            font-weight: 500;
        }

        .input-group-text {
            background: var(--bg-light);
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius-xs) 0 0 var(--border-radius-xs);
            color: var(--secondary-color);
            border-right: none;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 var(--border-radius-xs) var(--border-radius-xs) 0;
        }

        /* ============================================
           SEARCH PETANI STYLES
        ============================================ */
        .search-petani-wrapper {
            position: relative;
        }

        .search-petani-input {
            width: 100%;
        }

        .search-petani-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 2px solid var(--border-color);
            border-top: none;
            border-radius: 0 0 var(--border-radius-xs) var(--border-radius-xs);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .search-petani-results.active {
            display: block;
        }

        .search-petani-item {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .search-petani-item:hover {
            background: var(--primary-lighter);
            border-left: 4px solid var(--primary-color);
            padding-left: calc(1rem - 4px);
        }

        .search-petani-item:last-child {
            border-bottom: none;
        }

        .petani-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .petani-info {
            flex: 1;
        }

        .petani-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .pinjaman-badge {
            display: block;
            font-size: 0.75rem;
            color: var(--primary-color);
            font-weight: 500;
            margin-top: 0.25rem;
        }

        .petani-alamat {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* ============================================
           BUTTONS - Matching buku-gilingan
        ============================================ */
        .btn {
            border-radius: var(--border-radius-xs);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary-gradient {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(203, 12, 159, 0.3);
        }

        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(203, 12, 159, 0.4);
            color: white;
        }

        .btn-success-gradient {
            background: var(--success-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(23, 173, 55, 0.3);
        }

        .btn-success-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(23, 173, 55, 0.4);
            color: white;
        }

        .btn-info-gradient {
            background: var(--info-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(33, 82, 255, 0.3);
        }

        .btn-info-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(33, 82, 255, 0.4);
            color: white;
        }

        .btn-danger-gradient {
            background: var(--warning-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 54, 92, 0.3);
        }

        .btn-danger-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 54, 92, 0.4);
            color: white;
        }

        .btn-secondary-outline {
            background: transparent;
            color: var(--secondary-color);
            border: 2px solid var(--border-color);
        }

        .btn-secondary-outline:hover {
            background: var(--bg-light);
            color: var(--text-dark);
        }

        /* ============================================
           PENGAMBILAN SECTION
        ============================================ */
        .pengambilan-item {
            background: var(--bg-light);
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            padding: 1rem;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
        }

        .pengambilan-item:hover {
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px var(--primary-light);
        }

        .delete-btn {
            width: 100%;
            height: 100%;
            min-height: 42px;
        }

        /* ============================================
           SUBMIT SECTION
        ============================================ */
        .submit-section {
            padding: 1rem;
            background: var(--bg-light);
            border-radius: var(--border-radius-sm);
            margin-top: 1rem;
        }

        .btn-submit {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: var(--border-radius-xs);
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(203, 12, 159, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(203, 12, 159, 0.4);
            color: white;
        }

        /* ============================================
           MODAL STYLES - Matching theme
        ============================================ */
        .modal-content {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .modal-header {
            background: var(--primary-gradient);
            color: white;
            padding: 1rem 1.5rem;
            border: none;
        }

        .modal-title {
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-title i {
            font-size: 1.1rem;
        }

        .btn-close {
            background-image: none !important;
            opacity: 1;
        }

        .custom-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 15px;
            height: 15px;
            padding: 0;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            transition: all 0.2s ease;
        }

        .custom-close i {
            font-size: 0.9rem;
            line-height: 1;
            color: #000;
        }

        .custom-close:hover {
            transform: scale(1.1);
            background: #fff;
        }

        .modal-body {
            padding: 1.5rem;
            background: var(--bg-light);
        }

        .iframe-container {
            position: relative;
            width: 100%;
            height: 65vh;
            border-radius: var(--border-radius-sm);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .iframe-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            text-align: center;
        }

        .loading-spinner .spinner-border {
            color: var(--primary-color);
            width: 3rem;
            height: 3rem;
        }

        .loading-spinner p {
            color: var(--text-muted);
            margin-top: 0.75rem;
            font-size: 0.875rem;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            background: #ffffff;
            border-top: 1px solid var(--border-color);
            gap: 0.75rem;
        }

        .modal-footer .btn {
            flex: 1;
            max-width: 200px;
        }

        .modal-dialog {
    width: fit-content;
    max-width: 95vw;
    margin-left: auto;
    margin-right: auto;
}

        .iframe-container {
    width: 321px; /* thermal - desktop */
    max-width: 100%;
}

        @media (max-width: 576px) {
            .modal-footer {
                /* flex-direction: column; */
            }
            .modal-footer .btn {
                max-width: 100%;
                width: 100%;
            }
        }

        /* ============================================
           ALERT STYLES
        ============================================ */
        .alert-info-custom {
            background: linear-gradient(135deg, rgba(33, 82, 255, 0.1) 0%, rgba(33, 212, 253, 0.1) 100%);
            border: none;
            border-radius: var(--border-radius-xs);
            color: var(--info-color);
            padding: 1rem 1.25rem;
            border-left: 4px solid var(--info-color);
        }

        .alert-info-custom i {
            font-size: 1.1rem;
        }

        /* ============================================
           ROW GRID IMPROVEMENTS
        ============================================ */
        .row {
            --bs-gutter-x: 1rem;
        }

        /* ============================================
           ANIMATIONS
        ============================================ */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* ============================================
           RESPONSIVE STYLES
        ============================================ */
        @media (max-width: 768px) {

            .modal-dialog {
        width: 100vw;
        max-width: 100vw;
        margin: 0;
        padding: 0 0%;  /* ✅ 20% padding tiap sisi di Android */
    }

    .iframe-container {
        width: 350px;     /* ✅ penuh dalam batas padding modal */
        height: 100%;    /* ✅ lebih tinggi di mobile */
    }

    .modal-content {
        border-radius: var(--border-radius);
    }

    .modal-body {
        padding: 1rem 0.5rem;  /* ✅ kurangi padding body agar iframe lebih lebar */
    }

            .main-container {
                padding: 1rem 0.75rem;
            }

            .card-body {
                padding: 1.25rem;
            }

            .section-title {
                font-size: 0.85rem;
                padding: 0.625rem 0.875rem;
            }

            .form-label {
                font-size: 0.8rem;
            }

            .modal-lg {
                max-width: 350px;
                margin: 1rem auto;
            }

            .iframe-container {
                height: 100vh;
            }
        }

        @media (max-width: 576px) {
            .card-title {
                font-size: 1.1rem;
            }

            .card-title .icon-wrapper {
                width: 36px;
                height: 36px;
            }

            .card-title i {
                font-size: 1rem;
            }
        }

        /* ============================================
           PRINT STYLES
        ============================================ */
        @media print {
            body {
                background: white !important;
            }

            .no-print {
                display: none !important;
            }
        }

        /* ============================================
           SCROLLBAR STYLING
        ============================================ */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-light);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }

        /* ============================================
           NOTA PREVIEW CONTAINER (for PNG export)
        ============================================ */
        #nota-preview-container {
            position: fixed;
            left: -9999px;
            top: 0;
            background: white;
            z-index: -1;
        }

        /* ============================================
           DOWNLOAD PROGRESS
        ============================================ */
        .download-progress {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .download-progress.active {
            display: block;
        }

        .download-progress .spinner-border {
            color: var(--primary-color);
        }

        /* Jemur Mode Buttons */
.btn-jemur {
    border: none;
    font-size: 0.75rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    padding: 0;
    letter-spacing: 0.3px;
    border-radius: 0;
}

.btn-jemur-active {
    background: var(--success-gradient);
    color: white;
    box-shadow: inset 0 -2px 0 rgba(0,0,0,0.15);
}

.btn-jemur-inactive {
    background: var(--bg-light);
    color: var(--text-muted);
    border-top: 2px solid var(--border-color);
    border-bottom: 2px solid var(--border-color);
    border-right: 2px solid var(--border-color);
}
    </style>
</head>
<body>
    <div class="container-fluid main-container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card form-card fade-in">
                    <!-- Card Header -->
                    <div class="card-header-custom">
                        <h1 class="card-title">
                            <div class="icon-wrapper">
                                <i class="bi bi-receipt-cutoff"></i>
                            </div>
                            <div>
                                <span>Nota Giling Sementara</span>
                                <div style="font-size: 0.75rem; font-weight: 400; opacity: 0.9; margin-top: 2px;">
                                    Penggilingan Padi Putra Manuaba
                                </div>
                            </div>
                        </h1>
                    </div>

                    <div class="card-body">
                        <form id="gilingForm">
                            <!-- Informasi Petani -->
                            <div class="section-title">
                                <i class="bi bi-person-circle"></i>
                                Informasi Petani
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nama_petani" class="form-label">Nama Petani</label>
                                        <div class="search-petani-wrapper">
                                            <input type="text" id="nama_petani" name="nama_petani"
                                                   class="form-control search-petani-input"
                                                   placeholder="Cari nama petani..."
                                                   autocomplete="off" required>
                                            <div id="search-petani-results" class="search-petani-results"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-none">
                                    <div class="form-group">
                                        <label for="tanggal_nota" class="form-label">Tanggal Nota</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-calendar3"></i>
                                            </span>
                                            <input type="date" class="form-control" id="tanggal_nota" name="tanggal_nota" >
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Penggilingan -->
                            <div class="section-title">
                                <i class="bi bi-gear-fill"></i>
                                Data Penggilingan
                            </div>

                            <div class="row">
                                <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="giling_kotor" class="form-label">Giling Kotor (Kg)</label>
                                        <input class="form-control number-format" type="text" name="giling_kotor" id="giling_kotor"
                                               inputmode="numeric" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="pinjam" class="form-label">Pinjaman Beras (Kg)</label>
                                        <input class="form-control number-format" type="text" name="pinjam" id="pinjam"
                                               inputmode="numeric" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="pulang" class="form-label">Beras Pulang (Kg)</label>
                                        <input class="form-control number-format" type="text" name="pulang" id="pulang"
                                               inputmode="numeric" placeholder="0">
                                    </div>
                                </div>

                                {{-- <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="jemur" class="form-label">Jemur (Karung)</label>
                                        <input class="form-control number-format" type="text" name="jemur" id="jemur"
                                               inputmode="numeric" placeholder="0" required>
                                    </div>
                                </div> --}}


                              <div class="col-md-3 col-6">
   <div class="form-group">
    <label for="jemur" class="form-label">Jemur (Karung)</label>
    <div style="display: flex; width: 100%;">
        <input class="form-control number-format" type="text" name="jemur" id="jemur"
               inputmode="numeric" placeholder="0" required
               style="width:70%; border-radius: var(--border-radius-xs) 0 0 var(--border-radius-xs) !important; border-right: none !important;"
               onkeydown="handleJemurKeydown(event)">
        <button type="button" id="btn-dryer" onclick="setJemurMode('D')"
                title="Dryer"
                tabindex="-1"
                style="width:15%; border:none; font-size:0.75rem; font-weight:700; cursor:pointer; transition:all 0.2s; letter-spacing:0.3px; background: var(--primary-gradient); color:white; border-radius:0;">
            D
        </button>
        <button type="button" id="btn-normal" onclick="setJemurMode('N')"
                title="Normal"
                tabindex="-1"
                style="width:15%; border: 2px solid var(--border-color); border-left:none; font-size:0.75rem; font-weight:700; cursor:pointer; transition:all 0.2s; letter-spacing:0.3px; background: var(--bg-light); color:var(--text-muted); border-radius: 0 var(--border-radius-xs) var(--border-radius-xs) 0;">
            N
        </button>
    </div>
</div>
</div>
                                <div class="col-md-4 col-sm-6" style="display: none;">
                                    <div class="form-group">
                                        <label for="harga_jual" class="form-label">Harga Beras Laku (Rp)</label>
                                        <input class="form-control number-format" type="text" name="harga_jual" id="harga_jual"
                                               inputmode="numeric" placeholder="" value="0" required>
                                    </div>
                                </div>
                            </div>


                            <!-- Data Produk Sampingan -->
                            <div class="section-title">
                                <i class="bi bi-box-seam"></i>
                                Pulang Konga dan Menir
                            </div>

                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label for="jumlah_konga" class="form-label">Jumlah Konga Pulang (Karung)</label>
                                        <input class="form-control number-format" type="text" name="jumlah_konga_pulang" id="jumlah_konga_pulang"
                                               inputmode="numeric" placeholder="0" required>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label for="jumlah_menir" class="form-label">Jumlah Menir Pulang (Kg)</label>
                                        <input class="form-control number-format" type="text" name="jumlah_menir_pulang" id="jumlah_menir_pulang"
                                               inputmode="numeric" placeholder="0" required>
                                    </div>
                                </div>


                            </div>

                         <!-- Data Produk Sampingan -->
                            <div class="section-title">
                                <i class="bi bi-box-seam"></i>
                                Penjualan Konga dan Menir
                            </div>

                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label for="jumlah_konga" class="form-label">Jumlah Konga (Karung)</label>
                                        <input class="form-control number-format" type="text" name="jumlah_konga" id="jumlah_konga"
                                               inputmode="numeric" placeholder="0" required>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label for="jumlah_menir" class="form-label">Jumlah Menir (Kg)</label>
                                        <input class="form-control number-format" type="text" name="jumlah_menir" id="jumlah_menir"
                                               inputmode="numeric" placeholder="0" required>
                                    </div>
                                </div>


                            </div>



                            <div class="row">
                                <div class="col-6">
                                    <div class="section-title">
                                        <i class="bi bi-cart-dash"></i>
                                        Pengambilan
                                    </div>
                                </div>
                                <div class="col-6 text-end">
                                    <div class="section-title">
                                        <i class="bi bi-sliders"></i>
                                        Buruh Giling
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div id="pengambilans"></div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-0">
                                        <label class="form-label d-none">Biaya Buruh Giling (Rp)</label>
                                        <input class="form-control number-format" type="text" name="biaya_buruh_giling"
                                               id="biaya_buruh_giling" value="80" inputmode="numeric" required>
                                    </div>
                                </div>
                                <div class="submit-section d-flex justify-content-between d-none">
                                    <button type="button" class="btn btn-success-gradient w-100 add-pengambilan">
                                        <i class="bi bi-plus-circle me-2"></i>
                                        Tambah Pengambilan
                                    </button>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 col-sm-6 d-none">
                                    <div class="form-group">
                                        <label for="biaya_giling" class="form-label">Biaya Giling (%)</label>
                                        <input class="form-control number-format" type="text" name="biaya_giling"
                                               id="biaya_giling" value="9" inputmode="numeric" required>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 d-none">
                                    <div class="form-group">
                                        <label for="biaya_buruh_jemur" class="form-label">Biaya Buruh Jemur (Rp)</label>
                                        <input class="form-control number-format" type="text" name="biaya_buruh_jemur"
                                               id="biaya_buruh_jemur" value="8,000" inputmode="numeric" required>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6" style="display: none;">
                                    <div class="form-group">
                                        <label for="bunga" class="form-label">Bunga (%)</label>
                                        <input class="form-control number-format" type="text" name="bunga"
                                               id="bunga" value="2" inputmode="numeric" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Section -->
                            <div class=" mt-4 mb-2">
                                <button type="submit" class="btn btn-submit">
                                    <i class="bi bi-file-earmark-text"></i>
                                    BUAT NOTA SEMENTARA
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for displaying nota -->
    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfModalLabel">
                        <i class="bi bi-file-earmark-text"></i>
                        Preview Nota Sementara
                    </h5>
                    <button type="button" class="btn-close custom-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="iframe-container">
                        <div class="loading-spinner">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p>Memuat nota...</p>
                        </div>
                        <iframe id="pdfViewer" src="" style="display: none;"></iframe>
                    </div>
                    <!-- Download Progress -->
                    <div class="download-progress" id="downloadProgress">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Sedang membuat gambar...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info-gradient" id="downloadPng">
                        <i class="bi bi-download me-1"></i>
                        SIMPAN
                    </button>
                    <button type="button" class="btn btn-primary-gradient" id="printPdf">
                        <i class="bi bi-printer me-1"></i>
                        CETAK
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden container for PNG rendering -->
    <div id="nota-preview-container"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set today's date
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_nota').value = today;

            // Store nota HTML globally for PNG export
            let currentNotaHtml = '';
            let currentFormData = null;

            // ============================================
            // SEARCH PETANI FUNCTIONALITY
            // ============================================
            const searchGlobalInput = document.getElementById('nama_petani');
            const searchResults = document.getElementById('search-petani-results');

            function smartFormatNumber(value) {
                if (!value || value === 0) return '0';
                return parseFloat(value).toLocaleString('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });
            }

            searchGlobalInput.addEventListener('input', function() {
                const searchTerm = this.value.trim();

                if (searchTerm.length > 0) {
                    // Replace with your actual API endpoint
                    // Make sure this endpoint doesn't require authentication
                    fetch(`/search-petani-stok?term=${encodeURIComponent(searchTerm)}`)
                        .then(response => response.json())
                        .then(data => {
                            searchResults.innerHTML = '';
                            searchResults.classList.add('active');

                            if (data.length === 0) {
                                searchResults.innerHTML = '<div class="p-3 text-center text-muted">Tidak ada petani ditemukan</div>';
                                return;
                            }

                            data.forEach(petani => {
                                const div = document.createElement('div');
                                div.className = 'search-petani-item';
                                div.innerHTML = `
                                    <div class="petani-avatar">${petani.nama.charAt(0).toUpperCase()}</div>
                                    <div class="petani-info">
                                        <div class="petani-name">
                                            ${petani.nama}
                                            <span class="pinjaman-badge">
                                                Beras: ${smartFormatNumber(petani.pinjaman_beras)} Kg | Konga: ${smartFormatNumber(petani.pinjaman_konga)} Karung
                                            </span>
                                        </div>
                                        <div class="petani-alamat">${petani.alamat || '-'}</div>
                                    </div>
                                `;

                                div.addEventListener('click', function() {
                                    searchGlobalInput.value = petani.nama;
                                    searchGlobalInput.setAttribute('data-selected-id', petani.id);
                                    searchResults.classList.remove('active');
                                });

                                searchResults.appendChild(div);
                            });
                        })
                        .catch(error => {
                            console.error('Error searching petani:', error);
                            searchResults.innerHTML = '<div class="p-3 text-center text-danger">Error membaca data</div>';
                        });
                } else {
                    searchResults.classList.remove('active');
                    searchGlobalInput.removeAttribute('data-selected-id');
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.search-petani-wrapper')) {
                    searchResults.classList.remove('active');
                }
            });

            // Format number inputs
            const numberInputs = document.querySelectorAll('.number-format');
            numberInputs.forEach(input => {
                formatNumber(input);
                input.addEventListener('input', function(e) {
                    let value = this.value;
                    this.dataset.rawValue = value;
                    formatNumber(this);
                });
            });

            function formatNumber(input) {
                let value = input.value;
                input.dataset.rawValue = value;

                let [integer, decimal] = value.split('.');
                integer = integer.replace(/[^\d]/g, '');

                if (integer) {
                    integer = integer.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                }

                if (decimal !== undefined) {
                    value = integer + '.' + decimal;
                } else {
                    value = integer;
                }

                input.value = value;
            }

            // Pengambilan functionality
            let pengambilanCount = -1;
            const pengambilansContainer = document.getElementById('pengambilans');
            const addPengambilanBtn = document.querySelector('.add-pengambilan');

            function addDeleteButtonListener(button) {
                button.addEventListener('click', function() {
                    this.closest('.pengambilan-item').remove();
                    updateDeleteButtons();
                    if (document.querySelectorAll('.pengambilan-item').length === 0) {
                        pengambilanCount = -1;
                    }
                });
            }

            function updateDeleteButtons() {
                const deleteButtons = document.querySelectorAll('.delete-pengambilan');
                deleteButtons.forEach(button => {
                    button.style.display = 'block';
                });
            }

            function addPengambilanItem() {
                pengambilanCount++;
                const newPengambilan = `
                    <div class="">
                        <div class="row align-items-end">
                            <div class="col-md-4 col-sm-6" hidden>
                                <div class="form-group mb-0">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" name="pengambilans[${pengambilanCount}][keterangan]"
                                           class="form-control" placeholder="" value="Karung Konga">
                                </div>
                            </div>
                            <div class="">
                                <div class="form-group mb-0">
                                    <label class="form-label d-none">Jumlah</label>
                                    <input type="text" name="pengambilans[${pengambilanCount}][jumlah]"
                                           class="form-control number-format" placeholder="Jumlah Karung Konga" inputmode="numeric" data-raw-value="">
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6" hidden>
                                <div class="form-group mb-0">
                                    <label class="form-label">Harga</label>
                                    <input type="text" name="pengambilans[${pengambilanCount}][harga]"
                                           class="form-control number-format" placeholder="Harga" inputmode="numeric" data-raw-value="" value="5,000">
                                </div>
                            </div>
                            <div class="col-md-2 col-4 d-none">
                                <div class="form-group mb-0">
                                    <button type="button" class="btn btn-danger-gradient delete-pengambilan delete-btn d-none">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                pengambilansContainer.insertAdjacentHTML('beforeend', newPengambilan);

                const newItem = pengambilansContainer.lastElementChild;
                addDeleteButtonListener(newItem.querySelector('.delete-pengambilan'));

                // Initialize number formatting for new inputs
                const newInputs = newItem.querySelectorAll('.number-format');
                newInputs.forEach(input => {
                    formatNumber(input);
                    input.addEventListener('input', function(e) {
                        let value = this.value;
                        this.dataset.rawValue = value;
                        formatNumber(this);
                    });
                });

                updateDeleteButtons();
            }

            addPengambilanBtn.addEventListener('click', addPengambilanItem);

            // Add initial pengambilan item
            addPengambilanItem();

            // Form submission
            document.getElementById('gilingForm').addEventListener('submit', function(e) {
                e.preventDefault();
                generateNota();
            });

            function getRawValue(input) {
                return parseFloat(input.dataset.rawValue?.replace(/,/g, '') || input.value?.replace(/,/g, '') || '0') || 0;
            }

            function formatCurrency(number, decimalPlaces = 0) {
                return new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: decimalPlaces,
                    maximumFractionDigits: decimalPlaces
                }).format(number);
            }

            function capitalizeWords(str) {
                return str.replace(/\b\w/g, char => char.toUpperCase());
            }

            function getDecimalPlaces(value) {
                const stringValue = String(value);
                if (stringValue.includes('.')) {
                    return stringValue.split('.')[1].length;
                }
                return 0;
            }

            function generateNota() {
                // Get form values
                const formData = {
                    namaPetani: capitalizeWords(document.getElementById('nama_petani').value.trim()),
                    tanggalNota: document.getElementById('tanggal_nota').value,
                    gilingKotor: getRawValue(document.getElementById('giling_kotor')),
                    pulang: getRawValue(document.getElementById('pulang')) || 0,
                    pinjam: getRawValue(document.getElementById('pinjam')),
                    jemur: getRawValue(document.getElementById('jemur')),
                    hargaJual: getRawValue(document.getElementById('harga_jual')),
                    jumlahKonga: getRawValue(document.getElementById('jumlah_konga')),
                    jumlahKongaPulang: getRawValue(document.getElementById('jumlah_konga_pulang')),
                    // hargaKonga: getRawValue(document.getElementById('harga_konga')),
                    jumlahMenir: getRawValue(document.getElementById('jumlah_menir')),
                    jumlahMenirPulang: getRawValue(document.getElementById('jumlah_menir_pulang')),
                    // hargaMenir: getRawValue(document.getElementById('harga_menir')),
                    biayaGiling: getRawValue(document.getElementById('biaya_giling')),
                    biayaBuruhGiling: getRawValue(document.getElementById('biaya_buruh_giling')),
                    // SESUDAH
// SESUDAH (tambah fallback)
biayaBuruhJemur: (jemurMode ?? 'N') === 'D' ? 10000 : 8000,
                    bunga: getRawValue(document.getElementById('bunga'))
                };

                currentFormData = formData;

                // Calculations
                const calculations = {
                    ongkosGiling: formData.gilingKotor * formData.biayaGiling / 100,
                    berasBersih: formData.gilingKotor - (formData.gilingKotor * formData.biayaGiling / 100) - formData.pinjam,
                    berasJual: (formData.gilingKotor - (formData.gilingKotor * formData.biayaGiling / 100) - formData.pinjam) - formData.pulang,
                    danaBeras: ((formData.gilingKotor - (formData.gilingKotor * formData.biayaGiling / 100) - formData.pinjam) - formData.pulang) * formData.hargaJual,
                    // danaKonga: formData.jumlahKonga * formData.hargaKonga,
                    // danaMenir: formData.jumlahMenir * formData.hargaMenir,
                    buruhGiling: formData.biayaBuruhGiling * formData.gilingKotor,
                    buruhJemur: formData.biayaBuruhJemur * formData.jemur
                };

                calculations.totalPendapatan = calculations.danaBeras + calculations.danaKonga + calculations.danaMenir;
                calculations.totalBiaya = calculations.buruhGiling + calculations.buruhJemur;
                calculations.danaKotor = calculations.totalPendapatan - calculations.totalBiaya;

                // Calculate pengambilan
                const pengambilanItems = document.querySelectorAll('#pengambilans > div');
                let totalPengambilan = 0;
                const pengambilanData = [];

                pengambilanItems.forEach(item => {
                    const keteranganInput = item.querySelector('[name*="[keterangan]"]');
                    const jumlahInput = item.querySelector('[name*="[jumlah]"]');
                    const hargaInput = item.querySelector('[name*="[harga]"]');

                    if (keteranganInput && jumlahInput && hargaInput) {
                        const keterangan = keteranganInput.value;
                        const jumlah = getRawValue(jumlahInput);
                        const harga = getRawValue(hargaInput);

                        if (keterangan && jumlah > 0) {
                            const subtotal = jumlah * harga;
                            pengambilanData.push({
                                keterangan: keterangan,
                                jumlah: jumlah,
                                harga: harga,
                                subtotal: subtotal
                            });
                            totalPengambilan += subtotal;
                        }
                    }
                });

                calculations.totalPengambilan = totalPengambilan;
                calculations.totalHutang = 0;
                calculations.danaPenerima = calculations.danaKotor - totalPengambilan - calculations.totalHutang;

                // Generate HTML nota
                const notaHtml = generateNotaHtml(formData, calculations, pengambilanData);
                currentNotaHtml = notaHtml;

                // Create blob and show in modal
                const blob = new Blob([notaHtml], { type: 'text/html' });
                const url = URL.createObjectURL(blob);

                const pdfViewer = document.getElementById('pdfViewer');
                const loadingSpinner = document.querySelector('.loading-spinner');

                // Reset states
                loadingSpinner.style.display = 'block';
                pdfViewer.style.display = 'none';
                document.getElementById('downloadProgress').classList.remove('active');

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('pdfModal'));
                modal.show();

                // Load nota in iframe
                pdfViewer.onload = function() {
                    loadingSpinner.style.display = 'none';
                    pdfViewer.style.display = 'block';
                };

                pdfViewer.src = url;

                // Print functionality untuk thermal 80mm
                document.getElementById('printPdf').onclick = function() {
                    const iframe = pdfViewer;
                    const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;

                    // Tambahkan HTML titik-titik di bawah nota sebelum print
                    const receipt = iframeDoc.querySelector('.receipt');
                    if (receipt) {
                        // Hapus titik-titik lama jika ada
                        const oldDots = iframeDoc.querySelector('.print-dots');
                        if (oldDots) {
                            oldDots.remove();
                        }

                        // Buat HTML titik-titik baru
                        const dotsHTML = `
                            <table class="print-dots" style="width: 100%; border-collapse: collapse; margin: 5px 0;">
                                <tr>
                                    <td style="width: 50%; text-align: left; padding: 1px 0;">.</td>
                                    <td style="width: 50%; text-align: right; padding: 1px 0;">.</td>
                                </tr>
                                <tr>
                                    <td style="width: 50%; text-align: left; padding: 1px 0;">.</td>
                                    <td style="width: 50%; text-align: right; padding: 1px 0;">.</td>
                                </tr>
                                <tr>
                                    <td style="width: 50%; text-align: left; padding: 1px 0;">.</td>
                                    <td style="width: 50%; text-align: right; padding: 1px 0;">.</td>
                                </tr>
                                <tr>
                                    <td style="width: 50%; text-align: left; padding: 1px 0;">.</td>
                                    <td style="width: 50%; text-align: right; padding: 1px 0;">.</td>
                                </tr>
                            </table>
                        `;

                        // Sisipkan titik-titik di akhir receipt
                        receipt.insertAdjacentHTML('beforeend', dotsHTML);
                    }

                    // Tambahkan style khusus untuk print 80mm
                    const printStyle = iframeDoc.createElement('style');
                    printStyle.textContent = `
                        @media print {
                            @page {
                                size: 80mm auto;
                                margin: 0;
                            }

                            html, body {
                                width: 80mm;
                                margin: 0;
                                padding: 0;
                            }

                            body {
                                -webkit-print-color-adjust: exact;
                                print-color-adjust: exact;
                            }

                            .receipt {
                                width: 80mm !important;
                                max-width: 80mm !important;
                                margin: 0 !important;
                                padding: 10px !important;
                            }

                            .print-dots {
                                display: table !important;
                            }

                            .spacer {
                                display: none !important;
                                height: 0 !important;
                            }
                        }

                        @media screen {
                            .print-dots {
                                display: none;
                            }
                        }
                    `;

                    // Hapus style print lama jika ada
                    const oldPrintStyle = iframeDoc.querySelector('style[data-print-style]');
                    if (oldPrintStyle) {
                        oldPrintStyle.remove();
                    }

                    // Tandai style baru
                    printStyle.setAttribute('data-print-style', 'true');
                    iframeDoc.head.appendChild(printStyle);

                    // Print
                    iframe.contentWindow.print();
                };

                // Download PNG functionality
                document.getElementById('downloadPng').onclick = function() {
                    downloadAsPng(formData, calculations, pengambilanData);
                };
            }

            // Download as PNG function (FORCE 80mm)
            async function downloadAsPng(formData, calculations, pengambilanData) {
    const downloadProgress = document.getElementById('downloadProgress');
    const iframeContainer = document.querySelector('.iframe-container');

    downloadProgress.classList.add('active');
    iframeContainer.style.display = 'none';

    try {
        const container = document.getElementById('nota-preview-container');
        container.innerHTML = generateNotaHtmlForPng(formData, calculations, pengambilanData);

        // ✅ FIX: Gunakan fixed+visibility agar Android bisa render dengan benar
        container.style.position = 'fixed';
        container.style.left = '0';
        container.style.top = '0';
        container.style.zIndex = '-9999';
        container.style.opacity = '0';
        container.style.pointerEvents = 'none';

        const THERMAL_WIDTH_PX = 321;

        const notaElement = container.querySelector('.receipt');
        notaElement.style.width = THERMAL_WIDTH_PX + 'px';
        notaElement.style.maxWidth = THERMAL_WIDTH_PX + 'px';
        notaElement.style.margin = '0';
        notaElement.style.padding = '10px';
        notaElement.style.boxSizing = 'border-box';
        notaElement.style.background = '#ffffff';

        // ✅ FIX: Tunggu lebih lama agar font & layout selesai di Android
        if (document.fonts) {
            await document.fonts.ready;
        }
        await new Promise(resolve => setTimeout(resolve, 800));

        const canvas = await html2canvas(notaElement, {
            scale: 5,
            useCORS: true,
            allowTaint: true,
            backgroundColor: '#ffffff',
            width: THERMAL_WIDTH_PX,
            windowWidth: THERMAL_WIDTH_PX,
            logging: false,
            // ✅ FIX: Force font di dalam clone agar header/footer tidak berantakan
            onclone: function(clonedDoc) {
    const style = clonedDoc.createElement('style');
    style.textContent = `
        .header, .footer {
            font-family: 'Courier New', Courier, monospace !important;
        }
        .title {
            font-size: 13pt !important;
            font-weight: bold !important;
            display: block !important;
            text-align: center !important;
            width: 100% !important;
        }
        .subbold {
            display: block !important;
            text-align: center !important;
            width: 100% !important;
        }
        .info-item {
            display: block !important;
            text-align: center !important;
            width: 100% !important;
            /* ✅ FIX: Perkecil font agar tidak wrap di Android */
            font-size: 7.5pt !important;
            letter-spacing: -0.3px !important;
            word-spacing: -1px !important;
            white-space: nowrap !important;
        }
        .footer div {
            display: block !important;
            text-align: center !important;
            width: 100% !important;
            font-size: 7.5pt !important;
            letter-spacing: -0.3px !important;
            white-space: nowrap !important;
        }
    `;
    clonedDoc.head.appendChild(style);
}
        });

        const link = document.createElement('a');
        const timestamp = new Date().toISOString().slice(0, 10);
        const sanitizedName = formData.namaPetani.replace(/[^a-zA-Z0-9]/g, '_');

        // ✅ FIX: Format nama file NamaPetani_Tanggal
        // link.download = `${sanitizedName}_${timestamp}.png`;
        // link.href = canvas.toDataURL('image/png', 1.0);
        link.download = `${sanitizedName}_${timestamp}.jpg`;
link.href = canvas.toDataURL('image/jpeg', 1.0); // Gunakan JPEG untuk ukuran file lebih kecil, kualitas tetap bagus untuk nota dengan banyak area putih
        link.click();

        container.innerHTML = '';

    } catch (error) {
        console.error('Error generating PNG:', error);
        alert('Gagal membuat gambar PNG. Silakan coba lagi.');
    } finally {
        downloadProgress.classList.remove('active');
        iframeContainer.style.display = 'block';
    }
}

            function generateNotaHtmlForPng(formData, calculations, pengambilanData) {
                const currentDateTime = new Date();

                const formatDatee = (dateString) => {
                    const date = new Date(dateString);
                    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    const months = [
                        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                    ];
                    const dayName = days[date.getDay()];
                    const day = date.getDate();
                    const monthName = months[date.getMonth()];
                    const year = date.getFullYear();
                    return `${dayName}, ${day} ${monthName} ${year}`;
                };

                const formatTime = (dateString) => {
                    const date = new Date(dateString);
                    const hours = String(date.getHours()).padStart(2, '0');
                    const minutes = String(date.getMinutes()).padStart(2, '0');
                    const seconds = String(date.getSeconds()).padStart(2, '0');
                    return `${hours}:${minutes}:${seconds}`;
                };

                const formatCurrency = (value, decimals = 0) => {
                    return parseFloat(value).toLocaleString('id-ID', {
                        minimumFractionDigits: decimals,
                        maximumFractionDigits: decimals
                    });
                };

                const getDecimalPlaces = (value) => {
                    const valueStr = String(value);
                    if (valueStr.indexOf('.') !== -1) {
                        return valueStr.split('.')[1].length;
                    }
                    return 0;
                };

                let pengambilanRows = '';
                if (pengambilanData.length > 0) {
                    pengambilanData.forEach((item, index) => {
                        pengambilanRows += `
                            <tr class="calculation-row">
                                <td>${index + 1}. ${item.keterangan}</td>
                                <td>${formatCurrency(item.jumlah, getDecimalPlaces(item.jumlah))}</td>
                                <td>Rp ${formatCurrency(item.harga, getDecimalPlaces(item.harga))}</td>
                                <td class="bold">Rp ${formatCurrency(item.subtotal, getDecimalPlaces(item.subtotal))}</td>
                            </tr>
                        `;
                    });
                } else {
                    pengambilanRows = `
                        <tr class="calculation-row">
                            <td colspan="4">Tidak ada data pengambilan</td>
                        </tr>
                    `;
                }

                return `
                    <div class="receipt" style="width: 302px; padding: 15px; font-family: sans-serif; font-size: 10pt; background: white; color: #000;">
                        <style>
                            .receipt * { box-sizing: border-box; margin: 0; padding: 0; }
                            .receipt table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
                            .receipt th, .receipt td { padding: 5px 2px; text-align: left; }

                            .receipt .header {
                                text-align: center;
                                margin-bottom: 15px;
                                font-family: 'Courier New', monospace;
                            }

                            .receipt .title {
                                font-size: 15pt;
                                font-weight: bold;
                                margin-bottom: 1px;
                            }

                            .receipt .info-item {
    margin-bottom: 2px;
    font-size: 7.5pt;
    letter-spacing: -0.3px;
    word-spacing: -1px;
    white-space: nowrap;
}

                            .receipt .subbold {
                                font-size: 12pt;
                                font-weight: bold;
                                margin-bottom: 3px;
                            }

                            .receipt .calculation-row td {
                                border-top: 1px dashed #000;
                                border-bottom: 1px dashed #000;
                                padding-top: 5px;
                                padding-bottom: 5px;
                            }

                            .receipt .calculation-row-top td {
                                border-top: 1px dashed #000;
                                padding-top: 5px;
                                padding-bottom: 5px;
                            }

                            .receipt .total {
                                font-size: 10pt;
                                font-weight: bold;
                                border-top: 1px solid #000;
                                border-bottom: 1px solid #000;
                                margin-bottom: 10px;
                            }

                            .receipt .footer {
    text-align: center;
    margin-top: 10px;
    font-style: italic;
    font-family: 'Courier New', monospace;
    font-size: 7.5pt;
    letter-spacing: -0.3px;
    white-space: nowrap;
}

                            .receipt .bold-border-top {
                                border-top: 2px solid #000;
                                font-weight: bold;
                            }

                            .receipt .bold-border-top-top {
                                border-top: 2px solid #000;
                            }

                            .receipt .bold-border-bottom {
                                border-bottom: 2px solid #000;
                            }

                            .receipt .small-text {
                                font-size: 10pt;
                            }

                            .receipt .bold {
                                font-weight: bold;
                            }
                        </style>

                        <div class="header-container">
                            <div class="header">
                                <div class="title">NOTA GILING SEMENTARA</div>
                                <div class="subbold">GILINGAN PADI PUTRA MANUABA</div>
                                <div class="info-item">DUS. BABAHAN, DES. TOLAI, KAB. PARIGI</div>
                                <div class="info-item">Telp: 0811-451-486 / 0822-6077-3867</div>
                            </div>
                        </div>

                        <table>
                            <tr class="bold-border-top">
                                <td>Informasi</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr class="bold-border-top-top calculation-row">
                                <td class="small-text">Nama Petani</td>
                                <td>:</td>
                                <td>${formData.namaPetani}</td>
                            </tr>
                            <tr class="calculation-row">
                                <td class="small-text">Tanggal Nota</td>
                                <td>:</td>
                                <td>${formatDatee(currentDateTime)}</td>
                            </tr>
                            <tr class="calculation-row">
                                <td class="small-text">Waktu Nota</td>
                                <td>:</td>
                                <td>${formatTime(currentDateTime)}</td>
                            </tr>
                        </table>

                        <table>
                            <div></div>
                        </table>

                        <table>
                                <tr class="bold-border-top">
                                    <td>Kalkulasi</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="bold-border-top-top calculation-row">
                                    <td class="small-text">Giling Kotor</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.gilingKotor, getDecimalPlaces(formData.gilingKotor))} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Ongkos Giling</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.gilingKotor, getDecimalPlaces(formData.gilingKotor))} × ${formatCurrency(formData.biayaGiling, getDecimalPlaces(formData.biayaGiling))}%</td>
                                    <td>=</td>
                                    <td>${formatCurrency(calculations.ongkosGiling, 2)} Kg</td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Pinjam</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.pinjam, getDecimalPlaces(formData.pinjam))} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Beras Bersih</td>
                                    <td>:</td>
                                    <td>${formatCurrency(calculations.berasBersih, calculations.berasBersih % 1 === 0 ? 0 : 2)} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Pulang</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.pulang, formData.pulang % 1 === 0 ? 0 : 2)} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Beras Jual</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(calculations.berasJual, calculations.berasJual % 1 === 0 ? 0 : 2)} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Konga Jual</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahKonga, getDecimalPlaces(formData.jumlahKonga))} Karung</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Menir Jual</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahMenir, getDecimalPlaces(formData.jumlahMenir))} Kg</td>
                                    <td></td>
                                    <td></td>

                                </tr>

                                   <tr class="calculation-row">
                                    <td class="small-text">Konga Pulang</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahKongaPulang, getDecimalPlaces(formData.jumlahKongaPulang))} Karung</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Menir Pulang</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahKongaPulang, getDecimalPlaces(formData.jumlahMenirPulang))} Kg</td>
                                    <td></td>
                                    <td></td>

                                </tr>

                                <tr class="calculation-row">
                                    <td class="small-text">Buruh Giling</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.gilingKotor, getDecimalPlaces(formData.gilingKotor))} × Rp ${formatCurrency(formData.biayaBuruhGiling, getDecimalPlaces(formData.biayaBuruhGiling))}</td>
                                    <td>=</td>
                                    <td class="bold">Rp ${formatCurrency(calculations.buruhGiling, getDecimalPlaces(calculations.buruhGiling))}</td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Buruh Jemur</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.jemur, getDecimalPlaces(formData.jemur))} × Rp ${formatCurrency(formData.biayaBuruhJemur, getDecimalPlaces(formData.biayaBuruhJemur))}</td>
                                    <td>=</td>
                                    <td class="bold">Rp ${formatCurrency(calculations.buruhJemur, getDecimalPlaces(calculations.buruhJemur))}</td>
                                </tr>

                            </table>

                        <table>
                            <div></div>
                        </table>

                        <table>
                            <tr class="bold-border-top">
                                <th>Ambil</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Total</th>
                            </tr>
                            ${pengambilanRows}
                        </table>

                        <table>
                            <div></div>
                        </table>

                        <div class="footer">
                            <div style="font-weight: bold;">TERIMA KASIH TELAH GILING DISINI</div>
                            <div style="font-weight: bold;">SUKSES SELALU</div>
                        </div>
                    </div>
                `;
            }

            function generateNotaHtml(formData, calculations, pengambilanData) {
                const currentDateTime = new Date();

                const formatDatee = (dateString) => {
                    const date = new Date(dateString);
                    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    const months = [
                        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                    ];
                    const dayName = days[date.getDay()];
                    const day = date.getDate();
                    const monthName = months[date.getMonth()];
                    const year = date.getFullYear();
                    return `${dayName}, ${day} ${monthName} ${year}`;
                };

                const formatTime = (dateString) => {
                    const date = new Date(dateString);
                    const hours = String(date.getHours()).padStart(2, '0');
                    const minutes = String(date.getMinutes()).padStart(2, '0');
                    const seconds = String(date.getSeconds()).padStart(2, '0');
                    return `${hours}:${minutes}:${seconds}`;
                };

                const formatCurrency = (value, decimals = 0) => {
                    return parseFloat(value).toLocaleString('id-ID', {
                        minimumFractionDigits: decimals,
                        maximumFractionDigits: decimals
                    });
                };

                const getDecimalPlaces = (value) => {
                    const valueStr = String(value);
                    if (valueStr.indexOf('.') !== -1) {
                        return valueStr.split('.')[1].length;
                    }
                    return 0;
                };

                let pengambilanRows = '';
                if (pengambilanData.length > 0) {
                    pengambilanData.forEach((item, index) => {
                        pengambilanRows += `
                            <tr class="calculation-row">
                                <td>${index + 1}. ${item.keterangan}</td>
                                <td>${formatCurrency(item.jumlah, getDecimalPlaces(item.jumlah))}</td>
                                <td>Rp ${formatCurrency(item.harga, getDecimalPlaces(item.harga))}</td>
                                <td class="bold">Rp ${formatCurrency(item.subtotal, getDecimalPlaces(item.subtotal))}</td>
                            </tr>
                        `;
                    });
                } else {
                    pengambilanRows = `
                        <tr class="calculation-row">
                            <td colspan="4">Tidak ada data pengambilan</td>
                        </tr>
                    `;
                }

                return `
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
                        <style>
                            body {
                                font-family: sans-serif;
                                font-size: 10pt;
                                margin: 0;
                                padding: 0;
                            }

                            .receipt {
                                width: 80mm;
                                padding: 15px;
                                background: white;
                            }

                            .header {
                                text-align: center;
                                margin-bottom: 15px;
                                font-family: 'Courier New', monospace;
                            }

                            .title {
                                font-size: 15pt;
                                font-weight: bold;
                                margin-bottom: 2px;
                            }

                            .info-item {
                                margin-bottom: 1px;
                                font-size: 10pt;
                                margin-bottom: 2px;
                            }

                            .subbold {
                                font-size: 13pt;
                                font-weight: bold;
                                margin-bottom: 3px;
                            }

                            table {
                                width: 100%;
                                border-collapse: collapse;
                                margin-bottom: 10px;
                            }

                            th, td {
                                padding: 5px 2px;
                                text-align: left;
                            }

                            .calculation-row td {
                                border-top: 1px dashed #000;
                                border-bottom: 1px dashed #000;
                                padding-top: 5px;
                                padding-bottom: 5px;
                            }

                            .calculation-row-top td {
                                border-top: 1px dashed #000;
                                padding-top: 5px;
                                padding-bottom: 5px;
                            }

                            .total {
                                font-size: 14pt;
                                font-weight: bold;
                                border-top: 1px solid #000;
                                border-bottom: 1px solid #000;
                                margin-bottom: 10px;
                            }

                            .footer {
                                text-align: center;
                                margin-top: 10px;
                                font-style: italic;
                                font-family: 'Courier New', monospace;
                            }

                            .bold-border-top {
                                border-top: 2px solid #000;
                                font-weight: bold;
                            }

                            .bold-border-top-top {
                                border-top: 2px solid #000;
                            }

                            .bold-border-bottom {
                                border-bottom: 2px solid #000;
                            }

                            .small-text {
                                font-size: 10pt;
                            }

                            .bold {
                                font-weight: bold;
                            }

                            .subbold {
                                font-size: 11pt;
                            }

                            .header img {
                                max-width: 100%;
                                height: auto;
                            }

                            .footer img {
                                max-width: 100%;
                                height: auto;
                            }
                        </style>
                    </head>

                    <body>
                        <div class="receipt">
                            <div class="header-container">
                                <div class="header">
                                    <div class="title">NOTA GILING SEMENTARA</div>
                                    <div class="subbold">GILINGAN PADI PUTRA MANUABA</div>
                                    <div class="info-item">DUS. BABAHAN, DES. TOLAI, KAB. PARIGI</div>
                                    <div class="info-item">Telp: 0811-451-486 / 0822-6077-3867</div>
                                </div>
                            </div>

                            <table>
                                <tr class="bold-border-top">
                                    <td>Informasi</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="bold-border-top-top calculation-row">
                                    <td class="small-text">Nama Petani</td>
                                    <td>:</td>
                                    <td>${formData.namaPetani}</td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Tanggal Nota</td>
                                    <td>:</td>
                                    <td>${formatDatee(currentDateTime)}</td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Waktu Nota</td>
                                    <td>:</td>
                                    <td>${formatTime(currentDateTime)}</td>
                                </tr>
                            </table>

                            <table>
                                <div></div>
                            </table>

                            <table>
                                <tr class="bold-border-top">
                                    <td>Kalkulasi</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="bold-border-top-top calculation-row">
                                    <td class="small-text">Giling Kotor</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.gilingKotor, getDecimalPlaces(formData.gilingKotor))} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Ongkos Giling</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.gilingKotor, getDecimalPlaces(formData.gilingKotor))} × ${formatCurrency(formData.biayaGiling, getDecimalPlaces(formData.biayaGiling))}%</td>
                                    <td>=</td>
                                    <td>${formatCurrency(calculations.ongkosGiling, 2)} Kg</td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Pinjam</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.pinjam, getDecimalPlaces(formData.pinjam))} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Beras Bersih</td>
                                    <td>:</td>
                                    <td>${formatCurrency(calculations.berasBersih, calculations.berasBersih % 1 === 0 ? 0 : 2)} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Pulang</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.pulang, formData.pulang % 1 === 0 ? 0 : 2)} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Beras Jual</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(calculations.berasJual, calculations.berasJual % 1 === 0 ? 0 : 2)} Kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Konga Jual</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahKonga, getDecimalPlaces(formData.jumlahKonga))} Karung</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Menir Jual</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahMenir, getDecimalPlaces(formData.jumlahMenir))} Kg</td>
                                    <td></td>
                                    <td></td>

                                </tr>


 <tr class="calculation-row">
                                    <td class="small-text">Konga Pulang</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahKongaPulang, getDecimalPlaces(formData.jumlahKongaPulang))} Karung</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Menir Pulang</td>
                                    <td>:</td>
                                    <td class="bold">${formatCurrency(formData.jumlahMenirPulang, getDecimalPlaces(formData.jumlahMenirPulang))} Kg</td>
                                    <td></td>
                                    <td></td>

                                </tr>


                                <tr class="calculation-row">
                                    <td class="small-text">Buruh Giling</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.gilingKotor, getDecimalPlaces(formData.gilingKotor))} × Rp ${formatCurrency(formData.biayaBuruhGiling, getDecimalPlaces(formData.biayaBuruhGiling))}</td>
                                    <td>=</td>
                                    <td class="bold">Rp ${formatCurrency(calculations.buruhGiling, getDecimalPlaces(calculations.buruhGiling))}</td>
                                </tr>
                                <tr class="calculation-row">
                                    <td class="small-text">Buruh Jemur</td>
                                    <td>:</td>
                                    <td>${formatCurrency(formData.jemur, getDecimalPlaces(formData.jemur))} × Rp ${formatCurrency(formData.biayaBuruhJemur, getDecimalPlaces(formData.biayaBuruhJemur))}</td>
                                    <td>=</td>
                                    <td class="bold">Rp ${formatCurrency(calculations.buruhJemur, getDecimalPlaces(calculations.buruhJemur))}</td>
                                </tr>

                            </table>

                            <table>
                                <div></div>
                            </table>

                            <table>
                                <tr class="bold-border-top">
                                    <th>Ambil</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Total</th>
                                </tr>
                                ${pengambilanRows}
                            </table>

                            <table>
                                <div></div>
                            </table>

                            <div class="footer">
                                <div style="font-weight: bold;">TERIMA KASIH TELAH GILING DISINI</div>
                                <div style="font-weight: bold;">SUKSES SELALU</div>
                            </div>
                        </div>
                    </body>
                    </html>
                `;
            }

            // Update placeholder pada input pulang
            function updatePlaceholder() {
                const ambilAngka = id =>
                    parseFloat(document.getElementById(id).value.replace(/,/g, '')) || 0;

                const format = angka => Math.round(angka).toLocaleString('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });

                const gilingKotor = ambilAngka('giling_kotor');
                const pinjam = ambilAngka('pinjam');

                const ongkos = gilingKotor * 0.09;
                const berasBersih = gilingKotor - ongkos - pinjam;

                document.getElementById('pulang').placeholder =
                    `${format(ongkos)} | ${format(berasBersih)}`;
            }

            ['giling_kotor', 'pinjam'].forEach(id => {
                document.getElementById(id).addEventListener('input', updatePlaceholder);
            });

            //  document.getElementById('giling_kotor').addEventListener('input', function() {
            //     let gilingKotor = parseFloat(this.value.replace(/,/g, '')) || 0;
            //     let hasilPerhitungan = gilingKotor - (gilingKotor * 0.09);

            //     let formatted = hasilPerhitungan.toLocaleString('id-ID', {
            //         minimumFractionDigits: 0,
            //         maximumFractionDigits: 2
            //     });

            //     document.getElementById('pulang').placeholder = formatted;

            // });

            // Reset form on load
            document.getElementById('gilingForm').reset();

            // Re-apply default values after reset
            document.getElementById('biaya_giling').value = '9';
            document.getElementById('biaya_buruh_giling').value = '80';
            document.getElementById('biaya_buruh_jemur').value = '8,000';
            document.getElementById('harga_konga').value = '300,000';
            document.getElementById('harga_menir').value = '5,000';
            document.getElementById('bunga').value = '2';
            document.getElementById('harga_jual').value = '0';
            // Tambahkan paling bawah sebelum penutup });
setJemurMode('N');
        });





       function setJemurMode(mode) {
     jemurMode = mode ?? 'N';

    const btnN = document.getElementById('btn-normal');
    const btnD = document.getElementById('btn-dryer');

    const activeStyle = `
        background: var(--primary-gradient);
        color: white;
        border: none;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        letter-spacing: 0.3px;
        box-shadow: 0 4px 15px rgba(203, 12, 159, 0.3);
    `;

    const inactiveStyle = `
        background: var(--bg-light);
        color: var(--text-muted);
        border: 2px solid var(--border-color);
        border-left: none;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        letter-spacing: 0.3px;
    `;

    if (mode === 'N') {
        btnN.style.cssText = activeStyle + 'width:15%; border-radius: 0 var(--border-radius-xs) var(--border-radius-xs) 0;';
        btnD.style.cssText = inactiveStyle + 'width:15%; border-radius:0; border-right:none;';
        document.getElementById('biaya_buruh_jemur').value = '8,000';
    } else {
        btnN.style.cssText = inactiveStyle + 'width:15%; border-radius: 0 var(--border-radius-xs) var(--border-radius-xs) 0;';
        btnD.style.cssText = activeStyle + 'width:15%; border-radius:0; border-right:none;';
        document.getElementById('biaya_buruh_jemur').value = '10,000';
    }
}

// Tambahkan paling bawah sebelum penutup });
setJemurMode('N');
    </script>
</body>
</html>
