<?php

namespace Database\Seeders;

use App\Enums\RequestStatus;
use App\Models\Category;
use App\Models\ProductType;
use App\Models\ServiceRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoRequestSeeder extends Seeder
{
    public function run(): void
    {
        // Idempotente: si ya hay datos demo, no duplica
        if (ServiceRequest::exists()) {
            $this->command?->warn('Ya existen solicitudes: no se agregan datos demo.');
            return;
        }

        $categories = Category::pluck('id')->all();
        $types      = ProductType::pluck('id')->all();
        $users      = User::pluck('id')->all();

        $names = [
            'Carlos Ramírez', 'María Fernanda López', 'Andrés Torres', 'Laura Gómez',
            'Santiago Herrera', 'Valentina Rojas', 'Julián Castro', 'Camila Ortiz',
            'Daniel Vargas', 'Natalia Mejía', 'Felipe Salazar', 'Paula Moreno',
        ];

        $devices = [
            'Lenovo IdeaPad 3', 'HP Pavilion 15', 'Dell Inspiron 14', 'Samsung Galaxy S23',
            'iPhone 13', 'Xiaomi Redmi Note 12', 'Epson EcoTank L3250', 'HP LaserJet M111',
            'Canon Pixma G3110', 'LG UltraGear 27"', 'Samsung Galaxy Tab S8', 'ASUS VivoBook 15',
        ];

        $problems = [
            'El equipo no enciende desde hace varios días, probé con otro cargador sin éxito.',
            'La pantalla presenta líneas verticales y parpadeos constantes al usarlo.',
            'La batería se descarga muy rápido y el equipo se apaga de forma repentina.',
            'La impresora no reconoce los cartuchos y muestra un error en el panel.',
            'Recibí el producto con la caja golpeada y falta el cable de alimentación.',
            'Necesito la factura electrónica corregida, tiene un dato erróneo en el NIT.',
            'Quiero hacer el cambio del equipo porque presenta fallas desde la primera semana.',
            'El teléfono se reinicia solo y se calienta bastante mientras carga.',
        ];

        $flows = [
            [],                                                       // queda Recibida
            [RequestStatus::InProgress],                              // En proceso
            [RequestStatus::InProgress, RequestStatus::Resolved],     // Resuelta
            [RequestStatus::Rejected],                                // Rechazada
        ];

        $notes = [
            RequestStatus::InProgress->value => 'Equipo en revisión técnica.',
            RequestStatus::Resolved->value   => 'Caso solucionado y confirmado con el cliente.',
            RequestStatus::Rejected->value   => 'No aplica garantía: daño por mal uso según informe técnico.',
        ];

        DB::transaction(function () use ($categories, $types, $users, $names, $devices, $problems, $flows, $notes) {
            for ($i = 0; $i < 40; $i++) {
                // Repartidas en los últimos 6 meses (para el gráfico mensual)
                $createdAt = Carbon::now()->subDays(random_int(0, 170))->setTime(random_int(8, 18), random_int(0, 59));

                $name = $names[array_rand($names)];
                $flow = $flows[array_rand($flows)];

                $request = new ServiceRequest([
                    'requester_name'      => $name,
                    'requester_email'     => 'cliente' . ($i + 1) . '@example.com',
                    'requester_phone'     => '300' . random_int(1000000, 9999999),
                    'identification'      => 'CC' . random_int(10000000, 1999999999),
                    'category_id'         => $categories[array_rand($categories)],
                    'product_type_id'     => $types[array_rand($types)],
                    'product_brand_model' => $devices[array_rand($devices)],
                    'serial_number'       => 'SN-' . strtoupper(substr(md5((string) $i), 0, 8)),
                    'invoice_number'      => 'FAC-' . str_pad((string) (1000 + $i), 5, '0', STR_PAD_LEFT),
                    'purchase_date'       => $createdAt->copy()->subDays(random_int(10, 300))->toDateString(),
                    'description'         => $problems[array_rand($problems)],
                ]);

                $request->tracking_code = 'POS-' . $createdAt->year . '-' . $this->randomSuffix();
                $request->status        = RequestStatus::Received;
                $request->created_at    = $createdAt;
                $request->updated_at    = $createdAt;
                $request->save();

                $request->histories()->create([
                    'from_status' => null,
                    'to_status'   => RequestStatus::Received,
                    'user_id'     => null,
                    'note'        => 'Solicitud registrada por el cliente.',
                    'created_at'  => $createdAt,
                ]);

                // Cambios de estado posteriores, con fechas coherentes
                $from = RequestStatus::Received;
                $when = $createdAt->copy();

                foreach ($flow as $to) {
                    $when = $when->copy()->addDays(random_int(1, 5));
                    if ($when->isFuture()) {
                        $when = Carbon::now()->subMinutes(random_int(5, 600));
                    }

                    $request->histories()->create([
                        'from_status' => $from,
                        'to_status'   => $to,
                        'user_id'     => $users ? $users[array_rand($users)] : null,
                        'note'        => $notes[$to->value] ?? null,
                        'created_at'  => $when,
                    ]);

                    $from = $to;
                    $request->status     = $to;
                    $request->updated_at = $when;
                    $request->save();
                }
            }
        });
    }

    private function randomSuffix(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $suffix = '';
            for ($i = 0; $i < 8; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (ServiceRequest::where('tracking_code', 'like', '%-' . $suffix)->exists());

        return $suffix;
    }
}