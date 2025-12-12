<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Barang</h3>
                    <div class="card-tools">
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Barang
                        </a>
                        <button type="button" class="btn btn-warning btn-sm ml-2" data-toggle="modal" data-target="#importModal">
                            <i class="fas fa-upload"></i> Import Excel
                        </button>
                        <a href="{{ route('products.export') }}" class="btn btn-success btn-sm ml-2">
                            <i class="fas fa-download"></i> Export Excel
                        </a>
                        <button type="button" id="print-all-btn" class="btn btn-outline-secondary btn-sm ml-2" onclick="printAllLabels()">
                            <i class="fas fa-print"></i> Print All
                        </button>
                        <button type="button" id="print-selected-btn" class="btn btn-secondary btn-sm ml-2" onclick="printSelectedLabels()" disabled>
                            <i class="fas fa-check-square"></i> Print Selected
                        </button>
                        <span id="selected-count" class="ml-3" style="margin-left:12px; font-weight:600;">Selected: 0</span>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <form action="{{ route('products.index') }}" method="GET" class="form-inline">
                            <div class="form-group flex-grow-1">
                                <input type="text" name="search" class="form-control w-100" placeholder="Cari nama barang, kode, atau kategori..." value="{{ $search }}">
                            </div>
                            <button type="submit" class="btn btn-info btn-sm ml-2">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if($search)
                                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm ml-2">
                                    <i class="fas fa-times"></i> Hapus Filter
                                </a>
                            @endif
                        </form>
                    </div>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width:40px;"><input type="checkbox" id="select-all"></th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Kode Barang</th>
                                <th>Warna</th>
                                <th>Barcode</th>
                                <th>Rincian Yard</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" name="selected_products[]" class="row-select" data-index="{{ $loop->index }}" value="{{ $product->id }}">
                                </td>
                                <td>{{ $product->nama_barang }}</td>
                                <td>{{ $product->kategori_barang }}</td>
                                <td>{{ $product->kode_barang }}</td>
                                <td>{{ $product->warna }}</td>
                                <td>{{ $product->barcode }}</td>
                                <td>{{ $product->rincian_yard }} YARD</td>
                                <td>
                                    
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end mt-3">
                        @if(method_exists($products, 'links'))
                            {!! $products->appends(['search' => $search])->links('pagination::bootstrap-4') !!}
                        @endif
                    </div>

                        {{-- Hidden label templates for each product (used by print JS) --}}
                        <div id="label-preview-area" style="display:none;">
                            @foreach($products as $product)
                                <div class="label-container" data-index="{{ $loop->index }}" style="page-break-inside:avoid; margin-bottom:12px;">

                                    {{-- HEADER --}}
                                    <div class="label-header">
                                        <img src="{{ asset('img/CD.png') }}" class="label-logo">

                                        <div class="label-header-text">
                                            <div class="label-title">RAYON CUNDA</div>
                                            <div class="label-sub">
                                                Tersono, Kec. Tersono<br>
                                                Kabupaten Batang
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BOX BESAR --}}
                                    <div class="label-box">

                                        {{-- PRODUK BESAR --}}
                                        <div class="label-product-name">
                                            {{ $product->kategori_barang }} {{ $product->kode_barang }} {{ strtoupper($product->warna) }}
                                        </div>

                                        <div class="label-box-row">

                                            {{-- QR CODE --}}
                                            <div class="label-qr" style="margin-top: 0cm; margin-left: 1cm; margin-right: 1cm;">
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://linktr.ee/rayoncunda" alt="QR Code" style="width: 128px; height: 128px; aspect-ratio: 1/1; border: 1px solid #000;">
                                                <div class="qr-text">linktr.ee/rayoncunda</div>
                                            </div>

                                            {{-- INFO --}}
                                            <div class="label-info">
                                                <div class="info-row">
                                                    <div>
                                                        <span class="info-label">DATE:</span>
                                                        <span class="info-value">{{ date('d-m-Y') }}</span>
                                                    </div>
                                                    <div style="margin-top: 1cm;">
                                                        <span class="info-label">QTY  :</span>
                                                            <span class="info-value qty">{{ $product->rincian_yard }} YARD</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    {{-- BARCODE VERTIKAL --}}
                                    <div class="barcode-wrap">
                                        <div class="barcode-text">{{ strtoupper($product->nama_barang) }}</div>

                                        <div class="barcode-img-container">
                                            <img src="https://barcode.tec-it.com/barcode.ashx?data={{ urlencode($product->barcode) }}&code=Code128&dpi=96" class="barcode-img">
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Floating/sticky card header when scrolling */
        .card-header.flying {
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
            background: #fff;
            z-index: 1060;
        }
    </style>

    <!-- Import Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Produk dari Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="excel_file">Pilih File Excel</label>
                            <input type="file" class="form-control @error('excel_file') is-invalid @enderror" id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required>
                            @error('excel_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="form-text text-muted">
                            File Excel harus memiliki kolom: nama_barang, kategori_barang, kode_barang, warna, barcode, rincian_yard
                        </small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleSelectAll(source) {
            document.querySelectorAll('.row-select').forEach(function(cb) {
                cb.checked = source.checked;
                toggleRowHighlight(cb);
            });
            updateSelectedCount();
        }

        function toggleRowHighlight(checkbox) {
            var tr = checkbox.closest('tr');
            if (checkbox.checked) tr.classList.add('table-active');
            else tr.classList.remove('table-active');
        }

        function printWindowWithHtml(html) {
            var win = window.open('', '_blank');
            var styles = `
                <style>
                    /* =====================================================
                    FIXED LABEL TEMPLATE — MATCHES 10 × 15 CM EXACT
                    ===================================================== */

                    @page {
                        size: 10cm 15cm;
                        margin: 0;
                    }

                    #printable-area {
                        width: 812px;
                        height: 459px;
                        padding: 12px;
                        position: relative;
                        background: #FFF;
                    }



                    /* HEADER */
                    .label-header {
                        display: flex;
                        align-items: center;
                        margin-right: 3cm;
                        transform: translateX(3cm);
                    }

                    .label-logo {
                        width: 93px;
                        height: 93px;
                        aspect-ratio: 1/1;
                        border-radius: 167px;
                        margin-right: 2cm;
                        object-fit: cover;
                        border-radius: 50%;
                        display: block;
                    }

                    .label-title {
                        font-size: 26px;
                        font-weight: bold;
                        margin-right: 3cm;
                    }

                    .label-sub {
                        font-size: 13px;
                        margin-top: 4px;
                        line-height: 1.2em;
                    }

                    /* PRODUK BESAR */
                    .label-product-name {
                        width: 604px;
                        height: 82px;
                        color: #000;
                        text-align: left;
                        font-family: Inter;
                        font-size: 45px;
                        font-style: normal;
                        font-weight: 700;
                        line-height: normal;
                    }

                    /* BOX BESAR */
                    .label-box {
                        width: 587px;
                        max-width: 100%;
                        height: 291px;
                        border: 4px solid #000;
                        padding: 12px;
                        border-radius: 0 0 20px 20px;
                        margin: 10px auto 0 auto;
                        box-sizing: border-box;
                        overflow: hidden;
                    }

                    .label-box-row {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        /* Shift contents slightly to the left by ~1cm */
                        transform: translateX(-1cm);
                    }

                    .label-qr {
                        width: 7.5cm;
                        height: 4cm;
                        text-align: center;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        box-sizing: border-box;
                        margin-right: 20px;
                    }

                    .qr-text {
                        margin-top: 6px;
                        font-size: 12px;
                    }

                    /* INFO */
                    .label-info {
                        font-size: 25px;
                        text-align: left;
                        margin-left: -1cm;
                    }

                    .info-row {
                        margin-bottom: 10px;
                    }

                    .info-label {
                        font-weight: bold;
                        margin-right: 6px;
                    }

                    .qty {
                        font-size: 28px;
                        font-weight: bold;
                    }

                    /* Ensure each label creates a positioning context so absolute-positioned
                       barcode elements are contained per-label and don't overlap */
                    .label-container {
                        position: relative;
                        page-break-inside: avoid;
                    }

                    /* BARCODE VERTIKAL */
                    .barcode-wrap {
                        color: #383838;
                        font-family: Inter;
                        font-size: 20px;
                        font-style: normal;
                        font-weight: 700;
                        line-height: normal;
                        margin-top: 1cm;
                    }

                    .barcode-img {
                        color: #383838;
                        font-family: Inter;
                        font-size: 20px;
                        font-style: normal;
                        font-weight: 700;
                        line-height: normal;
                        margin-bottom: 5cm;
                        transform: rotate(-90deg);
                    }

                    .barcode-text {
                        transform: rotate(-90deg);
                        color: #383838;
                        font-family: Inter;
                        font-size: 20px;
                        font-style: normal;
                        font-weight: 700;
                        line-height: normal;
                        position: absolute;
                        top: 45%;
                        right: -15px;
                        width: 200px;
                        margin-left: 1cm;
                        white-space: nowrap;
                        word-break: keep-all;
                    }

                    .barcode-img-container {
                        position: absolute;
                        top: 70%;
                        right: -150px;
                        transform: translateY(-50%);
                        margin-bottom: 6cm;
                        margin-left: 2cm;
                    }

                    /* PRINT MODE */
                    @media print {
                        body * {
                            visibility: hidden !important;
                        }

                        #printable-area,
                        #printable-area * {
                            visibility: visible !important;
                        }

                        #printable-area {
                            position: absolute;
                            top: 0;
                            left: 0;
                        }
                    }
                </style>
            `;
            win.document.write('<!doctype html><html><head><title>Label Print</title>' + styles + '</head><body>');
            // ensure printed content is wrapped in the #printable-area so the CSS applies
            win.document.write('<div id="printable-area">' + html + '</div>');
            win.document.write('</body></html>');
            win.document.close();
            win.focus();
            setTimeout(function() { win.print(); }, 500);
        }

        function printAllLabels() {
            var content = document.getElementById('label-preview-area');
            if (!content) { alert('Tidak ada label untuk dicetak.'); return; }
            printWindowWithHtml(content.innerHTML);
        }

        function printSelectedLabels() {
            var selected = Array.from(document.querySelectorAll('.row-select:checked')).map(function(cb) { return cb.getAttribute('data-index'); });
            if (!selected.length) { alert('Pilih minimal satu baris untuk dicetak.'); return; }

            var labelArea = document.getElementById('label-preview-area');
            if (!labelArea) { alert('Tidak ada label tersedia.'); return; }

            var html = '';
            selected.forEach(function(idx) {
                var el = labelArea.querySelector('.label-container[data-index="' + idx + '"]');
                if (el) html += el.outerHTML;
            });

            if (!html) { alert('Label yang dipilih tidak ditemukan.'); return; }
            printWindowWithHtml(html);
        }

        function updateSelectedCount() {
            var count = document.querySelectorAll('.row-select:checked').length;
            var el = document.getElementById('selected-count');
            if (el) el.innerText = 'Selected: ' + count;
            var printSelectedBtn = document.getElementById('print-selected-btn');
            if (printSelectedBtn) printSelectedBtn.disabled = (count === 0);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // wire up select-all
            var selectAll = document.getElementById('select-all');
            if (selectAll) selectAll.addEventListener('change', function() { toggleSelectAll(selectAll); });

            // wire up row checkboxes and row click toggles
            document.querySelectorAll('.row-select').forEach(function(cb) {
                cb.addEventListener('change', function() { toggleRowHighlight(cb); updateSelectedCount(); });
                var tr = cb.closest('tr');
                if (tr) tr.addEventListener('click', function(e) {
                    if (e.target.tagName.toLowerCase() === 'input' || e.target.tagName.toLowerCase() === 'a' || e.target.closest('button')) return;
                    cb.checked = !cb.checked;
                    toggleRowHighlight(cb);
                    updateSelectedCount();
                });
            });

            // wire up print selected button
            var printBtn = document.getElementById('print-selected-btn');
            if (printBtn) {
                printBtn.addEventListener('click', function(e) {
                    var selected = document.querySelectorAll('.row-select:checked');
                    if (selected.length === 0) {
                        e.preventDefault();
                        alert('Pilih minimal satu baris untuk dicetak.');
                        return;
                    }
                });
            }

            updateSelectedCount();
        });

        // Floating / sticky header behaviour
        (function() {
            function initFloatingHeader() {
                var header = document.querySelector('.card > .card-header');
                if (!header) return;
                var card = header.closest('.card');
                if (!card) return;
                var cardBody = card.querySelector('.card-body');
                var origStyles = {};
                var headerTop = header.getBoundingClientRect().top + window.pageYOffset;

                function makeFloating() {
                    if (header.classList.contains('flying')) return;
                    // save some original inline styles
                    origStyles.position = header.style.position || '';
                    origStyles.left = header.style.left || '';
                    origStyles.width = header.style.width || '';
                    origStyles.top = header.style.top || '';

                    var rect = card.getBoundingClientRect();
                    header.classList.add('flying');
                    header.style.position = 'fixed';
                    header.style.top = '0';
                    header.style.left = rect.left + 'px';
                    header.style.width = rect.width + 'px';
                    // prevent content jump
                    if (cardBody) cardBody.style.paddingTop = header.offsetHeight + 'px';
                }

                function removeFloating() {
                    if (!header.classList.contains('flying')) return;
                    header.classList.remove('flying');
                    header.style.position = origStyles.position;
                    header.style.left = origStyles.left;
                    header.style.width = origStyles.width;
                    header.style.top = origStyles.top;
                    if (cardBody) cardBody.style.paddingTop = '';
                }

                function onScroll() {
                    if (window.pageYOffset > headerTop) makeFloating();
                    else removeFloating();
                }

                window.addEventListener('scroll', onScroll, { passive: true });
                window.addEventListener('resize', function() {
                    // recompute positions and sizes
                    headerTop = header.getBoundingClientRect().top + window.pageYOffset - (header.classList.contains('flying') ? window.pageYOffset : 0);
                    if (header.classList.contains('flying')) {
                        var rect = card.getBoundingClientRect();
                        header.style.left = rect.left + 'px';
                        header.style.width = rect.width + 'px';
                        if (cardBody) cardBody.style.paddingTop = header.offsetHeight + 'px';
                    }
                });
            }

            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initFloatingHeader);
            else initFloatingHeader();
        })();
    </script>
</x-app-layout>