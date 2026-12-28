<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * Service and cost report, on screen and as a PDF.
 */
class ReportsController extends AppController
{
    /**
     * Columns the user may sort by: name in the address => column in the database.
     */
    private const SORT_COLUMNS = [
        'date' => 'ServiceRecords.service_date',
        'invoice' => 'ServiceRecords.invoice_no',
        'vehicle' => 'Vehicles.plate',
        'workshop' => 'Workshops.name',
        'service' => 'ServiceTypes.name',
        'total' => 'ServiceRecords.total_cost',
    ];

    /**
     * Show the service cards that match the filters.
     *
     * @return void
     */
    public function index(): void
    {
        $filters = $this->readFilters();
        $records = $this->findRecords($filters);

        $summary = $this->summarize($records);
        $workshops = $this->workshopNames();

        // Keep the summary and PDF based on the full filtered result.
        $size = $this->listSize() ?: max(1, count($records));
        $pages = max(1, (int)ceil(count($records) / $size));
        $page = min($pages, max(1, (int)$this->queryText('page')));
        $records = array_slice($records, ($page - 1) * $size, $size);
        $this->set(compact('filters', 'records', 'summary', 'workshops', 'page', 'pages', 'size'));
    }

    /**
     * Export the same list as a PDF. It uses the same filters, so it always matches the page.
     *
     * @return \Cake\Http\Response
     */
    public function exportPdf(): Response
    {
        $filters = $this->readFilters();
        $records = $this->findRecords($filters);
        $summary = $this->summarize($records);
        $workshops = $this->workshopNames();

        $this->set(compact('filters', 'records', 'summary', 'workshops'));

        return $this->pdfResponse('/Pdf/service_report', 'service_report.pdf', 'landscape');
    }

    /**
     * Read the filters and the sorting from the address. A wrong date is treated as empty.
     *
     * Without a valid column, the newest service card comes first.
     *
     * @return array<string, string>
     */
    private function readFilters(): array
    {
        $dateFrom = $this->queryText('date_from');
        $dateTo = $this->queryText('date_to');
        $sort = $this->queryText('sort');
        $validSort = isset(self::SORT_COLUMNS[$sort]);

        return [
            'date_from' => strtotime($dateFrom) === false ? '' : $dateFrom,
            'date_to' => strtotime($dateTo) === false ? '' : $dateTo,
            'workshop_id' => $this->queryText('workshop_id'),
            'sort' => $validSort ? $sort : 'date',
            'direction' => $validSort && $this->queryText('direction') === 'asc' ? 'asc' : 'desc',
        ];
    }

    /**
     * Find the service cards that match the filters and that this user may see.
     *
     * @param array<string, string> $filters Filters from readFilters().
     * @return array<\App\Model\Entity\ServiceRecord>
     */
    private function findRecords(array $filters): array
    {
        $user = $this->requireUser();
        $query = $this->fetchTable('ServiceRecords')->find()
            ->contain(['Vehicles', 'Workshops', 'ServiceTypes'])
            ->orderBy([
                self::SORT_COLUMNS[$filters['sort']] => $filters['direction'],
                'ServiceRecords.id' => 'DESC',
            ]);

        // Owners see their own cars. Staff see their own workshop. Admins see everything.
        if ($user->isOwner()) {
            $query->where(['Vehicles.user_id' => $user->id]);
        } elseif ($user->isWorkshop()) {
            $query->where(['ServiceRecords.workshop_id' => $user->workshop_id ?? 0]);
        }

        if ($filters['date_from'] !== '') {
            $query->where(['ServiceRecords.service_date >=' => $filters['date_from']]);
        }
        if ($filters['date_to'] !== '') {
            $query->where(['ServiceRecords.service_date <=' => $filters['date_to']]);
        }
        if ($filters['workshop_id'] !== '') {
            $query->where(['ServiceRecords.workshop_id' => (int)$filters['workshop_id']]);
        }

        return $query->all()->toList();
    }

    /**
     * Count the service cards and add up their cost.
     *
     * @param array<\App\Model\Entity\ServiceRecord> $records Service cards on the report.
     * @return array<string, float|int>
     */
    private function summarize(array $records): array
    {
        $labour = 0.0;
        $total = 0.0;
        foreach ($records as $record) {
            $labour += (float)$record->labour_cost;
            $total += (float)$record->total_cost;
        }

        return [
            'count' => count($records),
            'labour' => $labour,
            // The total is labour plus parts, so the rest is the cost of the parts.
            'parts' => $total - $labour,
            'total' => $total,
        ];
    }

    /**
     * Get the workshop names for the filter, as id => name.
     *
     * @return array<int, string>
     */
    private function workshopNames(): array
    {
        return $this->fetchTable('Workshops')->find('list')->orderBy(['name' => 'ASC'])->toArray();
    }
}
