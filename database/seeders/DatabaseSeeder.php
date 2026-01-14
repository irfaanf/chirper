<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Certification;
use App\Models\Evidence;
use App\Models\CertificationBody;
use App\Models\CertifierProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ---------------------------------
        // Existing test user
        // ---------------------------------
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // ---------------------------------
        // Admin user
        // ---------------------------------
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // ---------------------------------
        // Certifier users
        // ---------------------------------
        $certifier1 = User::factory()->create([
            'name' => 'Certifier One',
            'email' => 'certifier1@example.com',
            'role' => 'certifier',
            'password' => Hash::make('password'),
        ]);

        $certifier2 = User::factory()->create([
            'name' => 'Certifier Two',
            'email' => 'certifier2@example.com',
            'role' => 'certifier',
            'password' => Hash::make('password'),
        ]);

        // ---------------------------------
        // Viewer user
        // ---------------------------------
        $viewer = User::factory()->create([
            'name' => 'Viewer User',
            'email' => 'viewer@example.com',
            'role' => 'user',
            'password' => Hash::make('password'),
        ]);

        // ---------------------------------
        // Certification Bodies
        // ---------------------------------
        $body1 = CertificationBody::create([
            'name' => 'Halaal Trust',
            'country' => 'ZA',
            'website_url' => 'https://halaaltrust.org',
            'is_recognised' => true,
        ]);

        $body2 = CertificationBody::create([
            'name' => 'SANHA',
            'country' => 'ZA',
            'website_url' => 'https://sanha.org.za',
            'is_recognised' => true,
        ]);

        // ---------------------------------
        // Certifier Profiles
        // ---------------------------------
        CertifierProfile::create([
            'user_id' => $certifier1->id,
            'certification_body_id' => $body1->id,
            'approved_at' => now(),
        ]);

        CertifierProfile::create([
            'user_id' => $certifier2->id,
            'certification_body_id' => $body2->id,
            'approved_at' => now(),
        ]);

        // ---------------------------------
        // Products
        // ---------------------------------
        $product1 = Product::create([
            'name' => 'Chicken Nuggets',
            'brand' => 'Brand X',
            'barcode' => '1234567890',
            'description' => 'Frozen chicken nuggets',
        ]);

        $product2 = Product::create([
            'name' => 'Vegetarian Burger',
            'brand' => 'Brand Y',
            'barcode' => '0987654321',
            'description' => 'Plant-based burger',
        ]);

        $product3 = Product::create([
            'name' => 'Yoghurt',
            'brand' => 'Brand Z',
            'barcode' => '1122334455',
            'description' => 'Plain yoghurt',
        ]);

        // ---------------------------------
        // Certifications
        // ---------------------------------
        $cert1 = Certification::create([
            'product_id' => $product1->id,
            'certification_body_id' => $body1->id,
            'certificate_number' => 'HT-001',
            'status' => 'active',
            'issued_at' => now()->subDays(30),
            'expires_at' => now()->addMonths(12),
            'created_by' => $certifier1->id,
            'notes' => 'Verified chicken product',
        ]);

        $cert2 = Certification::create([
            'product_id' => $product2->id,
            'certification_body_id' => $body2->id,
            'certificate_number' => 'SANHA-101',
            'status' => 'active',
            'issued_at' => now()->subDays(10),
            'expires_at' => now()->addMonths(12),
            'created_by' => $certifier2->id,
            'notes' => 'Plant-based product verification',
        ]);

        // ---------------------------------
        // Evidence
        // ---------------------------------
        Evidence::create([
            'certification_id' => $cert1->id,
            'type' => 'document',
            'file_path' => 'evidence/cert1.pdf',
            'description' => 'Certificate PDF',
            'uploaded_by' => $certifier1->id,
        ]);

        Evidence::create([
            'certification_id' => $cert2->id,
            'type' => 'document',
            'file_path' => 'evidence/cert2.pdf',
            'description' => 'Certificate PDF',
            'uploaded_by' => $certifier2->id,
        ]);
    }
}