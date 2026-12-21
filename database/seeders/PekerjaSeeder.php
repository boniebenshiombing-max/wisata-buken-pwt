<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PekerjaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@buken.test'],
            [
                'name' => 'Admin Buken',
                'password' => 'password',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $workers = collect([
            ['name' => 'Sari Wulandari', 'email' => 'sari@buken.test', 'phone' => '081200000002'],
            ['name' => 'Budi Santoso', 'email' => 'budi@buken.test', 'phone' => '081200000003'],
        ])->map(fn (array $data) => User::updateOrCreate(
            ['email' => $data['email']],
            $data + [
                'password' => 'password',
                'role' => 'pekerja',
                'is_active' => true,
            ]
        ));

        foreach ($workers as $worker) {
            foreach (range(0, 6) as $offset) {
                $date = Carbon::today()->addDays($offset)->toDateString();
                $shift = $offset % 2 === 0 ? 'pagi' : 'siang';
                $times = $shift === 'pagi' ? ['08:00', '16:00'] : ['14:00', '22:00'];

                WorkSchedule::updateOrCreate(
                    ['user_id' => $worker->id, 'date' => $date, 'shift' => $shift],
                    [
                        'start_time' => $times[0],
                        'end_time' => $times[1],
                        'area' => $offset % 2 === 0 ? 'Resepsionis & Tiket' : 'Area Kolam',
                        'created_by' => $admin->id,
                    ]
                );
            }
        }
    }
}