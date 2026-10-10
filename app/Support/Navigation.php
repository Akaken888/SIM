<?php

namespace App\Support;

use App\Enums\Permission;
use App\Models\User;

/**
 * Sidebar menu. Each item is only shown when the user holds its permission.
 * New modules register their menu items here.
 */
final class Navigation
{
    /**
     * @return list<array{title: string, items: list<array{label: string, route: string, icon: string, active: string}>}>
     */
    public static function for(User $user): array
    {
        $sections = [
            [
                'title' => 'Utama',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home', 'active' => 'dashboard', 'permission' => Permission::DashboardView],
                ],
            ],
            [
                'title' => 'Sistem',
                'items' => [
                    ['label' => 'Pengguna', 'route' => 'users.index', 'icon' => 'users', 'active' => 'users.*', 'permission' => Permission::UsersManage],
                    ['label' => 'Pengaturan Sekolah', 'route' => 'settings.school', 'icon' => 'building', 'active' => 'settings.*', 'permission' => Permission::SettingsManage],
                    ['label' => 'Log Audit', 'route' => 'audit-logs.index', 'icon' => 'clipboard', 'active' => 'audit-logs.*', 'permission' => Permission::AuditLogsView],
                ],
            ],
        ];

        $visibleSections = [];

        foreach ($sections as $section) {
            $items = array_values(array_filter(
                $section['items'],
                fn (array $item): bool => $user->can($item['permission']->value),
            ));

            if ($items !== []) {
                $visibleSections[] = [
                    'title' => $section['title'],
                    'items' => array_map(fn (array $item): array => array_diff_key($item, ['permission' => true]), $items),
                ];
            }
        }

        return $visibleSections;
    }
}
