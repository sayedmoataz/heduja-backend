<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AppConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            [
                'key' => 'about_us',
                'value' => '<p>Welcome to Egyptian Craftsmen. We connect skilled craftsmen with clients.</p>',
            ],
            [
                'key' => 'terms_conditions',
                'value' => '<p>By using this app, you agree to our terms and conditions.</p>',
            ],
            [
                'key' => 'contact_email',
                'value' => 'support@egyptiancraftsmen.com',
            ],
            [
                'key' => 'social_links',
                'value' => json_encode([
                    [
                        'platform' => 'facebook',
                        'icon_url' => 'https://example.com/icons/facebook.png',
                        'link' => 'https://facebook.com/egyptiancraftsmen'
                    ],
                    [
                        'platform' => 'twitter',
                        'icon_url' => 'https://example.com/icons/twitter.png',
                        'link' => 'https://twitter.com/egyptiancraftsmen'
                    ]
                ]),
            ]
        ];

        foreach ($configs as $config) {
            \App\Models\AppConfig::updateOrCreate(
                ['key' => $config['key']],
                ['value' => $config['value']]
            );
        }
    }
}
