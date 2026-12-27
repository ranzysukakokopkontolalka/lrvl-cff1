<?php

namespace App\Console\Commands;

use App\Models\Sale;
use Illuminate\Console\Command;

class WeeklyReportCommand extends Command
{
    protected $signature = 'app:weekly-report {--days=7 : Jumlah hari yang dirangkum}';

    protected $description = 'Menampilkan ringkasan penjualan beberapa hari terakhir di terminal.';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $start = now()->subDays($days - 1)->startOfDay();

        $sales = Sale::with('items.product')
            ->where('created_at', '>=', $start)
            ->latest()
            ->get();

        $this->newLine();
        $this->line("<info>Laporan Penjualan {$days} Hari Terakhir</info>");

        $this->table(
            ['No. Transaksi', 'Waktu', 'Kasir', 'Total'],
            $sales->map(fn (Sale $sale) => [
                $sale->number,
                $sale->created_at->format('d/m/Y H:i'),
                $sale->user?->name ?? '-',
                money($sale->total),
            ])->all()
        );

        $this->newLine();
        $this->line('Total transaksi : '.$sales->count());
        $this->line('Total omzet     : '.money($sales->sum('total')));
        $this->line('Total pajak     : '.money($sales->sum('tax')));
        $this->newLine();

        return self::SUCCESS;
    }
}
