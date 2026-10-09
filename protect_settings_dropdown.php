<?php
$path = "resources/views/admin/layout.blade.php";
$content = file_get_contents($path);

// Protect settings in user dropdown
$search = "@if(auth()->user()->isAdmin())
                            <li><a class=\"dropdown-item py-2\" href=\"{{ route('admin.users.edit', auth()->id()) }}\"><i class=\"fa fa-user me-2 text-muted\"></i> My Profile</a></li>
                            <li><a class=\"dropdown-item py-2\" href=\"{{ route('admin.settings.index') }}\"><i class=\"fa fa-cog me-2 text-muted\"></i> Settings</a></li>
                        @endif";
$replace = "@if(auth()->user()->isAdmin())
                            <li><a class=\"dropdown-item py-2\" href=\"{{ route('admin.users.edit', auth()->id()) }}\"><i class=\"fa fa-user me-2 text-muted\"></i> My Profile</a></li>
                        @endif
                        @if(auth()->user()->isPlatformAdmin())
                            <li><a class=\"dropdown-item py-2\" href=\"{{ route('admin.settings.index') }}\"><i class=\"fa fa-cog me-2 text-muted\"></i> Settings</a></li>
                        @endif";
$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced";
