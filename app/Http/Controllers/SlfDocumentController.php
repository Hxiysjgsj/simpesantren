<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SlfDocType;
use App\Models\Building;
use App\Models\SlfDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SlfDocumentController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', SlfDocument::class);

        $documents = SlfDocument::query()
            ->with(['building', 'verifier'])
            ->orderBy('expiry_date')
            ->paginate(15);

        $buildings = Building::query()->where('is_active', true)->orderBy('code')->get();

        return view('slf.index', compact('documents', 'buildings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', SlfDocument::class);

        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'doc_type' => ['required', Rule::enum(SlfDocType::class)],
            'doc_number' => ['required', 'string', 'max:100'],
            'issued_date' => ['required', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issued_date'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $filePath = null;
        if ($request->hasFile('document_file')) {
            $filePath = Storage::disk('private')->putFile(
                'slf-documents',
                $request->file('document_file')
            );
        }

        $reminderStatus = 'ok';
        if (! empty($data['expiry_date'])) {
            $daysLeft = (int) now()->startOfDay()->diffInDays(Carbon::parse($data['expiry_date'])->startOfDay(), false);
            $reminderStatus = match (true) {
                $daysLeft < 0 => 'expired',
                $daysLeft <= 60 => 'h60_warning',
                $daysLeft <= 90 => 'h90_warning',
                default => 'ok',
            };
        }

        SlfDocument::query()->create([
            'building_id' => $data['building_id'],
            'doc_type' => $data['doc_type'],
            'doc_number' => $data['doc_number'],
            'issued_date' => $data['issued_date'],
            'expiry_date' => $data['expiry_date'] ?? null,
            'reminder_status' => $reminderStatus,
            'verified_by' => $request->user()->id,
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Dokumen legal / SLF berhasil diarsipkan di penyimpanan privat.');
    }

    public function download(SlfDocument $slfDocument): StreamedResponse
    {
        $this->authorize('view', $slfDocument);

        abort_if(empty($slfDocument->file_path) || ! Storage::disk('private')->exists($slfDocument->file_path), 404, 'Berkas dokumen tidak ditemukan.');

        return Storage::disk('private')->download($slfDocument->file_path, basename($slfDocument->file_path));
    }

    public function checkExpiry(): RedirectResponse
    {
        $this->authorize('viewAny', SlfDocument::class);
        Artisan::call('slf:check-expiry');

        return back()->with('success', 'Pemindaian masa berlaku SLF (H-90 & H-60) selesai dijalankan.');
    }

    public function destroy(SlfDocument $slfDocument): RedirectResponse
    {
        $this->authorize('delete', $slfDocument);

        if ($slfDocument->file_path && Storage::disk('private')->exists($slfDocument->file_path)) {
            Storage::disk('private')->delete($slfDocument->file_path);
        }

        $slfDocument->delete();

        return back()->with('success', 'Arsip dokumen dihapus.');
    }
}
