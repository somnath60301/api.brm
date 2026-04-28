<?php
namespace App\Services;

use Illuminate\Support\Str;

class ReportStorageService
{
    private string $dir;

    public function __construct()
    {
        $this->dir = storage_path('app/reports');
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0755, true);
        }
    }

    /** Save a new report, returns the report array with id */
    public function save(array $data): array
    {
        $data['id']         = (string) Str::uuid();
        $data['created_at'] = now()->toISOString();
        $data['updated_at'] = now()->toISOString();

        file_put_contents(
            $this->dir . '/' . $data['id'] . '.json',
            json_encode($data, JSON_PRETTY_PRINT)
        );

        return $data;
    }

    /** Get all reports sorted by newest first */
    public function all(): array
    {
        $files   = glob($this->dir . '/*.json') ?: [];
        $reports = array_map(fn($f) => json_decode(file_get_contents($f), true), $files);

        usort($reports, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));

        return $reports;
    }

    /** Find one report by id */
    public function find(string $id): ?array
    {
        $path = $this->dir . '/' . $id . '.json';
        return file_exists($path)
            ? json_decode(file_get_contents($path), true)
            : null;
    }

    /** Delete a report */
    public function delete(string $id): void
    {
        $path = $this->dir . '/' . $id . '.json';
        if (file_exists($path)) unlink($path);
    }

    /** Paginate reports manually */
    public function paginate(int $page = 1, int $perPage = 10): array
    {
        $all   = $this->all();
        $total = count($all);
        $items = array_slice($all, ($page - 1) * $perPage, $perPage);

        return [
            'data'         => $items,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => max(1, (int) ceil($total / $perPage)),
        ];
    }
}
