<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Admin module: spare parts catalogue.
 *
 * @property \App\Model\Table\PartsTable $Parts
 */
class PartsController extends AppController
{
    /**
     * Only admins may use this module.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event The beforeFilter event.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->requireRole(['admin']);
    }

    /**
     * List parts, with search, filters and page numbers.
     *
     * @return void
     */
    public function index(): void
    {
        $search = $this->queryText('q');
        $minPrice = $this->queryText('min_price');
        $maxPrice = $this->queryText('max_price');
        $query = $this->Parts->find();

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'part_no LIKE' => "%{$search}%",
                    'name LIKE' => "%{$search}%",
                ],
            ]);
        }

        // An empty box means no price limit.
        if (is_numeric($minPrice)) {
            $query->where(['unit_price >=' => $minPrice]);
        }
        if (is_numeric($maxPrice)) {
            $query->where(['unit_price <=' => $maxPrice]);
        }

        // Let the database count these too, so the count columns can be sorted.
        $query->selectAlso([
            'used_count' => $this->fetchTable('ServiceRecordParts')->find()
                ->select(['total' => 'COUNT(*)'])
                ->where(['ServiceRecordParts.part_id = Parts.id']),
        ]);

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $parts = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['Parts.name' => 'ASC'],
            'sortableFields' => [
                'part_no',
                'name',
                'unit_price',
                'used_count',
            ],
        ]);

        $usageCounts = $this->countRowsBy('ServiceRecordParts', 'part_id');

        $this->set(compact('parts', 'usageCounts', 'search', 'minPrice', 'maxPrice'));
    }

    /**
     * Show the empty form (GET) or save a new part (POST).
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $part = $this->Parts->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['part_no'] = strtoupper(trim((string)($data['part_no'] ?? '')));
            $part = $this->Parts->patchEntity($part, $data);

            if ($this->Parts->save($part)) {
                $this->Flash->success('Part added to catalogue.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not save part.');
        }

        $this->set(compact('part'));

        return null;
    }

    /**
     * Show the filled form (GET) or save the changes to a part (POST).
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        $part = $this->Parts->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $data['part_no'] = strtoupper(trim((string)($data['part_no'] ?? '')));
            $part = $this->Parts->patchEntity($part, $data);

            if ($this->Parts->save($part)) {
                $this->Flash->success('Part updated.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not update part.');
        }

        $this->set(compact('part'));

        return null;
    }

    /**
     * Delete a part that no invoice is using.
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $part = $this->Parts->get($id);

        if ($this->fetchTable('ServiceTypeParts')->exists(['part_id' => $id])) {
            $this->Flash->error('Remove this part from its service packages before deleting it.');
        } elseif ($this->Parts->ServiceRecordParts->exists(['part_id' => $id])) {
            $this->Flash->error('Cannot delete this part because it is used in existing service record invoices.');
        } else {
            $this->Parts->deleteOrFail($part);
            $this->Flash->success('Part removed from catalogue.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
