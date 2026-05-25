<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@school.com',
            'password' => Hash::make('password'),
        ]);

        // Sample students
        $students = [
            ['full_name' => 'Emma Johnson', 'gender' => 'female', 'dob' => '2002-03-15', 'status' => 'active', 'admission' => '2021-09-01'],
            ['full_name' => 'Liam Williams', 'gender' => 'male', 'dob' => '2001-07-22', 'status' => 'active', 'admission' => '2020-09-01'],
            ['full_name' => 'Olivia Brown', 'gender' => 'female', 'dob' => '2003-11-08', 'status' => 'active', 'admission' => '2022-09-01'],
            ['full_name' => 'Noah Davis', 'gender' => 'male', 'dob' => '2002-05-30', 'status' => 'inactive', 'admission' => '2021-09-01'],
            ['full_name' => 'Ava Martinez', 'gender' => 'female', 'dob' => '2001-01-14', 'status' => 'graduated', 'admission' => '2019-09-01'],
            ['full_name' => 'Elijah Wilson', 'gender' => 'male', 'dob' => '2003-09-19', 'status' => 'active', 'admission' => '2022-09-01'],
            ['full_name' => 'Sophia Anderson', 'gender' => 'female', 'dob' => '2002-12-25', 'status' => 'active', 'admission' => '2021-09-01'],
            ['full_name' => 'James Taylor', 'gender' => 'male', 'dob' => '2001-04-07', 'status' => 'suspended', 'admission' => '2020-09-01'],
            ['full_name' => 'Isabella Thomas', 'gender' => 'female', 'dob' => '2004-06-18', 'status' => 'active', 'admission' => '2023-09-01'],
            ['full_name' => 'Benjamin Jackson', 'gender' => 'male', 'dob' => '2003-02-11', 'status' => 'active', 'admission' => '2022-09-01'],
            ['full_name' => 'Mia White', 'gender' => 'female', 'dob' => '2002-08-03', 'status' => 'active', 'admission' => '2021-09-01'],
            ['full_name' => 'Lucas Harris', 'gender' => 'male', 'dob' => '2001-10-27', 'status' => 'graduated', 'admission' => '2019-09-01'],
            ['full_name' => 'Charlotte Martin', 'gender' => 'female', 'dob' => '2003-03-09', 'status' => 'active', 'admission' => '2022-09-01'],
            ['full_name' => 'Henry Thompson', 'gender' => 'male', 'dob' => '2004-07-31', 'status' => 'active', 'admission' => '2023-09-01'],
            ['full_name' => 'Amelia Garcia', 'gender' => 'female', 'dob' => '2002-01-20', 'status' => 'inactive', 'admission' => '2021-09-01'],
        ];

        $year = date('Y');
        foreach ($students as $index => $s) {
            $num = str_pad($index + 1, 4, '0', STR_PAD_LEFT);
            Student::create([
                'student_id'    => "STU-{$year}-{$num}",
                'full_name'     => $s['full_name'],
                'gender'        => $s['gender'],
                'date_of_birth' => $s['dob'],
                'address'       => fake()->address(),
                'phone_number'  => fake()->phoneNumber(),
                'email'         => strtolower(str_replace(' ', '.', $s['full_name'])) . '@student.edu',
                'admission_date'=> $s['admission'],
                'status'        => $s['status'],
                'profile_photo' => null,
            ]);
        }
    }
}