<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Industry;

class IndustrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
{
    $industries = [
        "Information Technology",
        "Software Development",
        "E-commerce",
        "Healthcare",
        "Education & Training",
        "Banking & Finance",
        "Insurance",
        "Telecommunications",
        "Media & Entertainment",
        "Real Estate",
        "Construction & Infrastructure",
        "Retail",
        "Logistics & Supply Chain",
        "Manufacturing",
        "Automobile",
        "Hospitality & Tourism",
        "Legal & Law",
        "Government & Public Sector",
        "Marketing & Advertising",
        "Human Resources",
        "Agriculture & Farming",
        "Pharmaceuticals",
        "Energy & Utilities",
        "NGO & Social Work",
        "Aerospace & Aviation",
        "Business Consulting",
        "Textile & Apparel",
        "FMCG",
        "BPO / KPO",
        "Cybersecurity",
        "Other"
    ];

    foreach ($industries as $name) {
        Industry::firstOrCreate(['name' => $name]);
    }
}
}
