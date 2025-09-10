<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\MasterKompetensi;

class MasterKompetensiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['jenis'=>'inti','nama'=>'AUTHENTICITY'],
            ['jenis'=>'inti','nama'=>'CONTINUOUS LEARNING'],
            ['jenis'=>'inti','nama'=>'CONTRIBUTING TO SOCIETY'],
            ['jenis'=>'inti','nama'=>'CUSTOMER FOCUS'],
            ['jenis'=>'sekunder','nama'=>'PROFITABILITY FOCUS'],
            ['jenis'=>'sekunder','nama'=>'PLANNING & ORGANIZING'],
            ['jenis'=>'sekunder','nama'=>'MANAGING WORK'],
            ['jenis'=>'sekunder','nama'=>'INNOVATION'],
            ['jenis'=>'sekunder','nama'=>'INITIATING ACTION'],
            ['jenis'=>'sekunder','nama'=>'ADAPTABILITY'],
            ['jenis'=>'sekunder','nama'=>'VALUING DIFFERENCES'],
            ['jenis'=>'sekunder','nama'=>'DIGITAL & TECHNOLOGY SAVVY'],
            ['jenis'=>'sekunder','nama'=>'COLLABORATING '],
            ['jenis'=>'sekunder','nama'=>'CONTINUOUS IMPROVEMENT'],
            ['jenis'=>'sekunder','nama'=>'COACHING'],
            ['jenis'=>'sekunder','nama'=>'DIGITAL & TECHNOLOGICAL AWARENES'],
            ['jenis'=>'sekunder','nama'=>'GAINING COMMITMENT'],
            ['jenis'=>'sekunder','nama'=>'VALUING DIFFERENCES'],
            ['jenis'=>'primer','nama'=>'CONTINUOUS IMPROVEMENT'],
            ['jenis'=>'primer','nama'=>'GAINING COMMITMENT'],
            ['jenis'=>'primer','nama'=>'PROBLEM ANALYSIS'],
            ['jenis'=>'primer','nama'=>'ANALYSIS'],
            ['jenis'=>'primer','nama'=>'QUALITY ORIENTATION'],
            ['jenis'=>'primer','nama'=>'MANAGING WORK'],
            ['jenis'=>'primer','nama'=>'COLLABORATING'],
            ['jenis'=>'primer','nama'=>'DECISION MAKING'],
            ['jenis'=>'primer','nama'=>'WORK STANDARDS'],
            ['jenis'=>'primer','nama'=>'PLANNING & ORGANIZING'],
            ['jenis'=>'primer','nama'=>'PROFITABILITY FOCUS'],
            ['jenis'=>'primer','nama'=>'ADAPTABILITY'],
            ['jenis'=>'primer','nama'=>'EXECUTION'],
        ];
        foreach ($items as $it) {
            MasterKompetensi::updateOrCreate($it);
        }
    }
}
