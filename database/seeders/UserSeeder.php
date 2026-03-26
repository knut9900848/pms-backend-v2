<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@pms.com', 'password' => 'password', 'mobile' => null, 'worker_position_id' => null],
            ['name' => 'Jh Kim', 'email' => 'jh.kim@ies.com', 'password' => 'password', 'mobile' => '010-2558-9835', 'worker_position_id' => 14],
            ['name' => 'YT Kim', 'email' => 'yt.kim@ies.com', 'password' => 'password', 'mobile' => '010-2222-3333', 'worker_position_id' => 14],
            ['name' => 'Sh Kim', 'email' => 'sh@pms.com', 'password' => 'password', 'mobile' => '010-9999-4444', 'worker_position_id' => 14],
            ['name' => 'Ks Yoo', 'email' => 'ks.yoo@pms.com', 'password' => 'password', 'mobile' => '010-3333-3333', 'worker_position_id' => 14],
            ['name' => 'Ji Moon', 'email' => 'ji.moon@ies.com', 'password' => 'password', 'mobile' => '010-5555-4444', 'worker_position_id' => 14],
            ['name' => 'Cj Park', 'email' => 'cj.park@ies.com', 'password' => 'password', 'mobile' => '010-9999-4444', 'worker_position_id' => 14],
            ['name' => 'Mw Rho', 'email' => 'mw.rho@ies.com', 'password' => 'password', 'mobile' => '010-5555-4444', 'worker_position_id' => 14],
            ['name' => 'Jw Lee', 'email' => 'jw.lee@pms.com', 'password' => 'password', 'mobile' => '010-3333-2222', 'worker_position_id' => 14],
            ['name' => 'David Lee', 'email' => 'DL@ies.com', 'password' => 'password', 'mobile' => '010-4435-3334', 'worker_position_id' => 14],
            ['name' => 'Michael Jordan', 'email' => 'mj@pms.com', 'password' => 'password', 'mobile' => '010-3345-3333', 'worker_position_id' => 14],
            ['name' => 'Michelle Jang', 'email' => 'michelle@pms.com', 'password' => 'password', 'mobile' => '010-5045-4444', 'worker_position_id' => 14],
            ['name' => 'Soma Choi', 'email' => 'soma@ies.com', 'password' => 'password', 'mobile' => '010-4456-4424', 'worker_position_id' => 14],
        ];

        foreach ($users as $item) {
            User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => bcrypt($item['password']),
                    'mobile' => $item['mobile'],
                    'worker_position_id' => $item['worker_position_id'],
                    'is_active' => true,
                ],
            );
        }
    }
}
