<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\SlfDocument;
use Illuminate\Console\Command;

class CheckSlfExpiryCommand extends Command
{
    protected $signature = 'slf:check-expiry';

    protected $description = 'Periksa masa berlaku SLF & dokumen legal PP 16/2021 untuk peringatan H-90 dan H-60';

    public function handle(): int
    {
        $documents = SlfDocument::query()
            ->whereNotNull('expiry_date')
            ->with('building')
            ->get();

        $counts = ['expired' => 0, 'h60_warning' => 0, 'h90_warning' => 0, 'ok' => 0];

        foreach ($documents as $doc) {
            $daysLeft = (int) now()->startOfDay()->diffInDays($doc->expiry_date->startOfDay(), false);

            $status = match (true) {
                $daysLeft < 0 => 'expired',
                $daysLeft <= 60 => 'h60_warning',
                $daysLeft <= 90 => 'h90_warning',
                default => 'ok',
            };

            if ($doc->reminder_status !== $status) {
                $doc->update(['reminder_status' => $status]);
            }

            $counts[$status]++;

            if ($status !== 'ok') {
                $this->warn(sprintf(
                    '[%s] %s (%s) — Sisa %d hari (berakhir %s)',
                    strtoupper($status),
                    $doc->building?->name ?? '-',
                    $doc->doc_number,
                    $daysLeft,
                    $doc->expiry_date->format('Y-m-d')
                ));
            }
        }

        $this->info("Pemeriksaan selesai: OK={$counts['ok']}, H-90={$counts['h90_warning']}, H-60={$counts['h60_warning']}, Expired={$counts['expired']}");

        return self::SUCCESS;
    }
}
