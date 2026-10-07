<?php
use Illuminate\Support\Facades\DB;
DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'author', 'platform_admin') DEFAULT 'author'");
