<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class InitialServisKuV3 extends BaseMigration
{
    public function change(): void
    {
        // 1. WORKSHOPS
        $this->table('workshops', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('address', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('postcode', 'char', ['limit' => 5, 'null' => true, 'default' => null])
            ->addColumn('city', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('state', 'string', ['limit' => 100, 'null' => true, 'default' => null])
            ->addColumn('phone', 'string', ['limit' => 20, 'null' => true, 'default' => null])
            ->addColumn('email', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('is_authorised', 'boolean', ['null' => false, 'default' => false])
            ->addColumn('operating_hours', 'string', ['limit' => 120, 'null' => true, 'default' => null])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->create();

        // 2. USERS
        $this->table('users', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('workshop_id', 'biginteger', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('email', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('phone', 'string', ['limit' => 20, 'null' => true, 'default' => null])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('role', 'enum', ['values' => ['owner', 'workshop', 'admin'], 'null' => false, 'default' => 'owner'])
            ->addColumn('remember_token', 'string', ['limit' => 100, 'null' => true, 'default' => null])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->addIndex(['email'], ['unique' => true, 'name' => 'uk_users_email'])
            ->addForeignKey('workshop_id', 'workshops', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->create();

        // 3. VEHICLE_MODELS (No timestamps, matching v3 ERD)
        $this->table('vehicle_models', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('make', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('model', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('variant', 'string', ['limit' => 100, 'null' => true, 'default' => null])
            ->addColumn('vehicle_type', 'enum', ['values' => ['car', 'motorcycle'], 'null' => false, 'default' => 'car'])
            ->addColumn('engine_cc', 'smallinteger', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('fuel_type', 'enum', ['values' => ['petrol', 'hybrid', 'ev'], 'null' => false, 'default' => 'petrol'])
            ->addColumn('transmission', 'enum', ['values' => ['manual', 'auto', 'cvt'], 'null' => false, 'default' => 'cvt'])
            ->create();

        // 4. VEHICLES
        $this->table('vehicles', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('user_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('vehicle_model_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('plate', 'string', ['limit' => 15, 'null' => false])
            ->addColumn('chassis_no', 'string', ['limit' => 17, 'null' => true, 'default' => null])
            ->addColumn('year', 'smallinteger', ['signed' => false, 'null' => false])
            ->addColumn('colour', 'string', ['limit' => 60, 'null' => true, 'default' => null])
            ->addColumn('current_mileage', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('road_tax_expiry', 'date', ['null' => true, 'default' => null])
            ->addColumn('insurance_expiry', 'date', ['null' => true, 'default' => null])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->addIndex(['plate'], ['unique' => true, 'name' => 'uk_vehicles_plate'])
            ->addIndex(['chassis_no'], ['unique' => true, 'name' => 'uk_vehicles_chassis_no'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('vehicle_model_id', 'vehicle_models', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->create();

        // 5. SERVICE_TYPES
        $this->table('service_types', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('category', 'enum', ['values' => ['periodic', 'repair', 'tyre', 'other'], 'null' => false, 'default' => 'periodic'])
            ->addColumn('interval_km', 'integer', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('interval_months', 'smallinteger', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('description', 'text', ['null' => true, 'default' => null])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->addIndex(['name'], ['unique' => true, 'name' => 'uk_service_types_name'])
            ->create();

        // 6. PARTS
        $this->table('parts', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('part_no', 'string', ['limit' => 50, 'null' => false])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('unit_price', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => false])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->addIndex(['part_no'], ['unique' => true, 'name' => 'uk_parts_part_no'])
            ->create();

        // 7. SERVICE_RECORDS
        $this->table('service_records', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('vehicle_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('workshop_id', 'biginteger', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('service_type_id', 'biginteger', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('invoice_no', 'string', ['limit' => 50, 'null' => true, 'default' => null])
            ->addColumn('service_date', 'date', ['null' => false])
            ->addColumn('mileage', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('technician_name', 'string', ['limit' => 100, 'null' => true, 'default' => null])
            ->addColumn('labour_cost', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => false, 'default' => '0.00'])
            ->addColumn('total_cost', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => false, 'default' => '0.00'])
            ->addColumn('payment_method', 'enum', ['values' => ['cash', 'card', 'ewallet'], 'null' => true, 'default' => null])
            ->addColumn('under_warranty', 'boolean', ['null' => false, 'default' => false])
            ->addColumn('notes', 'text', ['null' => true, 'default' => null])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->addIndex(['invoice_no'], ['unique' => true, 'name' => 'uk_service_records_invoice_no'])
            ->addForeignKey('vehicle_id', 'vehicles', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('workshop_id', 'workshops', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->addForeignKey('service_type_id', 'service_types', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->create();

        // 8. SERVICE_RECORD_PARTS (M:N Bridge)
        $this->table('service_record_parts', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('service_record_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('part_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('quantity', 'smallinteger', ['signed' => false, 'null' => false, 'default' => 1])
            ->addColumn('unit_price', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => false])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->addForeignKey('service_record_id', 'service_records', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('part_id', 'parts', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->create();

        // 9. REMINDERS
        $this->table('reminders', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'biginteger', ['autoIncrement' => true, 'signed' => false, 'null' => false])
            ->addColumn('vehicle_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('service_record_id', 'biginteger', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('reminder_type', 'enum', ['values' => ['date', 'mileage'], 'null' => false, 'default' => 'mileage'])
            ->addColumn('due_date', 'date', ['null' => true, 'default' => null])
            ->addColumn('due_mileage', 'integer', ['signed' => false, 'null' => true, 'default' => null])
            ->addColumn('status', 'enum', ['values' => ['open', 'done'], 'null' => false, 'default' => 'open'])
            ->addColumn('notified_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('completed_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('created_at', 'timestamp', ['null' => true, 'default' => null])
            ->addColumn('updated_at', 'timestamp', ['null' => true, 'default' => null])
            ->addForeignKey('vehicle_id', 'vehicles', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('service_record_id', 'service_records', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->create();
    }
}
