<?php
namespace Database\Seeders;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\PetType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
/** Development/demo data ONLY. Never run in production. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);
        $admin = User::updateOrCreate(['mobile' => '09120000000'], [
            'full_name' => 'مدیر سیستم', 'username' => 'admin', 'password' => Hash::make('admin12345'),
            'is_active' => true, 'must_change_password' => true,
        ]);
        $admin->assignRole('admin');

        $docUser = User::updateOrCreate(['mobile' => '09120000001'], [
            'full_name' => 'دکتر سارا محمدی', 'username' => 'doctor', 'password' => Hash::make('doctor12345'),
            'is_active' => true, 'must_change_password' => true,
        ]);
        $docUser->assignRole('doctor');
        $doctor = Doctor::updateOrCreate(['user_id' => $docUser->id], ['specialty_fa' => 'دامپزشکی عمومی', 'medical_code' => 'DOC-001', 'is_active' => true]);

        $cusUser = User::updateOrCreate(['mobile' => '09120000002'], [
            'full_name' => 'علی رضایی', 'username' => 'customer', 'password' => Hash::make('customer12345'),
            'is_active' => true, 'must_change_password' => true,
        ]);
        $cusUser->assignRole('customer');
        $customer = Customer::updateOrCreate(['user_id' => $cusUser->id], [
            'customer_code' => Customer::nextCode(), 'first_name' => 'علی', 'last_name' => 'رضایی',
            'preferred_doctor_id' => $doctor->id, 'created_by' => $admin->id,
        ]);
        $dog = PetType::where('name_fa','سگ')->first();
        Pet::firstOrCreate(['customer_id' => $customer->id, 'name' => 'رکس'], [
            'pet_type_id' => $dog?->id, 'breed' => 'ژرمن شپرد', 'gender' => 'male', 'color' => 'مشکی',
        ]);
    }
}
