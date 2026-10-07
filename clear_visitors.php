<?php DB::table('visitor_logs')->truncate(); DB::table('articles')->update(['views' => 0]); echo 'OK';
