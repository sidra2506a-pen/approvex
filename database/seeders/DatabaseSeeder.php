<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\TestingType;
use App\Models\TestRecord;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name'=>'Admin User','email'=>'admin@approvex.com','password'=>Hash::make('password'),'role'=>'admin','status'=>'active']);
        $eng1 = User::create(['name'=>'Ali Hassan','email'=>'ali@approvex.io','password'=>Hash::make('password'),'role'=>'engineer','status'=>'active']);
        $eng2 = User::create(['name'=>'Omar Farooq','email'=>'omar@approvex.io','password'=>Hash::make('password'),'role'=>'engineer','status'=>'inactive']);
        $eng3 = User::create(['name'=>'Hina Qureshi','email'=>'hina@approvex.io','password'=>Hash::make('password'),'role'=>'engineer','status'=>'idle']);
        User::create(['name'=>'Sara Malik','email'=>'sara@approvex.io','password'=>Hash::make('password'),'role'=>'manager','status'=>'active']);

        $products = [
            Product::create(['name'=>'Ceiling Fan 56"','category'=>'Fans','model_number'=>'CF-56-2024']),
            Product::create(['name'=>'Geyser 25L Electric','category'=>'Geysers','model_number'=>'GE-25L-V2']),
            Product::create(['name'=>'Air Cooler AC-300','category'=>'Coolers','model_number'=>'AC-300-X']),
            Product::create(['name'=>'Water Pump 0.5HP','category'=>'Pumps','model_number'=>'WP-05-PRO']),
        ];

        $types = [
            TestingType::create(['name'=>'Electrical Safety','description'=>'High voltage insulation test','cpri_required'=>true]),
            TestingType::create(['name'=>'Performance Test','description'=>'Load and efficiency measurement','cpri_required'=>true]),
            TestingType::create(['name'=>'Thermal Test','description'=>'Overheating check','cpri_required'=>false]),
            TestingType::create(['name'=>'EMI/EMC Test','description'=>'Electromagnetic interference testing','cpri_required'=>true]),
        ];

        $statuses = ['manufactured','in_testing','passed_internal','failed','sent_to_cpri','cpri_approved','re_manufacturing'];
        for ($i = 0; $i < 12; $i++) {
            TestRecord::create([
                'product_id'      => $products[array_rand($products)]->id,
                'testing_type_id' => $types[array_rand($types)]->id,
                'engineer_id'     => [$eng1->id,$eng2->id,$eng3->id][array_rand([0,1,2])],
                'result'          => ['pass','fail','pending'][array_rand([0,1,2])],
                'status'          => $statuses[array_rand($statuses)],
                'notes'           => 'Sample test observation #'.($i+1),
                'test_date'       => now()->subDays(rand(1,60)),
            ]);
        }
    }
}
