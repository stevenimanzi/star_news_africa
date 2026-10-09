<?php
$path = "app/Models/Setting.php";
$content = "<?php\n\nnamespace App\Models;\n\nuse Illuminate\Database\Eloquent\Model;\n\nclass Setting extends Model\n{\n    protected \$guarded = [];\n}\n";
file_put_contents($path, $content);
echo "Written Setting.php";
