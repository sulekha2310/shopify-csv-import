<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Upload;
use App\Models\ImportRecord;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessCsvImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $upload;

    public function __construct(Upload $upload)
    {
        $this->upload = $upload;
    }

    public function handle()
    {
        $upload = $this->upload;
        $upload->update(['status' => 'processing']);

        $success = 0;
        $failed = 0;

        try {
            $filePath = Storage::path($upload->file_path);
            $file = fopen($filePath, 'r');
            $header = fgetcsv($file);

            while (($row = fgetcsv($file)) !== false) {
                $data = array_combine($header, $row);

                $importRecord = ImportRecord::create([
                    'upload_id' => $upload->id,
                    'handle'    => $data['Handle'] ?? '',
                    'title'     => $data['Title'] ?? '',
                    'status'    => 'processing'
                ]);

                try {
                    $shopifyId = $this->createProductInShopify($data);

                    $importRecord->update([
                        'status' => 'success',
                        'shopify_product_id' => $shopifyId
                    ]);

                    $success++;

                } catch (\Exception $e) {
                    $failed++;
                    $importRecord->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage()
                    ]);

                    Log::error('Product failed: ' . $e->getMessage(), ['handle' => $data['Handle']]);
                }
            }

            fclose($file);

            $upload->update([
                'status' => 'completed',
                'total_products' => $success + $failed,
                'success_count' => $success,
                'failed_count' => $failed,
            ]);

        } catch (\Exception $e) {
            $upload->update(['status' => 'failed']);
            Log::error('CSV Job failed: ' . $e->getMessage());
        }
    }

    private function createProductInShopify($data)
    {
        $client = new Client();

        $productPayload = [
            'product' => [
                'title'        => $data['Title'],
                'body_html'    => $data['Body HTML'],
                'vendor'       => $data['Vendor'],
                'product_type' => $data['Product Type'],
                'tags'         => $data['Tags'],
                'published'    => true,
                'variants'     => [[
                    'sku'                   => $data['Variant SKU'],
                    'price'                 => (float) $data['Variant Price'],
                    'compare_at_price'      => $data['Variant Compare At Price'] ? (float)$data['Variant Compare At Price'] : null,
                    'inventory_quantity'    => (int) $data['Variant Inventory Qty'],
                    'inventory_policy'      => $data['Variant Inventory Policy'],
                    'fulfillment_service'   => $data['Variant Fulfillment Service'],
                    'weight'                => (float) $data['Variant Weight'],
                    'weight_unit'           => $data['Variant Weight Unit'],
                ]],
                'images' => [[
                    'src' => $data['Image Src'],
                    'alt' => $data['Image Alt Text']
                ]]
            ]
        ];

        // Check if product exists (Update if yes)
        $checkResponse = $client->get(env('SHOPIFY_STORE_URL') . '/admin/api/2025-01/products.json?handle=' . urlencode($data['Handle']), [
            'headers' => ['X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN')],
            'verify' => false
        ]);

        $existing = json_decode($checkResponse->getBody(), true);

        if (!empty($existing['products'])) {
            $productId = $existing['products'][0]['id'];
            // Update product
            $client->put(env('SHOPIFY_STORE_URL') . "/admin/api/2025-01/products/{$productId}.json", [
                'headers' => ['X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN')],
                'json' => $productPayload,
                'verify' => false
            ]);
        } else {
            // Create new product
            $response = $client->post(env('SHOPIFY_STORE_URL') . '/admin/api/2025-01/products.json', [
                'headers' => ['X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN')],
                'json' => $productPayload,
                'verify' => false
            ]);

            $result = json_decode($response->getBody(), true);
            $productId = $result['product']['id'];
        }

        // Add to Collection (ignore if already exists)
        try {
            $client->post(env('SHOPIFY_STORE_URL') . '/admin/api/2025-01/collects.json', [
                'headers' => [
                    'X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN'),
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'collect' => [
                        'product_id'    => $productId,
                        'collection_id' => (int) env('SHOPIFY_COLLECTION_ID')
                    ]
                ],
                'verify' => false
            ]);

            Log::info('✅ Added to collection', [
                'handle' => $data['Handle'],
                'product_id' => $productId
            ]);

        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'already exists in this collection')) {
                Log::info('✅ Product already in collection', ['handle' => $data['Handle']]);
            } else {
                Log::error('❌ Collection failed', ['error' => $e->getMessage()]);
            }
        }

        return $productId;
    }
}