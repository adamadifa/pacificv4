<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class sendActivityJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */

    protected $id_group_wa;
    protected $nama;
    protected $cabang;
    protected $activity;
    protected $foto;
    protected $lv;

    public function __construct($id_group_wa, $nama, $cabang, $activity, $foto, $lv)
    {
        //

        $this->id_group_wa = $id_group_wa;
        $this->nama = $nama;
        $this->cabang = $cabang;
        $this->activity = $activity;
        $this->foto = $foto;
        $this->lv = $lv;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $gatewayUrl = config('services.wa_gateway.url', 'https://wa.portalmp.com');
        $apiKey = config('services.wa_gateway.api_key', 'uxlLxWx36Q4KzaPlbFMCsuCRO7MvXn');
        $sender = config('services.wa_gateway.sender', '6289670444321');

        $caption = '*' . $this->nama . ': (' . $this->cabang . ')* ' . $this->activity;
        $hasFoto = !empty($this->foto) && $this->foto !== 'default.jpg';

        if ($hasFoto) {
            $url = rtrim(config('app.url', 'https://app.portalmp.com'), '/') . "/storage/uploads/aktifitas_smm/";
            $storagePath = 'uploads/aktifitas_smm/' . $this->foto;
            $fileBase64 = Storage::disk('public')->exists($storagePath)
                ? base64_encode(Storage::disk('public')->get($storagePath))
                : null;

            $pesan = [
                'api_key' => $apiKey,
                'sender' => $sender,
                'number' => $this->id_group_wa,
                'media_type' => 'image',
                'caption' => $caption,
                'url' => $url . $this->foto,
                'file_base64' => $fileBase64,
            ];
            $endpoint = $gatewayUrl . '/send-media';
        } else {
            $pesan = [
                'api_key' => $apiKey,
                'sender' => $sender,
                'number' => $this->id_group_wa,
                'message' => $caption,
            ];
            $endpoint = $gatewayUrl . '/send-message';
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($pesan),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            Log::error("WA Gateway error ke {$this->id_group_wa}: " . curl_error($curl));
        } else {
            Log::info("WA Gateway response ke {$this->id_group_wa}: " . $response);
        }
        curl_close($curl);
        // if ($this->lv == "gm marketing") {
        //     foreach ($group_wa as $d) {
        //         $pesan = [
        //             'api_key' => 'B2TSubtfeWwb3eDHdIyoa0qRXJVgq8',
        //             'sender' => '6289670444321',
        //             'number' => $d,
        //             'media_type' => 'image',
        //             'caption' => '*' . $this->nama . ': (' . $this->cabang . ')* ' . $this->activity,
        //             'url' => $url . $this->foto
        //         ];

        //         $curl = curl_init();

        //         curl_setopt_array($curl, [
        //             CURLOPT_URL => 'https://wa.pedasalami.com/send-media',
        //             CURLOPT_RETURNTRANSFER => true,
        //             CURLOPT_ENCODING => '',
        //             CURLOPT_MAXREDIRS => 10,
        //             CURLOPT_TIMEOUT => 30, // jangan 0 biar tidak ngegantung
        //             CURLOPT_FOLLOWLOCATION => true,
        //             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //             CURLOPT_CUSTOMREQUEST => 'POST',
        //             CURLOPT_POSTFIELDS => json_encode($pesan),
        //             CURLOPT_HTTPHEADER => [
        //                 'Content-Type: application/json'
        //             ],
        //         ]);

        //         $response = curl_exec($curl);

        //         if (curl_errno($curl)) {
        //             Log::error("Curl error ke {$d}: " . curl_error($curl));
        //         } else {
        //             Log::info("Pesan terkirim ke {$d}: " . $response);
        //         }

        //         curl_close($curl);

        //         sleep(5); // boleh ada jeda
        //     }
        // } else {
        //     $pesan = [
        //         'api_key' => 'B2TSubtfeWwb3eDHdIyoa0qRXJVgq8',
        //         'sender' => '6289670444321',
        //         'number' => $this->id_group_wa,
        //         'media_type' => 'image',
        //         'caption' => '*' . $this->nama . ': (' . $this->cabang . ')* ' . $this->activity,
        //         'url' => $url . $this->foto
        //     ];

        //     $curl = curl_init();

        //     curl_setopt_array($curl, array(
        //         CURLOPT_URL => 'https://wa.pedasalami.com/send-media',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING => '',
        //         CURLOPT_MAXREDIRS => 10,
        //         CURLOPT_TIMEOUT => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST => 'POST',
        //         CURLOPT_POSTFIELDS => json_encode($pesan),
        //         CURLOPT_HTTPHEADER => array(
        //             'Content-Type: application/json'
        //         ),
        //     ));

        //     $response = curl_exec($curl);
        //     curl_close($curl);
        // }
    }
}
