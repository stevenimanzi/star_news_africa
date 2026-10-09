<?php
$path = "app/Http/Controllers/Admin/SettingController.php";
$content = "<?php\n\nnamespace App\Http\Controllers\Admin;\n\nuse App\Http\Controllers\Controller;\nuse Illuminate\Http\Request;\n\nclass SettingController extends Controller\n{\n    public function index()\n    {\n        \$settings = \App\Models\Setting::all()->pluck('setting_value', 'setting_key');\n        return view('admin.settings.index', compact('settings'));\n    }\n\n    public function update(\Illuminate\Http\Request \$request)\n    {\n        \$data = \$request->except(['_token', '_method']);\n        foreach (\$data as \$key => \$value) {\n            \App\Models\Setting::updateOrCreate(\n                ['setting_key' => \$key],\n                ['setting_value' => \$value]\n            );\n        }\n        return back()->with('success', 'Settings updated successfully.');\n    }\n}\n";

file_put_contents($path, $content);
echo "Written";
