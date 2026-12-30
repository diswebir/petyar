<?php
namespace Database\Seeders;
use App\Models\PetType;
use App\Models\Setting;
use Illuminate\Database\Seeder;
class EssentialSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['سگ','گربه','پرنده','خرگوش','همستر','ماهی','سایر'] as $name) {
            PetType::firstOrCreate(['name_fa' => $name], ['is_active' => true]);
        }
        $settings = [
            'clinic_name' => 'کلینیک دامپزشکی پتیار',
            'clinic_phone' => '',
            'clinic_address' => '',
            'brand_color' => '#0f766e',
            'appointment_duration_minutes' => '30',
            'admin_ip_whitelist_enabled' => '0',
            'admin_ip_whitelist' => '',
        ];
        foreach ($settings as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v, 'group' => 'general']);
        }
    }
}
