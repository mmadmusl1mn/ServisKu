<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\ServiceRecord;
use App\Model\Entity\User;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;

/**
 * Service cards: the paper car service card / invoice turned into an online form.
 *
 * Who may do what:
 * - Owners view the cards of their own vehicles.
 * - Workshop staff create cards, and edit or delete the cards of their own workshop.
 * - Admins manage every card.
 *
 * @property \App\Model\Table\ServiceRecordsTable $ServiceRecords
 */
class ServiceRecordsController extends AppController
{
    /**
     * Shows all service cards with search and filters.
     *
     * @return void
     */
    public function index(): void
    {
        $user = $this->requireUser();
        $search = $this->queryText('q');
        $workshopId = $this->queryText('workshop_id');
        $serviceTypeId = $this->queryText('service_type_id');
        $paymentMethod = $this->queryText('payment_method');
        $warranty = $this->queryText('under_warranty');

        $query = $this->ServiceRecords->find()
            ->contain(['Vehicles.VehicleModels', 'Vehicles.Owners', 'Workshops', 'ServiceTypes']);

        // Each role only lists the cards that concern it.
        if ($user->isOwner()) {
            $query->where(['Vehicles.user_id' => $user->id]);
        } elseif ($user->isWorkshop()) {
            $query->where(['ServiceRecords.workshop_id' => $user->workshop_id ?? 0]);
        }

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'ServiceRecords.invoice_no LIKE' => "%{$search}%",
                    'ServiceRecords.technician_name LIKE' => "%{$search}%",
                    'ServiceRecords.notes LIKE' => "%{$search}%",
                    'Vehicles.plate LIKE' => "%{$search}%",
                    'Owners.name LIKE' => "%{$search}%",
                ],
            ]);
        }
        if ($workshopId !== '') {
            $query->where(['ServiceRecords.workshop_id' => (int)$workshopId]);
        }
        if ($serviceTypeId !== '') {
            $query->where(['ServiceRecords.service_type_id' => (int)$serviceTypeId]);
        }
        if (in_array($paymentMethod, ['cash', 'card', 'ewallet'], true)) {
            $query->where(['ServiceRecords.payment_method' => $paymentMethod]);
        }
        if ($warranty === '1' || $warranty === '0') {
            $query->where(['ServiceRecords.under_warranty' => $warranty === '1']);
        }

        // Let the database count these too, so the count columns can be sorted.
        $query->selectAlso([
            'part_count' => $this->fetchTable('ServiceRecordParts')->find()
                ->select(['total' => 'COUNT(*)'])
                ->where(['ServiceRecordParts.service_record_id = ServiceRecords.id']),
        ]);

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $serviceRecords = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['ServiceRecords.service_date' => 'DESC', 'ServiceRecords.id' => 'DESC'],
            'sortableFields' => [
                'invoice_no',
                'service_date',
                'Vehicles.plate',
                'Owners.name',
                'Workshops.name',
                'ServiceTypes.name',
                'total_cost',
                'payment_method',
                'under_warranty',
                'part_count',
            ],
        ]);
        $partCounts = $this->countRowsBy('ServiceRecordParts', 'service_record_id');
        $workshops = $this->ServiceRecords->Workshops->find()->orderBy(['name' => 'ASC'])->all();
        $serviceTypes = $this->ServiceRecords->ServiceTypes->find()->orderBy(['name' => 'ASC'])->all();

        $this->set(compact(
            'serviceRecords',
            'partCounts',
            'workshops',
            'serviceTypes',
            'search',
            'workshopId',
            'serviceTypeId',
            'paymentMethod',
            'warranty',
        ));
    }

    /**
     * Shows one card with its parts, labour and reminders.
     *
     * @param int $id Id from the URL.
     * @return void
     */
    public function view(int $id): void
    {
        $user = $this->requireUser();
        $serviceRecord = $this->findCard($id);
        $this->authorizeView($user, $serviceRecord);

        $canManage = $this->canManage($user, $serviceRecord);
        $this->set(compact('serviceRecord', 'canManage'));
    }

    /**
     * Show the empty form (GET) or save a new service card (POST).
     *
     * Saves a new card, updates mileage and can set the next reminder.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $user = $this->requireRole(['admin', 'workshop']);
        if ($user->isWorkshop() && $user->workshop_id === null) {
            throw new ForbiddenException('Your account has no workshop yet. Please ask an admin to assign one.');
        }

        $serviceRecord = $this->ServiceRecords->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->formData($user);
            $data['invoice_no'] = $data['invoice_no'] ?: $this->nextInvoiceNumber();
            $serviceRecord = $this->ServiceRecords->patchEntity($serviceRecord, $data);

            if ($this->saveCard($serviceRecord, !empty($this->request->getData('auto_reminder')))) {
                $total = number_format((float)$serviceRecord->total_cost, 2);
                $this->Flash->success("Service record {$serviceRecord->invoice_no} saved with total RM {$total}.");

                return $this->redirect(['action' => 'view', $serviceRecord->id]);
            }
            $this->Flash->error('Could not save service record. Please check the form.');
        }

        $this->setFormLists($user);
        $packageParts = [];
        foreach ($this->fetchTable('ServiceTypeParts')->find()->all() as $line) {
            $packageParts[$line->service_type_id][] = [(int)$line->part_id, (int)$line->quantity];
        }
        $this->set('packageParts', $packageParts);
        $selectedVehicleId = $this->request->getQuery('vehicle_id');
        $suggestedInvoiceNo = $this->nextInvoiceNumber();
        $this->set(compact('serviceRecord', 'selectedVehicleId', 'suggestedInvoiceNo'));

        return null;
    }

    /**
     * Loads a card and saves the changes.
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        $user = $this->requireRole(['admin', 'workshop']);
        $serviceRecord = $this->ServiceRecords->get($id, contain: ['ServiceRecordParts']);
        $this->authorizeManage($user, $serviceRecord);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->formData($user);
            $data['invoice_no'] = $data['invoice_no'] ?: $serviceRecord->invoice_no;
            $serviceRecord = $this->ServiceRecords->patchEntity($serviceRecord, $data);

            if ($this->saveCard($serviceRecord, false)) {
                $this->Flash->success("Service record {$serviceRecord->invoice_no} updated successfully.");

                return $this->redirect(['action' => 'view', $serviceRecord->id]);
            }
            $this->Flash->error('Could not update service record. Please check the form.');
        }

        $this->setFormLists($user);
        $this->set(compact('serviceRecord'));

        return null;
    }

    /**
     * Removes a card and its part lines.
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->requireRole(['admin', 'workshop']);
        $serviceRecord = $this->ServiceRecords->get($id);
        $this->authorizeManage($user, $serviceRecord);

        $name = $serviceRecord->invoice_no ?? '#' . $serviceRecord->id;
        $this->ServiceRecords->deleteOrFail($serviceRecord);
        $this->Flash->success("Service record {$name} deleted.");

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Opens one card as a PDF invoice.
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response
     */
    public function exportPdf(int $id): Response
    {
        $serviceRecord = $this->findCard($id);
        $this->authorizeView($this->requireUser(), $serviceRecord);
        $this->set(compact('serviceRecord'));

        // Keep only characters that are safe in a file name.
        $name = $serviceRecord->invoice_no ?: 'REC-' . $serviceRecord->id;
        $filename = 'ServisKu_' . preg_replace('/[^A-Za-z0-9-]+/', '-', $name) . '.pdf';

        return $this->pdfResponse('/Pdf/service_invoice', $filename, 'portrait');
    }

    /**
     * Load one card with everything shown on the detail page and the PDF.
     *
     * @param int $id Id from the URL.
     * @return \App\Model\Entity\ServiceRecord
     */
    private function findCard(int $id): ServiceRecord
    {
        /** @var \App\Model\Entity\ServiceRecord $serviceRecord */
        $serviceRecord = $this->ServiceRecords->get($id, contain: [
            'Vehicles.Owners',
            'Vehicles.VehicleModels',
            'Workshops',
            'ServiceTypes',
            'ServiceRecordParts.Parts',
            'Reminders',
        ]);

        return $serviceRecord;
    }

    /**
     * Reads the form and works out the total on the server.
     *
     * The total is always calculated here on the server:
     * total = labour + (quantity x unit price) of every part.
     *
     * @param \App\Model\Entity\User $user The signed-in user.
     * @return array<string, mixed>
     */
    private function formData(User $user): array
    {
        $data = $this->request->getData();

        // Skip rows where no part was chosen. The unit price is copied onto the card,
        // so changing the catalogue price later does not change old invoices.
        $partLines = [];
        $partsTotal = 0.0;
        foreach ((array)($data['parts'] ?? []) as $row) {
            if (empty($row['part_id'])) {
                continue;
            }
            $quantity = (int)($row['quantity'] ?? 0);
            $unitPrice = round((float)($row['unit_price'] ?? 0), 2);
            $partLines[] = [
                'part_id' => (int)$row['part_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
            ];
            $partsTotal += $quantity * $unitPrice;
        }

        return [
            'vehicle_id' => $data['vehicle_id'] ?? '',
            // Staff always save under their own workshop, whatever the form sends.
            'workshop_id' => $user->isWorkshop() ? $user->workshop_id : ($data['workshop_id'] ?? null),
            'service_type_id' => $data['service_type_id'] ?? null,
            'invoice_no' => strtoupper(trim((string)($data['invoice_no'] ?? ''))),
            'service_date' => $data['service_date'] ?? '',
            'mileage' => $data['mileage'] ?? '',
            'technician_name' => trim((string)($data['technician_name'] ?? '')),
            'labour_cost' => $data['labour_cost'] ?? '',
            'total_cost' => max(0, round((float)($data['labour_cost'] ?? 0) + $partsTotal, 2)),
            'payment_method' => $data['payment_method'] ?? '' ?: null,
            'under_warranty' => !empty($data['under_warranty']),
            'notes' => trim((string)($data['notes'] ?? '')),
            'service_record_parts' => $partLines,
        ];
    }

    /**
     * Save the card, its part lines, the vehicle mileage and the next reminder.
     *
     * Saves everything together; if one part fails, nothing is saved.
     *
     * @param \App\Model\Entity\ServiceRecord $serviceRecord The card to save.
     * @param bool $createReminder Whether to create the next service reminder.
     * @return bool
     */
    private function saveCard(ServiceRecord $serviceRecord, bool $createReminder): bool
    {
        return (bool)$this->ServiceRecords->getConnection()->transactional(
            function () use ($serviceRecord, $createReminder): bool {
                if (!$this->ServiceRecords->save($serviceRecord)) {
                    return false;
                }

                // The odometer only goes up, so an older card never lowers it.
                $vehicle = $this->ServiceRecords->Vehicles->get($serviceRecord->vehicle_id);
                if ((int)$serviceRecord->mileage > (int)$vehicle->current_mileage) {
                    $vehicle->current_mileage = (int)$serviceRecord->mileage;
                    $this->ServiceRecords->Vehicles->saveOrFail($vehicle);
                }

                if ($createReminder) {
                    $this->createNextReminder($serviceRecord);
                }

                return true;
            },
        );
    }

    /**
     * Create the next reminder from the service type's interval, for example +10,000 km or +6 months.
     *
     * @param \App\Model\Entity\ServiceRecord $serviceRecord The card just saved.
     * @return void
     */
    private function createNextReminder(ServiceRecord $serviceRecord): void
    {
        if (!$serviceRecord->service_type_id) {
            return;
        }

        $type = $this->ServiceRecords->ServiceTypes->get($serviceRecord->service_type_id);
        if (!$type->interval_km && !$type->interval_months) {
            return;
        }

        $reminders = $this->ServiceRecords->Reminders;
        $reminders->saveOrFail($reminders->newEntity([
            'vehicle_id' => $serviceRecord->vehicle_id,
            'service_record_id' => $serviceRecord->id,
            'title' => 'Next ' . $type->name,
            'reminder_type' => $type->interval_km ? 'mileage' : 'date',
            'due_date' => $type->interval_months
                ? $serviceRecord->service_date->addMonths((int)$type->interval_months)->format('Y-m-d')
                : null,
            'due_mileage' => $type->interval_km
                ? (int)$serviceRecord->mileage + (int)$type->interval_km
                : null,
            'status' => 'open',
        ]));
    }

    /**
     * Send the dropdown lists to the add and edit forms.
     *
     * @param \App\Model\Entity\User $user The signed-in user.
     * @return void
     */
    private function setFormLists(User $user): void
    {
        $vehicles = $this->ServiceRecords->Vehicles->find()
            ->contain(['Owners', 'VehicleModels'])
            ->orderBy(['Vehicles.plate' => 'ASC'])
            ->all();
        $serviceTypes = $this->ServiceRecords->ServiceTypes->find()->orderBy(['name' => 'ASC'])->all();
        $parts = $this->fetchTable('Parts')->find()->orderBy(['name' => 'ASC'])->all()->toList();

        // Staff can only pick their own workshop.
        $workshops = $this->ServiceRecords->Workshops->find()->orderBy(['name' => 'ASC']);
        if ($user->isWorkshop()) {
            $workshops->where(['id' => $user->workshop_id]);
        }
        $defaultWorkshopId = $user->workshop_id;

        $this->set(compact('vehicles', 'serviceTypes', 'parts', 'workshops', 'defaultWorkshopId'));
    }

    /**
     * Suggest the next free invoice number of this month, for example INV-2026-12-0007.
     *
     * @return string
     */
    private function nextInvoiceNumber(): string
    {
        $prefix = 'INV-' . date('Y-m') . '-';
        $latest = $this->ServiceRecords->find()
            ->select(['invoice_no'])
            ->where(['invoice_no LIKE' => $prefix . '%'])
            ->orderBy(['invoice_no' => 'DESC'])
            ->first();

        $number = $latest ? (int)substr($latest->invoice_no, strlen($prefix)) : 0;
        do {
            $number++;
            $invoiceNo = $prefix . str_pad((string)$number, 4, '0', STR_PAD_LEFT);
        } while ($this->ServiceRecords->exists(['invoice_no' => $invoiceNo]));

        return $invoiceNo;
    }

    /**
     * Stop an owner from opening the card of someone else's vehicle.
     *
     * Staff may view every card, because they need the full history of a vehicle.
     *
     * @param \App\Model\Entity\User $user The signed-in user.
     * @param \App\Model\Entity\ServiceRecord $serviceRecord The card, loaded with its vehicle.
     * @return void
     */
    private function authorizeView(User $user, ServiceRecord $serviceRecord): void
    {
        if ($user->isOwner() && (int)$serviceRecord->vehicle->user_id !== (int)$user->id) {
            throw new ForbiddenException('You can only view service records of your own vehicles.');
        }
    }

    /**
     * May this user edit or delete the card?
     *
     * @param \App\Model\Entity\User $user The signed-in user.
     * @param \App\Model\Entity\ServiceRecord $serviceRecord The card.
     * @return bool
     */
    private function canManage(User $user, ServiceRecord $serviceRecord): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isWorkshop()
            && $user->workshop_id !== null
            && (int)$serviceRecord->workshop_id === (int)$user->workshop_id;
    }

    /**
     * Stop staff from changing the card of another workshop.
     *
     * @param \App\Model\Entity\User $user The signed-in user.
     * @param \App\Model\Entity\ServiceRecord $serviceRecord The card.
     * @return void
     */
    private function authorizeManage(User $user, ServiceRecord $serviceRecord): void
    {
        if (!$this->canManage($user, $serviceRecord)) {
            throw new ForbiddenException('You can only change service records of your own workshop.');
        }
    }
}
