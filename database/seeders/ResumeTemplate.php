<?php

namespace Database\Seeders;

use App\Models\Resume;
use Illuminate\Database\Seeder;
use Storage;

class ResumeTemplate extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Resume::create([
            'name' =>'Basic Template',
            'type' =>'basic',
            'content'=>Storage::get('public/basic_template.html'),
'image'=>'images/basic-templates.png'

        ]);

        Resume::create([
            'name'=>'Pro Template',
            'type'=>'pro',
            'content'=> Storage::get('public/pro_template.html'),
'image'=>'images/pro1-template.png'
        ]);

        Resume::create([
            'name'=>'Pro Plus Template',
            'type'=>'advance',
        ]);
    }
}