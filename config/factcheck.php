<?php

return [

    // Penerima email laporan baru. Kosong = memakai config('mail.from.address').
    'notify_email' => env('FACTCHECK_NOTIFY_EMAIL'),

    // Submissions one IP may send in 24 hours. Protects the AI and Safe Browsing quota.
    'reports_per_day' => (int) env('FACTCHECK_REPORTS_PER_DAY', 3),

];
