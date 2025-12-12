<x-app-layout>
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

@foreach($products as $product)
<div id="printable-area">
    <div class="label-header">
        <img class="label-logo" src="{{ asset('img/CD.png') }}" alt="Logo">
        <div class="label-title">CUNDA</div>
        <div class="label-sub">Product Label</div>
    </div>
    <div class="label-product-name">{{ $product->nama_barang }}</div>
    <div class="label-box">
        <div class="label-box-row">
            <div class="label-qr">
                <div>QR Code</div>
                <div class="qr-text">{{ $product->barcode }}</div>
            </div>
            <div class="label-info">
                <div class="info-row"><span class="info-label">Kategori:</span> {{ $product->kategori_barang }}</div>
                <div class="info-row"><span class="info-label">Kode:</span> {{ $product->kode_barang }}</div>
                <div class="info-row"><span class="info-label">Warna:</span> {{ $product->warna }}</div>
                <div class="info-row"><span class="info-label">Yard:</span> {{ $product->rincian_yard }} YARD</div>
                <div class="info-row"><span class="qty">Qty: 1</span></div>
            </div>
        </div>
    </div>
    <div class="barcode-wrap">
        <div class="barcode-img-container">
            <div class="barcode-img">{{ $product->barcode }}</div>
        </div>
        <div class="barcode-text">{{ $product->barcode }}</div>
    </div>
</div>
@endforeach

<script>
    window.onload = function() {
        window.print();
    };
</script>
</x-app-layout>