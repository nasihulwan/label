<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Preview Import Excel</h3>
                    <div class="card-tools">
                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                    </div>
                </div>
                <div class="card-body">
                    <p>Tinjau data di bawah ini. Klik "Konfirmasi Import" untuk menyimpan ke database.</p>

                    @if(empty($rows))
                        <div class="alert alert-warning">File kosong atau tidak ada sheet pertama.</div>
                    @else
                        <div class="table-responsive" id="import-preview-table">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th style="width:40px;"><input type="checkbox" id="select-all" onchange="toggleSelectAll(this)"></th>
                                        @foreach($rows[0] as $heading)
                                            <th>{{ $heading }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($rows, 1) as $row)
                                        <tr>
                                            <td class="text-center"><input type="checkbox" class="row-select" data-index="{{ $loop->index }}" value="{{ $loop->index }}"></td>
                                            @foreach($row as $cell)
                                                <td>{{ $cell }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Prepare label-ready rows for printing using the same fields as show.blade.php --}}
                        @php
                            $headers = $rows[0] ?? [];
                            // normalize header names to snake_case
                            $normalizedHeaders = [];
                            foreach ($headers as $i => $h) {
                                $k = is_string($h) ? strtolower(trim($h)) : '';
                                $k = preg_replace('/[^a-z0-9]+/', '_', $k);
                                $normalizedHeaders[$i] = $k;
                            }

                            $mapped = [];
                            $dataRows = array_slice($rows, 1);

                            if (!empty($normalizedHeaders) && array_filter($normalizedHeaders)) {
                                // map by header names
                                foreach ($dataRows as $r) {
                                    $rowAssoc = [];
                                    foreach ($r as $idx => $cell) {
                                        $key = $normalizedHeaders[$idx] ?? null;
                                        if ($key) {
                                            $rowAssoc[$key] = $cell;
                                        }
                                    }

                                    // normalize to expected keys
                                    $mapped[] = [
                                        'nama_barang' => $rowAssoc['nama_barang'] ?? $rowAssoc['nama'] ?? ($r[0] ?? ''),
                                        'kategori_barang' => $rowAssoc['kategori_barang'] ?? $rowAssoc['kategori'] ?? ($r[1] ?? ''),
                                        'kode_barang' => $rowAssoc['kode_barang'] ?? $rowAssoc['kode'] ?? ($r[2] ?? ''),
                                        'warna' => $rowAssoc['warna'] ?? ($r[3] ?? ''),
                                        'barcode' => $rowAssoc['barcode'] ?? ($r[4] ?? ''),
                                        'rincian_yard' => $rowAssoc['rincian_yard'] ?? $rowAssoc['rincian'] ?? $rowAssoc['yard'] ?? ($r[5] ?? ''),
                                    ];
                                }
                            } else {
                                // fallback to positional mapping
                                foreach ($dataRows as $r) {
                                    $mapped[] = [
                                        'nama_barang' => $r[0] ?? '',
                                        'kategori_barang' => $r[1] ?? '',
                                        'kode_barang' => $r[2] ?? '',
                                        'warna' => $r[3] ?? '',
                                        'barcode' => $r[4] ?? '',
                                        'rincian_yard' => $r[5] ?? '',
                                    ];
                                }
                            }
                        @endphp

                        {{-- Hidden label preview area rendered server-side for printing --}}
                        <div id="label-preview-area" style="display:none;">
                            @foreach($mapped as $m)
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
                                            {{ $m['kategori_barang'] }} {{ $m['kode_barang'] }} {{ strtoupper($m['warna']) }}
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
                                                        <span class="info-value qty">{{ $m['rincian_yard'] }} YARD</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    {{-- BARCODE VERTIKAL --}}
                                    <div class="barcode-wrap">
                                        <div class="barcode-text">{{ strtoupper($m['nama_barang']) }}</div>

                                        <div class="barcode-img-container">
                                            <img src="https://barcode.tec-it.com/barcode.ashx?data={{ urlencode($m['barcode']) }}&code=Code128&dpi=96" class="barcode-img">
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-3">
                        <form action="{{ route('products.import.confirm') }}" method="POST" style="display:inline-block;">
                            @csrf
                            <input type="hidden" name="storedPath" value="{{ $storedPath }}">
                            <button type="submit" class="btn btn-primary">Konfirmasi Import</button>
                        </form>

                        <button type="button" class="btn btn-outline-secondary ml-2" onclick="printAllLabels()">
                            <i class="fas fa-print"></i> Print All Labels
                        </button>

                        <button type="button" class="btn btn-outline-secondary ml-2" onclick="printSelectedLabels()">
                            <i class="fas fa-check-square"></i> Print Selected Labels
                        </button>

                        <span id="selected-count" class="ml-3" style="margin-left:12px; font-weight:600;">Selected: 0</span>

                        <a href="{{ route('products.index') }}" class="btn btn-secondary ml-2">Batal</a>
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
                            if (checkbox.checked) {
                                tr.classList.add('table-active');
                            } else {
                                tr.classList.remove('table-active');
                            }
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
                            win.document.write('<!doctype html><html><head><title>Label Preview</title>' + styles + '</head><body>');
                            // wrap content so the print CSS targets printable-area
                            win.document.write('<div id="printable-area">' + html + '</div>');
                            win.document.write('</body></html>');
                            win.document.close();
                            win.focus();
                            setTimeout(function() { win.print(); }, 500);
                        }

                        function printAllLabels() {
                            var content = document.getElementById('label-preview-area');
                            if (!content) { alert('Tidak ada data untuk dicetak.'); return; }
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

                        // Update the selected count element
                        function updateSelectedCount() {
                            var count = document.querySelectorAll('.row-select:checked').length;
                            var el = document.getElementById('selected-count');
                            if (el) el.innerText = 'Selected: ' + count;
                        }

                        // Attach click handlers to row checkboxes to toggle row highlight and update count
                        document.addEventListener('DOMContentLoaded', function() {
                            document.querySelectorAll('.row-select').forEach(function(cb) {
                                cb.addEventListener('change', function() {
                                    toggleRowHighlight(cb);
                                    updateSelectedCount();
                                });
                                // allow clicking the row to toggle the checkbox
                                var tr = cb.closest('tr');
                                tr.addEventListener('click', function(e) {
                                    if (e.target.tagName.toLowerCase() === 'input') return; // ignore actual checkbox clicks double-handling
                                    cb.checked = !cb.checked;
                                    toggleRowHighlight(cb);
                                    updateSelectedCount();
                                });
                            });
                            // initialize selected count in case some checkboxes were pre-checked
                            updateSelectedCount();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
