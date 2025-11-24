<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentMasterSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        DB::table('student_master')->insert([
            ['nis' => '20230001', 'name' => 'Ahmad A', 'student_class' => 'X-A', 'created_at'=>$now,'updated_at'=>$now],
            ['nis' => '20230002', 'name' => 'Siti B', 'student_class' => 'X-B', 'created_at'=>$now,'updated_at'=>$now],
            // tambahkan NIS resmi lain sesuai data sekolah
        ]);
    }
}