<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PracticeSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name'=>'Алексей Орлов','email'=>'client1@example.test'],
            ['name'=>'Марина Волкова','email'=>'client2@example.test'],
            ['name'=>'Илья Соколов','email'=>'client3@example.test'],
            ['name'=>'Анна Романова','email'=>'client4@example.test'],
        ];
        foreach($clients as $i => $client) {
            DB::table('customers')->updateOrInsert(['id' => $i+1], $client);
        }
        foreach ([['name'=>'Lada Vesta','price'=>1800000],['name'=>'Kia K5','price'=>2600000],['name'=>'Toyota Camry','price'=>3600000],['name'=>'Haval Jolion','price'=>2500000]] as $i=>$model) {
            DB::table('cars')->updateOrInsert(['id' => $i+1], $model);
        }
        foreach ([[1,1],[1,3],[2,2],[3,4]] as $i=>[$clientId,$carId]) {
            $total = DB::table('cars')->where('id', $carId)->value('price');
            DB::table('orders')->updateOrInsert(['id' => $i+1], ['customer_id'=>$clientId,'total_amount'=>$total]);
            DB::table('order_cars')->updateOrInsert(['order_id'=>$i+1,'car_id'=>$carId], ['quantity'=>1]);
        }
    }
}
