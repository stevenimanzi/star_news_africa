<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Restore the proper #primary-nav .nav-link block
$search = '#primary-nav .nav-link {
    padding: 14px 16px !important;
    border-bottom: 3px solid transparent;
    transition: all var(--transition);
    white-space: nowrap;
}';

$replace = '#primary-nav .nav-link {
    color: #ffffff !important;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 13.5px;
    padding: 14px 16px !important;
    border-bottom: 3px solid transparent;
    transition: all var(--transition);
    white-space: nowrap;
}';

$content = str_replace($search, $replace, $content);

file_put_contents($path, $content);
echo "Restored CSS";
