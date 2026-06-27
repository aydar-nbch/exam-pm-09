<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. ПОЛЬЗОВАТЕЛИ
        $adminId = DB::table('users')->insertGetId([
            'login' => 'admin',
            'email' => 'admin@admin.ru',
            'password' => Hash::make('adm123'),
            'fio' => 'Иванов Иван Иванович',
            'role' => 'admin',
            'phone' => '79170000000',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $user1Id = DB::table('users')->insertGetId([
            'login' => 'user1',
            'email' => 'user1@user.ru',
            'password' => Hash::make('user1234'),
            'fio' => 'Петров Петр Петрович',
            'role' => 'user',
            'phone' => '79170000001',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $user2Id = DB::table('users')->insertGetId([
            'login' => 'user2',
            'email' => 'user2@user.ru',
            'password' => Hash::make('user1234'),
            'fio' => 'Лавров Лавр Лаврович',
            'role' => 'user',
            'phone' => '79170000002',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);




        // 2. КАТЕГОРИИ
        $categories = [
            [
                'name' => 'Ямы на дорогах',
                'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Неисправное освещение',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Мусор и свалки',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Повреждение тротуара',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Сломанная детская площадка',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Незаконная парковка',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Повреждение дорожных знаков',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Открытые люки и опасные участки',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ];

        $categoryId = [];
        foreach ($categories as $category) {
            $categoryId[] = DB::table('categories')->insertGetId($category);
        }


    }
}

