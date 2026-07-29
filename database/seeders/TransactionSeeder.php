<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Schema;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Transaction::truncate();
        Schema::enableForeignKeyConstraints();

        $startId = 277;
        $totalTransaction = 25;
        $date = Carbon::now();

        for($i = 0; $i < $totalTransaction; $i++){
            DB::table('transactions')->insert([
                'id' => $startId + $i,
                'draft_status' => 0,
                'user_id' => 1,
                'created_at' => $date->addDays(1),
            ]);
        }
    }
}
