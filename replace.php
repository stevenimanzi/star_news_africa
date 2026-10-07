<?php
$c = file_get_contents('resources/views/components/layout.blade.php');
$target = '<link rel="icon" type="image/png" href="{{ asset(''favicon.png'') }}">';
$replace = '<link rel="icon" type="image/png" sizes="32x32" href="{{ asset(''favicon.png'') }}">' . PHP_EOL .
           '  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset(''favicon.png'') }}">' . PHP_EOL .
           '  <link rel="shortcut icon" href="{{ asset(''favicon.png'') }}">';
$c = str_replace($target, $replace, $c);
file_put_contents('resources/views/components/layout.blade.php', $c);
