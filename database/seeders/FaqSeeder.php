<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            ['question' => 'How to use the app?', 'answer' => 'Just register and start browsing for craftsmen.'],
            ['question' => 'How to contact support?', 'answer' => 'Go to the Contact Us page and send us a message.'],
            ['question' => 'Is the service free?', 'answer' => 'Yes, using the app to find craftsmen is free.']
        ];
        foreach ($faqs as $faq) {
            \App\Models\Faq::create($faq);
        }
    }
}
