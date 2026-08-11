<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AvailableDomains;
use Illuminate\Support\Facades\DB;
use Throwable;

class CopyAvailableDomains extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'copy:available_domains {--limit=1000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Копирует записи из удаленной available_domains в локальную без дублей';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit = (int) $this->option('limit');

        $remoteTable = DB::connection('remote_mysql')->table('available_domains');
        $localTable = DB::connection()->table('available_domains');

        try {
            $rows = $remoteTable
                ->whereNotNull('rate')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();

            if ($rows->isEmpty()) {
                $this->info('В удаленной таблице нет записей для копирования.');

                return Command::SUCCESS;
            }

            /**
             * Берём domain из удалённых записей,
             * чтобы проверить, какие из них уже есть в локальной БД.
             */
            $domains = $rows
                ->pluck('domain')
                ->filter()
                ->unique()
                ->values();

            $existingDomains = $localTable
                ->whereIn('domain', $domains)
                ->pluck('domain')
                ->toArray();

            $existingDomains = array_flip($existingDomains);

            /**
             * Оставляем только те записи, которых ещё нет в локальной БД.
             */
            $recordsToInsert = $rows
                ->filter(function ($row) use ($existingDomains) {
                    return !isset($existingDomains[$row->domain]);
                })
                ->map(function ($row) {
                    return (array) $row;
                })
                ->values()
                ->toArray();

            if (empty($recordsToInsert)) {
                $this->info('Все выбранные записи уже существуют в локальной таблице.');

                return Command::SUCCESS;
            }

            /**
             * Вставляем пачками, чтобы не упереться в лимиты MySQL.
             */
            DB::connection()->transaction(function () use ($recordsToInsert) {
                foreach (array_chunk($recordsToInsert, 500) as $chunk) {
                    DB::connection()
                        ->table('available_domains')
                        ->insert($chunk);
                }
            });

            $this->info('Скопировано записей: ' . count($recordsToInsert));
            $this->info('Пропущено дублей: ' . ($rows->count() - count($recordsToInsert)));

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Ошибка при копировании: ' . $e->getMessage());

            return Command::FAILURE;
        }

    }
}
