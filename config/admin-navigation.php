<?php

use App\Enums\UserRole;

$allStaff = [UserRole::Owner->value, UserRole::Admin->value, UserRole::Operator->value];
$management = [UserRole::Owner->value, UserRole::Admin->value];
$ownerOnly = [UserRole::Owner->value];

return [
    [
        'label' => 'نمای کلی',
        'items' => [
            ['label' => 'داشبورد', 'icon' => 'ti-layout-dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'roles' => $allStaff],
        ],
    ],
    [
        'label' => 'فروش و عملیات',
        'items' => [
            ['label' => 'سفارش‌ها', 'icon' => 'ti-shopping-cart', 'route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'roles' => $allStaff],
            ['label' => 'تأییدها', 'icon' => 'ti-checkup-list', 'route' => 'admin.approvals.index', 'active' => 'admin.approvals.*', 'roles' => $management],
            ['label' => 'ارسالها', 'icon' => 'ti-truck', 'route' => 'admin.shipments.index', 'active' => 'admin.shipments.*', 'roles' => $allStaff],
            ['label' => 'موجودی', 'icon' => 'ti-packages', 'route' => null, 'roles' => $allStaff],
            ['label' => 'توقف پویا', 'icon' => 'ti-snowflake', 'route' => null, 'roles' => $management],
        ],
    ],
    [
        'label' => 'کاتالوگ',
        'items' => [
            ['label' => 'محصولات', 'icon' => 'ti-package', 'route' => 'admin.products.index', 'active' => 'admin.products.*', 'roles' => $allStaff],
            ['label' => 'دسته‌بندی‌ها', 'icon' => 'ti-category-2', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'roles' => $management],
            ['label' => 'برندها', 'icon' => 'ti-tag', 'route' => 'admin.brands.index', 'active' => 'admin.brands.*', 'roles' => $management],
            ['label' => 'عملیات گروهی', 'icon' => 'ti-stack-2', 'route' => null, 'roles' => $management],
            ['label' => 'ورود اطلاعات', 'icon' => 'ti-file-import', 'route' => 'admin.imports.index', 'active' => 'admin.imports.*', 'roles' => $management],
        ],
    ],
    [
        'label' => 'ارتباط با مشتری',
        'items' => [
            ['label' => 'کاربران', 'icon' => 'ti-users', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'roles' => $management],
            ['label' => 'تیکت‌ها', 'icon' => 'ti-messages', 'route' => 'admin.tickets.index', 'active' => 'admin.tickets.*', 'roles' => $allStaff],
            ['label' => 'اعلانها', 'icon' => 'ti-bell', 'route' => 'admin.notifications.index', 'active' => 'admin.notifications.*', 'roles' => $allStaff],
            ['label' => 'کیف پول', 'icon' => 'ti-wallet', 'route' => 'admin.wallets.index', 'active' => 'admin.wallets.*', 'roles' => $management],
        ],
    ],
    [
        'label' => 'مدیریت',
        'items' => [
            ['label' => 'مالی و سود', 'icon' => 'ti-chart-line', 'route' => null, 'roles' => $ownerOnly],
            ['label' => 'گزارش‌ها', 'icon' => 'ti-report-analytics', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'roles' => $management],
            ['label' => 'گزارش فعالیت', 'icon' => 'ti-history', 'route' => 'admin.audit-logs.index', 'active' => 'admin.audit-logs.*', 'roles' => $ownerOnly],
            ['label' => 'تنظیمات', 'icon' => 'ti-settings', 'route' => 'admin.password.edit', 'active' => 'admin.password.*', 'roles' => $management],
        ],
    ],
];
