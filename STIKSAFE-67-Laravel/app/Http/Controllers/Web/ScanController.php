<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use App\Models\SystemSetting;
use App\Rules\ValidScanFile;
use App\Services\CreateScanService;
use App\Services\ScanEngine\HttpScanEngineClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ScanController extends Controller
{
    private function maxFileSizeMb(): int
    {
        try {
            $value = SystemSetting::query()
                ->where('setting_key', 'scan.max_file_size_mb')
                ->value('setting_value');
            $mb = is_numeric($value) ? (int) $value : 25;

            return max(1, min(100, $mb));
        } catch (\Throwable) {
            return 25;
        }
    }

    public function create(): View
    {
        return view('user.scan.create', [
            'idempotencyKey' => (string) Str::uuid(),
            'maxFileSizeMb' => $this->maxFileSizeMb(),
        ]);
    }

    public function store(Request $request, CreateScanService $createScan): RedirectResponse
    {
        $maxMb = $this->maxFileSizeMb();

        $request->validate([
            'file' => ['bail', 'required', 'file', 'max:' . ($maxMb * 1024), new ValidScanFile()],
        ], [
            'file.required' => 'File wajib diunggah.',
            'file.file' => 'Upload file tidak valid.',
            'file.max' => "Ukuran file maksimum {$maxMb} MB.",
        ]);

        $scan = $createScan->create($request->user()->getKey(), $request->file('file'));

        return redirect()->route('scans.show', $scan)->with('success', 'File diterima dan masuk antrean.');
    }

    public function storeUrl(Request $request, HttpScanEngineClient $client)
    {
        $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ], [
            'url.required' => 'URL wajib diisi.',
            'url.url' => 'Format URL tidak valid (harus dimulai dengan http:// atau https://).',
            'url.max' => 'URL terlalu panjang.',
        ]);

        $url = $request->input('url');
        $requestId = (string) Str::uuid();
        $response = $client->scanUrl($url, $requestId);

        if ($response['http_status'] !== 200) {
            return back()->withErrors(['url' => $response['body']['error']['message'] ?? 'Gagal memeriksa URL pada layanan ML.'])->withInput();
        }

        return view('user.scan.url-result', [
            'url' => $url,
            'result' => $response['body'],
        ]);
    }

    public function show(Request $request, string $id): View
    {
        $scan = Scan::query()
            ->where('user_id', $request->user()->getKey())
            ->whereNull('user_deleted_at')
            ->whereKey($id)
            ->firstOrFail();

        return view('user.scan.show', compact('scan'));
    }

    public function status(Request $request, string $id)
    {
        $scan = Scan::query()
            ->where('user_id', $request->user()->getKey())
            ->whereNull('user_deleted_at')
            ->whereKey($id)
            ->firstOrFail();

        return response()->json([
            'id' => $scan->id,
            'status' => $scan->status?->value,
            'is_terminal' => in_array($scan->status?->value, ['completed', 'failed', 'cancelled', 'rejected'], true),
        ]);
    }

    public function cancel(Request $request, string $id): RedirectResponse
    {
        $scan = Scan::query()
            ->where('user_id', $request->user()->getKey())
            ->whereKey($id)
            ->firstOrFail();

        return redirect()->route('confirm', [
            'action' => 'cancel-scan',
            'target' => $scan->id,
        ]);
    }
}
