<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNotifAgenKomplainJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $agentName;
    protected string $agentPhone;
    protected string $noKomplain;
    protected string $namaPelanggan;
    protected string $namaCabang;
    protected string $kategori;
    protected string $isiKomplain;
    protected string $detailUrl;

    public function __construct(
        string $agentName,
        string $agentPhone,
        string $noKomplain,
        string $namaPelanggan,
        string $namaCabang,
        string $kategori,
        string $isiKomplain,
        string $detailUrl
    ) {
        $this->agentName = $agentName;
        $this->agentPhone = $agentPhone;
        $this->noKomplain = $noKomplain;
        $this->namaPelanggan = $namaPelanggan;
        $this->namaCabang = $namaCabang;
        $this->kategori = $kategori;
        $this->isiKomplain = $isiKomplain;
        $this->detailUrl = $detailUrl;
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
        $phone = $this->normalizePhone($this->agentPhone);
        if ($phone === '') {
            Log::warning("SendNotifAgenKomplainJob skipped: empty normalized phone for {$this->agentName}");
            return;
        }

        $message = "*PENUGASAN KOMPLAIN PELANGGAN*\n\n"
            . "Halo *{$this->agentName}*,\n"
            . "Anda ditugaskan untuk menangani komplain pelanggan berikut:\n\n"
            . "- No. Komplain: *{$this->noKomplain}*\n"
            . "- Pelanggan: *{$this->namaPelanggan}*\n"
            . "- Cabang: {$this->namaCabang}\n"
            . "- Kategori: {$this->kategori}\n\n"
            . "*Detail Komplain:*\n"
            . "{$this->isiKomplain}\n\n"
            . "Silakan cek dan tindak lanjuti melalui link berikut:\n"
            . "{$this->detailUrl}";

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
            Log::error("Curl error sending WA notif agen ({$this->agentName}) to {$phone}: " . curl_error($curl));
        } else {
            Log::info("WA notif komplain sent to agen {$this->agentName} ({$phone}): " . $response);
        }
        curl_close($curl);
    }
}
