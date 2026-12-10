<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk #{{ $transaction->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; margin: 0; padding: 0; background: #f3f4f6; }
        .toolbar { max-width: 400px; margin: 10px auto; display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }
        .toolbar button, .toolbar select { padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; background: #fff; cursor: pointer; }
        .toolbar .primary { background: #16a34a; color: #fff; border: none; }
        .receipt-wrap { display: flex; justify-content: center; padding: 10px; }
        .receipt { background: #fff; padding: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .receipt.w58 { width: 58mm; }
        .receipt.w80 { width: 80mm; }
        .receipt .center { text-align: center; }
        .receipt .title { font-size: 14px; font-weight: bold; margin: 0; }
        .receipt .meta { font-size: 11px; margin: 2px 0; }
        .receipt table { width: 100%; border-collapse: collapse; font-size: 11px; }
        .receipt td { padding: 2px 0; vertical-align: top; }
        .receipt .line { border-top: 1px dashed #000; margin: 6px 0; }
        .receipt .row { display: flex; justify-content: space-between; font-size: 11px; }
        .receipt .bold { font-weight: bold; }
        .receipt .footer { text-align: center; font-size: 10px; margin-top: 6px; }

        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .receipt-wrap { padding: 0; }
            .receipt { box-shadow: none; margin: 0 auto; }
            @page { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <select id="paperSize" onchange="setPaper(this.value)">
            <option value="w58">58 mm</option>
            <option value="w80">80 mm</option>
        </select>
        <button class="primary" onclick="window.print()">Cetak (Browser)</button>
        <button onclick="printBluetooth()">Cetak Bluetooth (ESC-POS)</button>
        <a href="{{ route('transactions.index') }}" style="padding:8px 12px;">Kembali</a>
    </div>

    <div class="receipt-wrap">
        <div id="receipt" class="receipt w58">
            <div class="center">
                <p class="title">POS KASIR</p>
                <p class="meta">Struk #{{ $transaction->id }}</p>
                <p class="meta">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
                <p class="meta">Kasir: {{ $transaction->user->name ?? '-' }}</p>
            </div>
            <div class="line"></div>
            <table>
                @foreach ($transaction->items as $item)
                    <tr>
                        <td colspan="2">{{ $item->nama_produk }}</td>
                    </tr>
                    <tr>
                        <td>{{ $item->qty }} x {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td style="text-align:right;">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </table>
            <div class="line"></div>
            <div class="row bold"><span>Total</span><span>{{ number_format($transaction->total, 0, ',', '.') }}</span></div>
            <div class="row"><span>Bayar</span><span>{{ number_format($transaction->bayar, 0, ',', '.') }}</span></div>
            <div class="row"><span>Kembalian</span><span>{{ number_format($transaction->kembalian, 0, ',', '.') }}</span></div>
            <div class="line"></div>
            <div class="footer">Terima kasih atas kunjungan Anda</div>
        </div>
    </div>

    <script>
        function setPaper(size) {
            const r = document.getElementById('receipt');
            r.classList.remove('w58', 'w80');
            r.classList.add(size);
        }

        async function printBluetooth() {
            if (!navigator.bluetooth) { alert('Web Bluetooth tidak didukung browser ini.'); return; }
            try {
                const device = await navigator.bluetooth.requestDevice({
                    filters: [{ services: ['000018f0-0000-1000-8000-00805f9b34fb'] }],
                    optionalServices: ['000018f0-0000-1000-8000-00805f9b34fb']
                });
                const server = await device.gatt.connect();
                const service = await server.getPrimaryService('000018f0-0000-1000-8000-00805f9b34fb');
                const char = await service.getCharacteristic('00002af1-0000-1000-8000-00805f9b34fb');

                const encoder = new TextEncoder();
                const lines = [];
                lines.push('POS KASIR\n');
                lines.push('Struk #' + {{ $transaction->id }} + '\n');
                lines.push('{{ $transaction->created_at->format("d/m/Y H:i:s") }}\n');
                @foreach ($transaction->items as $item)
                lines.push('{{ $item->nama_produk }}\n');
                lines.push('  {{ $item->qty }} x {{ number_format($item->harga_jual, 0, ",", ".") }} = {{ number_format($item->subtotal, 0, ",", ".") }}\n');
                @endforeach
                lines.push('----------------\n');
                lines.push('Total: {{ number_format($transaction->total, 0, ",", ".") }}\n');
                lines.push('Bayar: {{ number_format($transaction->bayar, 0, ",", ".") }}\n');
                lines.push('Kembali: {{ number_format($transaction->kembalian, 0, ",", ".") }}\n');
                lines.push('\nTerima kasih\n\n');

                // ESC/POS init + text
                const init = new Uint8Array([0x1B, 0x40]);
                await char.writeValue(init);
                for (const l of lines) {
                    await char.writeValue(encoder.encode(l));
                }
                // cut
                await char.writeValue(new Uint8Array([0x1D, 0x56, 0x00]));
                alert('Struk terkirim ke printer.');
            } catch (e) {
                alert('Gagal cetak Bluetooth: ' + e.message);
            }
        }
    </script>
</body>
</html>
