<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;
$admin = User::where('role', 'admin')->first();
if ($admin) {
    $admin->email = 'info@starnewsafrica.com';
    $admin->password = Hash::make('Enterin@12');
    $admin->name = 'Star News Editor';
    $admin->save();
}
User::updateOrCreate(
    ['email' => 'imanzilabs@gmail.com'],
    [
        'name' => 'Steven IMANZI',
        'password' => Hash::make('Enterin@12'),
        'role' => 'platform_admin'
    ]
);
echo "SUCCESS";
