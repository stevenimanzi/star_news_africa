<?php
$path = "app/Http/Controllers/Admin/SettingController.php";
$content = file_get_contents($path);

$search = '// Simple update mock
        return back()->with(\'success\', \'Settings updated successfully.\');';

$replace = '$data = $request->except([\'_token\', \'_method\']);
        foreach ($data as $key => $value) {
            \App\Models\Setting::updateOrCreate(
                [\'key\' => $key],
                [\'value\' => $value]
            );
        }
        return back()->with(\'success\', \'Settings updated successfully.\');';

$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced";
