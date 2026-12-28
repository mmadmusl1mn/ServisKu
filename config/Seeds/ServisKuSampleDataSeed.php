<?php
declare(strict_types=1);

use Migrations\BaseSeed;

class ServisKuSampleDataSeed extends BaseSeed
{
    /**
 * Generate sample service records and related data.
 *
 * @return void
 */
public function run(): void
    {
        $db = \Cake\Datasource\ConnectionManager::get('default');

        $existing = $db->execute(
            "SELECT COUNT(*) AS total FROM users
            WHERE email LIKE 'sample.owner.%@example.test'"
        )->fetch('assoc');

        if ((int)$existing['total'] > 0) {
            throw new RuntimeException(
                'Sample data already exists. Import stopped.'
            );
        }

        $now = date('Y-m-d H:i:s');
        $password = password_hash(
            bin2hex(random_bytes(24)),
            PASSWORD_DEFAULT
        );

        $firstNames = [
            'Ahmad', 'Muhammad', 'Amir', 'Hakim',
            'Farhan', 'Daniel', 'Adam', 'Hafiz',
            'Nur', 'Aisyah', 'Sofia', 'Hana',
            'Sarah', 'Nadia', 'Amira', 'Farah',
        ];

        $lastNames = [
            'Sample A', 'Sample B', 'Sample C',
            'Sample D', 'Sample E',
        ];

        $colours = [
            'White', 'Black', 'Silver',
            'Grey', 'Red', 'Blue',
        ];

        $payments = ['cash', 'card', 'ewallet'];

        $models = $db->execute(
            "SELECT id FROM vehicle_models
            WHERE make = 'Honda'
            AND model IN ('City', 'Civic')
            AND fuel_type = 'petrol'"
        )->fetchAll('assoc');

        $workshops = $db->execute(
            'SELECT id FROM workshops'
        )->fetchAll('assoc');

        $parts = $db->execute(
            'SELECT id, part_no, unit_price FROM parts'
        )->fetchAll('assoc');

        $partMap = [];

        foreach ($parts as $part) {
            $partMap[$part['part_no']] = $part;
        }

        $servicePlans = [
            1 => [
                'EO-0W20-4L' => 1,
                'OF-HND-15400' => 1,
                'DW-14MM-AL' => 1,
            ],
            2 => [
                'EO-0W20-4L' => 1,
                'OF-HND-15400' => 1,
                'DW-14MM-AL' => 1,
                'CF-HND-80292' => 1,
            ],
            3 => [
                'EO-0W20-4L' => 1,
                'OF-HND-15400' => 1,
                'DW-14MM-AL' => 1,
            ],
            4 => [
                'EO-0W20-4L' => 1,
                'OF-HND-15400' => 1,
                'DW-14MM-AL' => 1,
                'CVTF-HCF2-4L' => 1,
                'CF-HND-80292' => 1,
            ],
            5 => [
                'BP-FR-GN2' => 1,
            ],
            6 => [],
            7 => [
                'CF-HND-80292' => 1,
            ],
        ];

        if (!$models || !$workshops) {
            throw new RuntimeException(
                'Required master data is missing.'
            );
        }

        foreach ($servicePlans as $plan) {
            foreach ($plan as $partNo => $quantity) {
                if (!isset($partMap[$partNo])) {
                    throw new RuntimeException(
                        'Missing part: ' . $partNo
                    );
                }
            }
        }

        $insert = function (
            string $table,
            array $data
        ) use ($db): int {
            $db->insert($table, $data);

            $result = $db->execute(
                'SELECT LAST_INSERT_ID() AS id'
            )->fetch('assoc');

            return (int)$result['id'];
        };

        $db->transactional(function () use (
            $insert,
            $now,
            $password,
            $firstNames,
            $lastNames,
            $colours,
            $payments,
            $models,
            $workshops,
            $partMap,
            $servicePlans
        ): void {
            $owners = [];
            $recordCount = 0;
            $partCount = 0;

            for ($i = 1; $i <= 80; $i++) {
                $name = $firstNames[($i - 1) % 16]
                    . ' '
                    . $lastNames[intdiv($i - 1, 16)];

                $owners[] = $insert('users', [
                    'name' => $name,
                    'email' => sprintf(
                        'sample.owner.%03d@example.test',
                        $i
                    ),
                    'password' => $password,
                    'role' => 'owner',
                    'is_owner' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            echo "Created 80 sample owners.\n";

            for ($i = 1; $i <= 100; $i++) {
                $year = random_int(2020, 2023);
                $baseMileage = random_int(0, 5000);

                $model = $models[
                    ($i - 1) % count($models)
                ];

                $vehicleId = $insert('vehicles', [
                    'user_id' => $owners[($i - 1) % 80],
                    'vehicle_model_id' => $model['id'],
                    'plate' => sprintf('DEMO%04d', $i),
                    'chassis_no' => sprintf(
                        'DEMO%013d',
                        $i
                    ),
                    'year' => $year,
                    'colour' => $colours[
                        ($i - 1) % count($colours)
                    ],
                    'current_mileage' => $baseMileage + 50000,
                    'road_tax_expiry' => date(
                        'Y-m-d',
                        strtotime('+6 months')
                    ),
                    'insurance_expiry' => date(
                        'Y-m-d',
                        strtotime('+6 months')
                    ),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $lastRecordId = null;
                $lastServiceDate = null;

                $finalService = match (true) {
                    $i <= 60 => 5,
                    $i <= 85 => 6,
                    default => 7,
                };

                $serviceTypes = [
                    1, 2, 3, 4, $finalService,
                ];

                for ($j = 0; $j < 5; $j++) {
                    $serviceType = $serviceTypes[$j];
                    $recordCount++;

                    $monthsAgo = 25 - ($j * 5);

                    $serviceDate = date(
                        'Y-m-d',
                        strtotime(
                            '-' . $monthsAgo . ' months'
                        )
                    );

                    $mileage = $baseMileage
                        + (($j + 1) * 10000);

                    $labour = match ($serviceType) {
                        4 => 180,
                        5 => 80,
                        6 => 65,
                        7 => 90,
                        default => 70,
                    };

                    $partsTotal = 0;

                    foreach (
                        $servicePlans[$serviceType]
                        as $partNo => $quantity
                    ) {
                        $partsTotal +=
                            (float)$partMap[$partNo]['unit_price']
                            * $quantity;
                    }

                    $workshop = $workshops[
                        ($i + $j) % count($workshops)
                    ];

                    $recordId = $insert(
                        'service_records',
                        [
                            'vehicle_id' => $vehicleId,
                            'workshop_id' => $workshop['id'],
                            'service_type_id' => $serviceType,
                            'invoice_no' => sprintf(
                                'DEMO-SRV-%06d',
                                $recordCount
                            ),
                            'service_date' => $serviceDate,
                            'mileage' => $mileage,
                            'technician_name' => 'Demo Technician '
                                . (($i % 10) + 1),
                            'labour_cost' => $labour,
                            'total_cost' => round(
                                $labour + $partsTotal,
                                2
                            ),
                            'payment_method' => $payments[
                                ($i + $j) % count($payments)
                            ],
                            'under_warranty' => 0,
                            'notes' => 'Generated sample service record.',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );

                    foreach (
                        $servicePlans[$serviceType]
                        as $partNo => $quantity
                    ) {
                        $part = $partMap[$partNo];

                        $insert('service_record_parts', [
                            'service_record_id' => $recordId,
                            'part_id' => $part['id'],
                            'quantity' => $quantity,
                            'unit_price' => $part['unit_price'],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);

                        $partCount++;
                    }

                    $lastRecordId = $recordId;
                    $lastServiceDate = $serviceDate;
                }

                $insert('reminders', [
                    'vehicle_id' => $vehicleId,
                    'service_record_id' => $lastRecordId,
                    'title' => 'Next scheduled service',
                    'reminder_type' => 'date',
                    'due_date' => date(
                        'Y-m-d',
                        strtotime(
                            $lastServiceDate . ' +6 months'
                        )
                    ),
                    'status' => 'open',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            echo "Created 100 sample vehicles.\n";
            echo "Created {$recordCount} service records.\n";
            echo "Created {$partCount} service record parts.\n";
            echo "Created 100 reminders.\n";
        });

        echo "\nSAMPLE DATA IMPORT SUCCESSFUL\n";
    }
}
