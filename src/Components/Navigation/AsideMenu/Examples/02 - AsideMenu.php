<?php
declare(strict_types=1);

use RedSky\Html\Components\Navigation\AsideMenu\AsideMenu;
use RedSky\Html\Components\Navigation\MenuItem\MenuItem;

/**
 * Example 02 - AsideMenu
 *
 * Demonstrates how to dynamically build an AsideMenu
 * from a nested array using a recursive function.
 *
 * @package RedSky.Html
 * @file aside-menu-example.php
 */

/**
 * Builds MenuItem objects from an array definition.
 *
 * Supports menu, link and action items at any nesting level.
 *
 * @param array $items
 * @return MenuItem[]
 */
function buildMenuItems(array $items): array
{
    $menuItems = [];

    foreach ($items as $item) {

        if (!isset($item['type'], $item['label'])) {
            throw new InvalidArgumentException(
                'Every menu item must have a type and label.'
            );
        }

        $type = $item['type'];
        $label = $item['label'];

        switch ($type) {

            case 'menu':

                $menuItem = MenuItem::menu($label);

                foreach (buildMenuItems($item['items'] ?? []) as $child) {
                    $menuItem->addItem($child);
                }

                break;

            case 'link':

                if (!isset($item['href'])) {
                    throw new InvalidArgumentException(
                        "Link menu item '{$label}' requires an href."
                    );
                }

                $menuItem = MenuItem::link($label)
                    ->href($item['href']);

                break;

            case 'action':

                if (!isset($item['onClick'])) {
                    throw new InvalidArgumentException(
                        "Action menu item '{$label}' requires an onClick."
                    );
                }

                $menuItem = MenuItem::action($label)
                    ->onClick($item['onClick']);

                break;

            default:

                throw new InvalidArgumentException(
                    "Unsupported menu item type: {$type}"
                );
        }

        $menuItems[] = $menuItem;
    }

    return $menuItems;
}


// --------------------------------------------------
// 1. Define menu options
// --------------------------------------------------

$items = [

    // 1. Dashboard
    [
        'type' => 'menu',
        'label' => 'Dashboard',
        'items' => [
            ['type' => 'link', 'label' => 'Overview', 'href' => '/dashboard/overview'],
            ['type' => 'link', 'label' => 'My Workspace', 'href' => '/dashboard/workspace'],
            ['type' => 'link', 'label' => 'Recent Activity', 'href' => '/dashboard/activity'],
            ['type' => 'link', 'label' => 'Notifications', 'href' => '/dashboard/notifications'],
            ['type' => 'link', 'label' => 'Favorites', 'href' => '/dashboard/favorites'],
        ],
    ],

    // 2. Customers
    [
        'type' => 'menu',
        'label' => 'Customers',
        'items' => [
            ['type' => 'link', 'label' => 'Rental Customers', 'href' => '/customers/rentals'],
            ['type' => 'link', 'label' => 'Customer Types', 'href' => '/customers/types'],
            ['type' => 'link', 'label' => 'Customer Groups', 'href' => '/customers/groups'],
            [
                'type' => 'menu',
                'label' => 'Customer Reports',
                'items' => [
                    ['type' => 'link', 'label' => 'Monthly Report', 'href' => '/customers/reports/monthly'],
                    ['type' => 'link', 'label' => 'Annual Report', 'href' => '/customers/reports/annual'],
                ],
            ],
            ['type' => 'link', 'label' => 'Customer History', 'href' => '/customers/history'],
        ],
    ],

    // 3. Properties
    [
        'type' => 'menu',
        'label' => 'Properties',
        'items' => [
            ['type' => 'link', 'label' => 'All Properties', 'href' => '/properties'],
            ['type' => 'link', 'label' => 'Property Types', 'href' => '/properties/types'],
            ['type' => 'link', 'label' => 'Property Status', 'href' => '/properties/status'],
            ['type' => 'link', 'label' => 'Property Locations', 'href' => '/properties/locations'],
            ['type' => 'link', 'label' => 'Property History', 'href' => '/properties/history'],
        ],
    ],

    // 4. Contracts
    [
        'type' => 'menu',
        'label' => 'Contracts',
        'items' => [
            ['type' => 'link', 'label' => 'All Contracts', 'href' => '/contracts'],
            ['type' => 'link', 'label' => 'Active Contracts', 'href' => '/contracts/active'],
            ['type' => 'link', 'label' => 'Expired Contracts', 'href' => '/contracts/expired'],
            ['type' => 'link', 'label' => 'Contract Templates', 'href' => '/contracts/templates'],
            ['type' => 'link', 'label' => 'Contract Types', 'href' => '/contracts/types'],
        ],
    ],

    // 5. Payments
    [
        'type' => 'menu',
        'label' => 'Payments',
        'items' => [
            ['type' => 'link', 'label' => 'All Payments', 'href' => '/payments'],
            ['type' => 'link', 'label' => 'Pending Payments', 'href' => '/payments/pending'],
            ['type' => 'link', 'label' => 'Completed Payments', 'href' => '/payments/completed'],
            ['type' => 'link', 'label' => 'Payment Methods', 'href' => '/payments/methods'],
            ['type' => 'link', 'label' => 'Payment History', 'href' => '/payments/history'],
        ],
    ],

    // 6. Invoices
    [
        'type' => 'menu',
        'label' => 'Invoices',
        'items' => [
            ['type' => 'link', 'label' => 'All Invoices', 'href' => '/invoices'],
            ['type' => 'link', 'label' => 'Create Invoice', 'href' => '/invoices/create'],
            ['type' => 'link', 'label' => 'Unpaid Invoices', 'href' => '/invoices/unpaid'],
            ['type' => 'link', 'label' => 'Paid Invoices', 'href' => '/invoices/paid'],
            ['type' => 'link', 'label' => 'Invoice History', 'href' => '/invoices/history'],
        ],
    ],

    // 7. Expenses
    [
        'type' => 'menu',
        'label' => 'Expenses',
        'items' => [
            ['type' => 'link', 'label' => 'All Expenses', 'href' => '/expenses'],
            ['type' => 'link', 'label' => 'New Expense', 'href' => '/expenses/create'],
            ['type' => 'link', 'label' => 'Expense Categories', 'href' => '/expenses/categories'],
            ['type' => 'link', 'label' => 'Recurring Expenses', 'href' => '/expenses/recurring'],
            ['type' => 'link', 'label' => 'Expense History', 'href' => '/expenses/history'],
        ],
    ],

    // 8. Maintenance
    [
        'type' => 'menu',
        'label' => 'Maintenance',
        'items' => [
            ['type' => 'link', 'label' => 'Maintenance Requests', 'href' => '/maintenance/requests'],
            ['type' => 'link', 'label' => 'Work Orders', 'href' => '/maintenance/orders'],
            ['type' => 'link', 'label' => 'Service Providers', 'href' => '/maintenance/providers'],
            ['type' => 'link', 'label' => 'Maintenance Schedules', 'href' => '/maintenance/schedules'],
            ['type' => 'link', 'label' => 'Maintenance History', 'href' => '/maintenance/history'],
        ],
    ],

    // 9. Vendors
    [
        'type' => 'menu',
        'label' => 'Vendors',
        'items' => [
            ['type' => 'link', 'label' => 'All Vendors', 'href' => '/vendors'],
            ['type' => 'link', 'label' => 'Vendor Types', 'href' => '/vendors/types'],
            ['type' => 'link', 'label' => 'Vendor Contacts', 'href' => '/vendors/contacts'],
            ['type' => 'link', 'label' => 'Vendor Payments', 'href' => '/vendors/payments'],
            ['type' => 'link', 'label' => 'Vendor History', 'href' => '/vendors/history'],
        ],
    ],

    // 10. Employees
    [
        'type' => 'menu',
        'label' => 'Employees',
        'items' => [
            ['type' => 'link', 'label' => 'All Employees', 'href' => '/employees'],
            ['type' => 'link', 'label' => 'Departments', 'href' => '/employees/departments'],
            ['type' => 'link', 'label' => 'Positions', 'href' => '/employees/positions'],
            ['type' => 'link', 'label' => 'Attendance', 'href' => '/employees/attendance'],
            ['type' => 'link', 'label' => 'Employee History', 'href' => '/employees/history'],
        ],
    ],

    // 11. Users
    [
        'type' => 'menu',
        'label' => 'Users',
        'items' => [
            ['type' => 'link', 'label' => 'All Users', 'href' => '/users'],
            ['type' => 'link', 'label' => 'User Profiles', 'href' => '/users/profiles'],
            ['type' => 'link', 'label' => 'User Groups', 'href' => '/users/groups'],
            ['type' => 'link', 'label' => 'User Activity', 'href' => '/users/activity'],
            ['type' => 'link', 'label' => 'Login History', 'href' => '/users/login-history'],
        ],
    ],

    // 12. Roles & Permissions
    [
        'type' => 'menu',
        'label' => 'Roles & Permissions',
        'items' => [
            ['type' => 'link', 'label' => 'Roles', 'href' => '/access/roles'],
            ['type' => 'link', 'label' => 'Permissions', 'href' => '/access/permissions'],
            ['type' => 'link', 'label' => 'Role Assignments', 'href' => '/access/assignments'],
            ['type' => 'link', 'label' => 'Access Policies', 'href' => '/access/policies'],
            ['type' => 'link', 'label' => 'Access History', 'href' => '/access/history'],
        ],
    ],

    // 13. Reports
    [
        'type' => 'menu',
        'label' => 'Reports',
        'items' => [
            ['type' => 'link', 'label' => 'Financial Reports', 'href' => '/reports/financial'],
            ['type' => 'link', 'label' => 'Customer Reports', 'href' => '/reports/customers'],
            ['type' => 'link', 'label' => 'Property Reports', 'href' => '/reports/properties'],
            ['type' => 'link', 'label' => 'Operational Reports', 'href' => '/reports/operations'],
            ['type' => 'link', 'label' => 'Custom Reports', 'href' => '/reports/custom'],
        ],
    ],

    // 14. Accounting
    [
        'type' => 'menu',
        'label' => 'Accounting',
        'items' => [
            ['type' => 'link', 'label' => 'Chart of Accounts', 'href' => '/accounting/accounts'],
            ['type' => 'link', 'label' => 'Journal Entries', 'href' => '/accounting/journals'],
            ['type' => 'link', 'label' => 'General Ledger', 'href' => '/accounting/ledger'],
            ['type' => 'link', 'label' => 'Trial Balance', 'href' => '/accounting/trial-balance'],
            ['type' => 'link', 'label' => 'Accounting Periods', 'href' => '/accounting/periods'],
        ],
    ],

    // 15. Inventory
    [
        'type' => 'menu',
        'label' => 'Inventory',
        'items' => [
            ['type' => 'link', 'label' => 'All Items', 'href' => '/inventory/items'],
            ['type' => 'link', 'label' => 'Item Categories', 'href' => '/inventory/categories'],
            ['type' => 'link', 'label' => 'Stock Levels', 'href' => '/inventory/stock'],
            ['type' => 'link', 'label' => 'Stock Movements', 'href' => '/inventory/movements'],
            ['type' => 'link', 'label' => 'Inventory Adjustments', 'href' => '/inventory/adjustments'],
        ],
    ],

    // 16. Documents
    [
        'type' => 'menu',
        'label' => 'Documents',
        'items' => [
            ['type' => 'link', 'label' => 'All Documents', 'href' => '/documents'],
            ['type' => 'link', 'label' => 'Document Categories', 'href' => '/documents/categories'],
            ['type' => 'link', 'label' => 'Shared Documents', 'href' => '/documents/shared'],
            ['type' => 'link', 'label' => 'Document Templates', 'href' => '/documents/templates'],
            ['type' => 'link', 'label' => 'Archived Documents', 'href' => '/documents/archived'],
        ],
    ],

    // 17. Communications
    [
        'type' => 'menu',
        'label' => 'Communications',
        'items' => [
            ['type' => 'link', 'label' => 'Messages', 'href' => '/communications/messages'],
            ['type' => 'link', 'label' => 'Email History', 'href' => '/communications/emails'],
            ['type' => 'link', 'label' => 'Announcements', 'href' => '/communications/announcements'],
            ['type' => 'link', 'label' => 'Contact Directory', 'href' => '/communications/contacts'],
            ['type' => 'link', 'label' => 'Templates', 'href' => '/communications/templates'],
        ],
    ],

    // 18. System Settings
    [
        'type' => 'menu',
        'label' => 'System Settings',
        'items' => [
            ['type' => 'link', 'label' => 'General Settings', 'href' => '/settings/general'],
            ['type' => 'link', 'label' => 'Appearance', 'href' => '/settings/appearance'],
            ['type' => 'link', 'label' => 'Localization', 'href' => '/settings/localization'],
            ['type' => 'link', 'label' => 'Email Settings', 'href' => '/settings/email'],
            ['type' => 'link', 'label' => 'System Preferences', 'href' => '/settings/preferences'],
        ],
    ],

    // 19. Integrations
    [
        'type' => 'menu',
        'label' => 'Integrations',
        'items' => [
            ['type' => 'link', 'label' => 'API Connections', 'href' => '/integrations/api'],
            ['type' => 'link', 'label' => 'Webhooks', 'href' => '/integrations/webhooks'],
            ['type' => 'link', 'label' => 'Connected Apps', 'href' => '/integrations/apps'],
            ['type' => 'link', 'label' => 'Import Data', 'href' => '/integrations/import'],
            ['type' => 'link', 'label' => 'Export Data', 'href' => '/integrations/export'],
        ],
    ],

    // 20. System Tools
    [
        'type' => 'menu',
        'label' => 'System Tools',
        'items' => [
            ['type' => 'link', 'label' => 'System Logs', 'href' => '/system/logs'],
            ['type' => 'link', 'label' => 'Cache Management', 'href' => '/system/cache'],
            ['type' => 'link', 'label' => 'Backup & Restore', 'href' => '/system/backup'],
            ['type' => 'link', 'label' => 'Task Scheduler', 'href' => '/system/tasks'],
            ['type' => 'link', 'label' => 'System Diagnostics', 'href' => '/system/diagnostics'],
        ],
    ],

];


// --------------------------------------------------
// 2. Create AsideMenu
// --------------------------------------------------

$asideMenu = new AsideMenu();


// --------------------------------------------------
// 3. Build and add menu items
// --------------------------------------------------

foreach (buildMenuItems($items) as $menuItem) {
    $asideMenu->addItem($menuItem);
}


// --------------------------------------------------
// 4. Set active menu path
// --------------------------------------------------

$asideMenu->activePath([
    'Customers',
    'Customer Reports',
    'Monthly Report',
]);


// --------------------------------------------------
// 5. Render menu
// --------------------------------------------------

echo $asideMenu->render();