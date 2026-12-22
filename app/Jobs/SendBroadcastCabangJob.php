<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendBroadcastCabangJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $nama_cabang;
    protected string $contact_1;
    protected array $items;
    protected string $nama_pt;

    public function __construct(string $nama_cabang, string $contact_1, array $items, string $nama_pt = 'MAKMUR PERMATA')
    {
        $this->nama_cabang = $nama_cabang;
        $this->contact_1 = $contact_1;
        $this->items = $items;
        $this->nama_pt = $nama_pt;
    }

    private function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }
        return $digits;
    }

    public function handle(): void
    {
        $phone = $this->normalizePhone($this->contact_1);
        if ($phone === '') {
            Log::warning("SendBroadcastCabangJob skipped: empty normalized phone for {$this->nama_cabang}");
            return;
        }

        $namaPt = !empty($this->nama_pt) ? strtoupper($this->nama_pt) : 'MAKMUR PERMATA';
        $namaCabang = strtoupper($this->nama_cabang);

        $lines = [];
        $totalPiutang = 0;
        foreach ($this->items as $idx => $it) {
            $no = $idx + 1;
            $nominal = 'Rp ' . number_format((float) $it['sisa_piutang'], 0, ',', '.');
            $jt = date('d-m-Y', strtotime($it['jatuh_tempo']));
            $totalPiutang += (float) $it['sisa_piutang'];
            $lines[] = "{$no}. *{$it['nama_pelanggan']}* ({$it['kode_pelanggan']})\n"
                . "   Faktur: {$it['no_faktur']} | JT: {$jt} ({$it['status_jatuh_tempo']})\n"
                . "   Sales: {$it['nama_salesman']} | Sisa: *{$nominal}*";
        }

        $formattedTotal = 'Rp ' . number_format($totalPiutang, 0, ',', '.');
        $jmlFaktur = count($this->items);

        $message = "*PENGINGAT PIUTANG JATUH TEMPO - {$namaPt}*\n"
            . "Dari: *Kantor Pusat*\n"
            . "Kepada: *Cabang {$namaCabang}*\n\n"
            . "Mohon tindak lanjut penagihan untuk daftar piutang berikut ({$jmlFaktur} faktur):\n\n"
            . implode("\n\n", $lines) . "\n\n"
            . "*Total Sisa Piutang: {$formattedTotal}*\n\n"
            . "Terima kasih.";

        $gatewayUrl = config('services.wa_gateway.url', 'https://wa.portalmp.com');
        $apiKey = config('services.wa_gateway.api_key', 'uxlLxWx36Q4KzaPlbFMCsuCRO7MvXn');
        $sender = config('services.wa_gateway.sender', '6289670444321');

        $payload = [
            'api_key' => $apiKey,
            'sender' => $sender,
            'number' => $phone,
            'message' => $message,
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $gatewayUrl . '/send-message',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            Log::error("Curl error sending WA cabang ({$namaCabang}) to {$phone}: " . curl_error($curl));
        } else {
            Log::info("WA tagihan cabang ({$namaCabang}) sent to {$phone}: " . $response);
        }
        curl_close($curl);
    }
}
