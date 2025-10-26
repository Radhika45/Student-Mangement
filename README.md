PS C:\Users\radhi\Documents\Web Development\PHP\student-management> php artisan tinker
>>
Psy Shell v0.12.13 (PHP 8.2.12 — cli) by Justin Hileman
> use App\Models\Teacher;
> use Illuminate\Support\Facades\Hash;
>
> Teacher::create([
.     'name' => 'John Doe',
.     'email' => 'teacher@example.com',
.     'phone' => '1234567890',
.     'password' => Hash::make('teacherpassword')
. ]);
= App\Models\Teacher {#5839 …7}


 use App\Models\Student;
> use Illuminate\Support\Facades\Hash;
>
> Student::create([
.     'name' => 'Jane Smith',
.     'email' => 'student@example.com',
.     'phone' => '9876543210',
.     'password' => Hash::make('studentpassword')
. ]);
= App\Models\Student {#6626 …7}