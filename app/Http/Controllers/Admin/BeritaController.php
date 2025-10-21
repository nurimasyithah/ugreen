<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBeritaRequest;
use App\Http\Requests\StoreProdukRequest;
use App\Services\BeritaService;
use App\Http\Resources\BeritaResource;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BeritaController extends Controller
{
    protected $BeritaService;

    public function __construct(BeritaService $BeritaService)
    {
        $this->BeritaService = $BeritaService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search', '');
    $beritaCollection = $this->BeritaService->getAllBerita();

    // Filter berdasarkan search jika ada
    if (!empty($search)) {
        $beritaCollection = $beritaCollection->filter(function ($berita) use ($search) {
            $searchTerm = strtolower($search);

            // Search di judul berita (Indonesia)
            $judulId = strtolower($berita->translations->where('bahasa', 'id')->first()->judul ?? '');

            // Search di deskripsi berita (Indonesia)
            $deskripsiId = strtolower($berita->translations->where('bahasa', 'id')->first()->deskripsi ?? '');

            // Search di nama author
            $authorName = strtolower($berita->author->nama ?? '');

            // Search di tanggal (format readable)
            $tanggal = strtolower($berita->created_at->format('d M Y'));

            return str_contains($judulId, $searchTerm) ||
                   str_contains($deskripsiId, $searchTerm) ||
                   str_contains($authorName, $searchTerm) ||
                   str_contains($tanggal, $searchTerm);
        })->values();
    }

    // Jika request AJAX, return JSON
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'data' => $beritaCollection,
            'count' => count($beritaCollection),
            'search' => $search
        ]);
    }

    return view('admin.berita.index', [
        'berita' => $beritaCollection,
        'title' => 'Daftar Berita',
        'lang' => 'id'
    ]);
    }

    public function show($id, Request $request)
    {
        $data = $this->BeritaService->getBeritaByAdmin($id);
        return
            view('admin.berita.detail', [
                'berita' => $data,
                'title' => 'Detail Berita',
            ]);
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(StoreBeritaRequest $request)
    {
        try {

            // ✅ Get validated data dari StoreBeritaRequest
            $validatedData = $request->validated();
            // ✅ Additional data integrity checks
            $errors = [];

            // Check if translations structure is complete
            if (!$this->isTranslationsComplete($validatedData)) {
                $errors[] = 'Data translasi tidak lengkap';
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
            $serviceResponse = $this->BeritaService->createBeritaWithTranslations($cleanData);

            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita berhasil ditambahkan!');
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

    private function isTranslationsComplete($data): bool
    {
        if (!isset($data['translations']) || !is_array($data['translations'])) {
            return false;
        }

        $requiredLangs = ['id', 'en'];
        $requiredFields = ['judul', 'deskripsi'];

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

    private function prepareCleanData($data): array
    {
        return [
            'author_id' => 1,
            'image' => $data['image'] ?? null, // Add image file,
            'translations' => [
                'id' => [
                    'judul' => trim($data['translations']['id']['judul']),
                    'deskripsi' => trim($data['translations']['id']['deskripsi']),
                    'bahasa' => 'id'
                ],
                'en' => [
                    'judul' => trim($data['translations']['en']['judul']),
                    'deskripsi' => trim($data['translations']['en']['deskripsi']),
                    'bahasa' => 'en'
                ]
            ],
        ];
    }

    public function edit($id)
    {
        $data = $this->BeritaService->getBeritaByAdmin($id);
        return view('admin.berita.edit', [
            'berita' => $data,
            'title' => 'Edit Berita',
        ]);
    }


    public function update(StoreBeritaRequest $request)
    {
        try {


            $id = $request->route('id');
            $existingBerita = $this->BeritaService->getBeritaById($id);

            if (!$existingBerita) {
                return redirect()->route('admin.berita.index')
                    ->with('error', 'Berita tidak ditemukan!');
            }

            // ✅ Get validated data dari StoreBeritaRequest
            $validatedData = $request->validated();
            // ✅ Additional data integrity checks
            $errors = [];

            // Check if translations structure is complete
            if (!$this->isTranslationsComplete($validatedData)) {
                $errors[] = 'Data translasi tidak lengkap';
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
            // dd($cleanData);

            // ✅ Only send to service if all checks pass
            // dd($cleanData);
            $serviceResponse = $this->BeritaService->updateBeritaWithTranslations($id, $cleanData);

            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Store Berita Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    }
    public function destroy($id)
    {
        try {
            $existingBerita = $this->BeritaService->getBeritaById($id);

            if (!$existingBerita) {
                return redirect()->route('admin.berita.index')
                    ->with('error', 'Berita tidak ditemukan!');
            }

            $this->BeritaService->delete($id);

            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Delete Berita Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'berita_id' => $id
            ]);

            return redirect()->route('admin.berita.index')
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    }
}
