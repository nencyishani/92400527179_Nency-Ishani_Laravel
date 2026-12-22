<?php
namespace Database\Seeders;

use App\Models\{User, Treatment, Therapist};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Spa Admin', 'email' => 'admin@spa.com', 'contact' => '9999999999', 'password' => 'admin123', 'role' => 'admin']);
        User::create(['name' => 'Demo User', 'email' => 'user@spa.com', 'contact' => '8888888888', 'password' => 'user123', 'role' => 'user']);

        foreach ([
            ['Swedish Massage', 'Gentle full-body massage to relax muscles and calm the mind.', 60, 1500],
            ['Deep Tissue Massage', 'Firm pressure therapy that relieves chronic tension and knots.', 75, 2200],
            ['Aromatherapy', 'Essential-oil treatment that restores balance and uplifts mood.', 60, 1800],
            ['Hot Stone Therapy', 'Heated basalt stones melt away stress and muscle stiffness.', 90, 2800],
            ['Signature Facial', 'Deep cleansing, exfoliation and hydration for glowing skin.', 45, 1200],
            ['Body Scrub & Wrap', 'Full-body exfoliation followed by a nourishing herbal wrap.', 80, 2500],
        ] as [$n, $d, $m, $p]) {
            Treatment::create(['treatment_name' => $n, 'description' => $d, 'duration' => $m, 'price' => $p]);
        }

        foreach ([
            ['Riya Sharma', '9876500001', 'Swedish & Aromatherapy'],
            ['Aman Verma', '9876500002', 'Deep Tissue & Sports'],
            ['Meera Patel', '9876500003', 'Facials & Skin Care'],
        ] as [$n, $c, $s]) {
            Therapist::create(['therapist_name' => $n, 'contact' => $c, 'specialization' => $s]);
        }
    }
}
