<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProdukRequest;
use App\Services\ProdukService;
use App\Http\Resources\ProdukResource;
use App\Services\KategoriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProdukController extends Controller
{
    protected $produkService;
    protected $kategoriService;

    public function __construct(ProdukService $produkService, KategoriService $kategoriService)
    {
        $this->produkService = $produkService;
        $this->kategoriService = $kategoriService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $produkCollection = $this->produkService->getAllProduk('id');
        if (!empty($search)) {
            $produkCollection = $produkCollection->filter(function ($produk) use ($search) {
                $searchTerm = strtolower($search);

                // Search di nama produk (Indonesia)
                $namaId = strtolower($produk->translations->where('bahasa', 'id')->first()->nama ?? '');

                // Search di deskripsi (Indonesia)
                $deskripsiId = strtolower($produk->translations->where('bahasa', 'id')->first()->deskripsi ?? '');

                // Search di harga
                $harga = strtolower((string)$produk->harga);

                // Search di kategori
                $kategori = strtolower($produk->kategori->first()->translations->where('bahasa', 'id')->first()->nama ?? '');

                return str_contains($namaId, $searchTerm) ||
                    str_contains($deskripsiId, $searchTerm) ||
                    str_contains($harga, $searchTerm) ||
                    str_contains($kategori, $searchTerm);
            })->values();
        }

        // Jika request AJAX, return JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $produkCollection,
                'count' => count($produkCollection),
                'search' => $search
            ]);
        }
        return view('admin.produk.index', [
            'products' => $produkCollection,
            'title' => 'Daftar Produk',
            'lang' => 'id'
        ]);
    }

    public function create()
    {
        // Ambil semua kategori untuk form
        $kategoriList = $this->kategoriService->getAllKategori();
        return view('admin.produk.create', compact('kategoriList'));
    }

    public function show($id, Request $request)
    {

        // Ambil single produk

        $data = $this->produkService->getProdukByIdAdmin($id);

        return view('admin.produk.detail', [

            'product' => $data,
            'title' => 'Detail Produk',
        ]);
    }

    public function store(StoreProdukRequest $request)
    {
        try {
            // ✅ Get validated data dari StoreProdukRequest
            $validatedData = $request->validated();

            // ✅ Additional data integrity checks
            $errors = [];

            // Check if translations structure is complete
            if (!$this->isTranslationsComplete($validatedData)) {
                $errors[] = 'Data translasi tidak lengkap';
            }

            // Check if required manfaat exists
            if (!$this->hasRequiredManfaat($validatedData)) {
                $errors[] = 'Setiap bahasa harus memiliki minimal 1 manfaat';
            }



            // ✅ If validation fails, don't send to database
            if (!empty($errors)) {
                return redirect()->back()
                    ->withErrors($errors)
                    ->withInput()
                    ->with('error', 'Data tidak valid! Periksa kembali form Anda.');
            }


            // dd($validatedData);
            // ✅ Clean and prepare data sebelum kirim ke service
            $cleanData = $this->prepareCleanData($validatedData);

            // ✅ Only send to service if all checks pass
            // dd($cleanData);
            $serviceResponse = $this->produkService->createProdukWithTranslations($cleanData);

            return redirect()->route('admin.produk.index')
                ->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            Log::error('Store Produk Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    }

    /**
     * Check if translations structure is complete
     */
    private function isTranslationsComplete($data): bool
    {
        if (!isset($data['translations']) || !is_array($data['translations'])) {
            return false;
        }

        $requiredLangs = ['id', 'en'];
        $requiredFields = ['nama', 'deskripsi'];

        foreach ($requiredLangs as $lang) {
            if (!isset($data['translations'][$lang])) {
                return false;
            }

            foreach ($requiredFields as $field) {
                if (empty($data['translations'][$lang][$field])) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Check if each language has at least 1 manfaat
     */
    private function hasRequiredManfaat($data): bool
    {
        $requiredLangs = ['id', 'en'];

        foreach ($requiredLangs as $lang) {
            if (
                !isset($data['translations'][$lang]['manfaat']) ||
                !is_array($data['translations'][$lang]['manfaat'])
            ) {
                return false;
            }

            $manfaat = array_filter($data['translations'][$lang]['manfaat'], function ($item) {
                return !empty(trim($item));
            });

            if (empty($manfaat)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if image URL is accessible (basic check)
     */
    private function isImageUrlValid($data): bool
    {
        if (empty($data['image_url'])) {
            return true; // OK jika kosong, akan pakai default
        }

        // Basic URL validation (sudah divalidasi di StoreProdukRequest)
        // Tambahan: check if URL returns successful response
        try {
            $headers = @get_headers($data['image_url'], 1);
            return $headers && strpos($headers[0], '200') !== false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Clean and prepare data for service
     */
    private function prepareCleanData($data): array
    {
        return [
            'harga' => (int) $data['harga'],
            'stok' => (int) $data['stok'],
            'satuan' => trim($data['satuan']),
            'image' => $data['image'] ?? null, // Add image file,
            'translations' => [
                'id' => [
                    'nama' => trim($data['translations']['id']['nama']),
                    'deskripsi' => trim($data['translations']['id']['deskripsi']),
                    'manfaat' => array_values(array_filter(array_map('trim', $data['translations']['id']['manfaat'] ?? []))),
                    'bahasa' => 'id'
                ],
                'en' => [
                    'nama' => trim($data['translations']['en']['nama']),
                    'deskripsi' => trim($data['translations']['en']['deskripsi']),
                    'manfaat' => array_values(array_filter(array_map('trim', $data['translations']['en']['manfaat'] ?? []))),
                    'bahasa' => 'en'
                ]
            ],
            'kategori_ids' => $data['kategori_ids'] ?? []
        ];
    }

    public function destroy($id)
    {
        try {
            // ✅ Check if product exists
            $produk = $this->produkService->getProdukById($id);

            if (!$produk) {
                return redirect()->route('admin.produk.index')
                    ->with('error', 'Produk tidak ditemukan!');
            }

            // ✅ Get product name for success message
            $produkName = $produk->translations->where('bahasa', 'id')->first()->nama ?? 'Produk';

            // ✅ Delete product through service
            $deleteResult = $this->produkService->delete($id);

            if ($deleteResult) {
                return redirect()->route('admin.produk.index')
                    ->with('success', "Produk '{$produkName}' berhasil dihapus!");
            } else {
                return redirect()->route('admin.produk.index')
                    ->with('error', 'Gagal menghapus produk. Silakan coba lagi.');
            }
        } catch (\Exception $e) {
            Log::error('Delete Produk Error:', [
                'id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('admin.produk.index')
                ->with('error', 'Terjadi kesalahan sistem saat menghapus produk.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return redirect()->back()
                    ->with('error', 'Tidak ada produk yang dipilih untuk dihapus.');
            }

            $deletedCount = 0;
            $errors = [];

            foreach ($ids as $id) {
                try {
                    $result = $this->produkService->delete($id);
                    if ($result) {
                        $deletedCount++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Gagal menghapus produk ID: {$id}";
                }
            }

            $message = "Berhasil menghapus {$deletedCount} produk.";
            if (!empty($errors)) {
                $message .= " " . implode(', ', $errors);
            }

            return redirect()->route('admin.produk.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Bulk Delete Produk Error:', [
                'message' => $e->getMessage(),
                'ids' => $request->input('ids', [])
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan sistem saat menghapus produk.');
        }
    }

    public function edit($id, Request $request)
    {
        try {

            // Get product with translations
            $produk = $this->produkService->getProdukByIdAdmin($id);
            $kategoriList = $this->kategoriService->getAllKategori();

            if (!$produk) {
                return redirect()->route('admin.produk.index')
                    ->with('error', 'Produk tidak ditemukan!');
            }

            return view('admin.produk.edit', [
                'product' => $produk,
                'title' => 'Edit Produk',
                'kategoriList' => $kategoriList
            ]);
        } catch (\Exception $e) {
            Log::error('Edit Produk Error:', [
                'id' => $id,
                'message' => $e->getMessage()
            ]);

            return redirect()->route('admin.produk.index')
                ->with('error', 'Terjadi kesalahan saat mengambil data produk.');
        }
    }

    public function update(StoreProdukRequest $request, $id)
    {

        try {
            // Check if product exists
            $existingProduk = $this->produkService->getProdukById(id: $id);

            if (!$existingProduk) {
                return redirect()->route('admin.produk.index')
                    ->with('error', 'Produk tidak ditemukan!');
            }

            // Get validated data
            $validatedData = $request->validated();

            // Additional validation checks (sama seperti store method)
            $errors = [];

            if (!$this->isTranslationsComplete($validatedData)) {
                $errors[] = 'Data translasi tidak lengkap';
            }

            if (!$this->hasRequiredManfaat($validatedData)) {
                $errors[] = 'Setiap bahasa harus memiliki minimal 1 manfaat';
            }

            if (!$this->isImageUrlValid($validatedData)) {
                $errors[] = 'URL gambar tidak valid atau tidak dapat diakses';
            }

            if (!empty($errors)) {
                return redirect()->back()
                    ->withErrors($errors)
                    ->withInput()
                    ->with('error', 'Data tidak valid! Periksa kembali form Anda.');
            }

            // Clean and prepare data
            $cleanData = $this->prepareCleanData($validatedData);

            // Update through service
            $updateResult = $this->produkService->updateProdukWithTranslations($id, $cleanData);

            if ($updateResult) {
                return redirect()->route('admin.produk.index')
                    ->with('success', 'Produk berhasil diperbarui!');
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal memperbarui produk. Silakan coba lagi.');
            }
        } catch (\Exception $e) {
            Log::error('Update Produk Error:', [
                'id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    }
}
