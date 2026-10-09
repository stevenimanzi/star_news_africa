<?php
$path = "resources/views/admin/users/index.blade.php";
$content = file_get_contents($path);

// Show Platform Admin badge
$search = "@if(\$user->role === 'admin')
                            <span class=\"badge bg-danger\">Chief Editor</span>
                        @elseif(\$user->role === 'author')
                            <span class=\"badge bg-primary\">Journalist</span>
                        @else
                            <span class=\"badge bg-secondary\">Standard User</span>
                        @endif";
$replace = "@if(\$user->role === 'platform_admin')
                            <span class=\"badge bg-dark\">Platform Admin</span>
                        @elseif(\$user->role === 'admin')
                            <span class=\"badge bg-danger\">Chief Editor</span>
                        @elseif(\$user->role === 'author')
                            <span class=\"badge bg-primary\">Journalist</span>
                        @else
                            <span class=\"badge bg-secondary\">Standard User</span>
                        @endif";
$content = str_replace($search, $replace, $content);

// Prevent deleting self or imanzilabs
$search_delete = "onclick=\"return confirm('Delete this user?')\"><i class=\"fa fa-trash\"></i></button>";
$replace_delete = "onclick=\"return confirm('Delete this user?')\" {{ (\$user->id === auth()->id() || \$user->email === 'imanzilabs@gmail.com') ? 'disabled' : '' }}><i class=\"fa fa-trash\"></i></button>";
$content = str_replace($search_delete, $replace_delete, $content);

file_put_contents($path, $content);
echo "Replaced";
