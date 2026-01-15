<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->service_order_id }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            /* Monospace for receipts */
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 2px 0;
        }

        .info-grid {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 1px dashed #000;
            /* Dashed line separator */
            padding-bottom: 10px;
        }

        .left-info,
        .right-info {
            width: 48%;
        }

        .info-row {
            display: flex;
            margin-bottom: 2px;
        }

        .label {
            width: 80px;
        }

        .table-container {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            text-align: left;
            padding: 4px 0;
        }

        th {
            border-bottom: 1px solid #000;
            text-transform: uppercase;
        }

        .text-right {
            text-align: right;
        }

        .section-title {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 10px;
            margin-bottom: 5px;
            display: block;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #000;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
        }

        .totals {
            width: 300px;
            float: right;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .grand-total {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px dashed #000;
            padding-top: 4px;
        }

        .signatures {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            text-align: center;
        }

        .sig-box {
            width: 30%;
        }

        .sig-line {
            margin-top: 40px;
            border-top: 1px solid #000;
        }

        .lunas-stamp {
            border: 2px solid #555;
            color: #555;
            padding: 5px 10px;
            font-size: 20px;
            font-weight: bold;
            position: absolute;
            right: 150px;
            top: 250px;
            /* Adjust based on content */
            transform: rotate(-15deg);
            opacity: 0.5;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h1>Faktur Penjualan</h1>
            <p>{{ $order->nama_perusahaan }}</p>
        </div>

        <div class="info-grid">
            <div class="left-info">
                <div class="info-row"><span class="label">Date</span> : {{ $order->tanggal }}</div>
                <div class="info-row"><span class="label">Invoice No</span> :
                    INV-{{ str_pad($order->service_order_id, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="info-row"><span class="label">Plate No</span> : {{ $order->motor->no_polisi }}</div>
                <div class="info-row"><span class="label">Name</span> : {{ $order->customer->nama }}</div>
                <div class="info-row"><span class="label">Phone</span> : {{ $order->customer->no_telepon }}</div>
            </div>
            <div class="right-info">
                <div class="info-row"><span class="label">Advisor</span> : {{ $order->serviceAdvisor->nama_advisor }}
                </div>
                <div class="info-row"><span class="label">Frame No</span> : {{ $order->motor->no_rangka }}</div>
                <div class="info-row"><span class="label">Engine No</span> : {{ $order->motor->no_mesin }}</div>
                <div class="info-row"><span class="label">Motor</span> : {{ $order->motor->tipe_motor }}</div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Total Item</th>
                        <th>Order No</th>
                        <th>Name Item</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Packages -->
                    @if($packages->count() > 0)
                        <tr>
                            <td colspan="6"><span class="section-title">Service / Packages</span></td>
                        </tr>
                        @foreach($packages as $pkg)
                            <tr>
                                <td>1</td>
                                <td>{{ $pkg->order_no ?? '-' }}</td>
                                <td>{{ $pkg->nama_item }}</td>
                                <td class="text-right">{{ number_format($pkg->total / $pkg->qty, 0, ',', '.') }}</td>
                                <td class="text-right">{{ $pkg->qty }}</td>
                                <td class="text-right">{{ number_format($pkg->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @endif

                    <!-- Spareparts -->
                    @if($spareparts->count() > 0)
                        <tr>
                            <td colspan="6"><span class="section-title">Spare Parts</span></td>
                        </tr>
                        @foreach($spareparts as $part)
                            <tr>
                                <td>1</td>
                                <td>{{ $part->order_no ?? '-' }}</td>
                                <td>{{ $part->nama_item }}</td>
                                <td class="text-right">{{ number_format($part->total / $part->qty, 0, ',', '.') }}</td>
                                <td class="text-right">{{ $part->qty }}</td>
                                <td class="text-right">{{ number_format($part->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div class="lunas-stamp">LUNAS</div>

        <div class="footer">
            <div style="font-size: 10px; width: 60%">
                Harga sudah termasuk PPN. <br>
                Informasi: Service selanjutnya pada
                {{ \Carbon\Carbon::parse($order->tanggal)->addMonths(2)->format('d/m/Y') }}. <br>
                Barang yang sudah dibeli tidak dapat dikembalikan.
            </div>

            <div class="totals">
                <div class="total-row"><span>Total Service</span> <span>Rp
                        {{ number_format($order->total_service, 0, ',', '.') }}</span></div>
                <div class="total-row"><span>Total Sparepart</span> <span>Rp
                        {{ number_format($order->total_sparepart, 0, ',', '.') }}</span></div>
                <div class="total-row grand-total"><span>Total Bayar</span> <span>Rp
                        {{ number_format($order->total_bayar, 0, ',', '.') }}</span></div>
            </div>
        </div>

        <div class="signatures">
            <div class="sig-box">
                Service Advisor
                <div class="sig-line"></div>
            </div>
            <div class="sig-box">
                Konsumen
                <div class="sig-line"></div>
            </div>
            <div class="sig-box">
                Cashier
                <div class="sig-line"></div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; font-style: italic; font-weight: bold;">
            MELAYANI TANPA IMBALAN / TIPS
        </div>
    </div>
</body>

</html>