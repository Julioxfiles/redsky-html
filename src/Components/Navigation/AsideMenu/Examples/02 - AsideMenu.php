<?php
declare(strict_types=1);

use InvalidArgumentException;
use RedSky\Html\Components\Navigation\AsideMenu\AsideMenu;
use RedSky\Html\Components\Navigation\MenuItem\MenuItem;

/**
 * Example 02 - AsideMenu
 *
 * Demonstrates how to dynamically build an AsideMenu
 * from a nested array using a recursive function.
 */

/**
 * Builds MenuItem objects from an array definition.
 *
 * Supports menu, link and action items at any nesting level,
 * including optional icons.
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

                if (!empty($item['items'])) {
                    foreach (buildMenuItems($item['items']) as $child) {
                        $menuItem->addItem($child);
                    }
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

        // Apply optional icon to any menu item type.
        if (!empty($item['icon'])) {
            $menuItem->icon($item['icon']);
        }

        $menuItems[] = $menuItem;
    }

    return $menuItems;
}


// --------------------------------------------------
// 1. Define menu options
// --------------------------------------------------

$items = [

    [
        'type' => 'link',
        'label' => 'Dashboard',
        'href' => '/dashboard',
    ],

    [
        'type' => 'menu',
        'label' => 'Customers',
        'icon' => 'users',
        'items' => [

            [
                'type' => 'link',
                'label' => 'Rental Customers',
                'icon' => 'user',
                'href' => '/customers/rentals',
            ],

            [
                'type' => 'link',
                'label' => 'Customer Types',
                'href' => '/customers/types',
            ],

            [
                'type' => 'menu',
                'label' => 'Customer Reports',
                'items' => [

                    [
                        'type' => 'link',
                        'label' => 'Monthly Report',
                        'href' => '/customers/reports/monthly',
                    ],

                    [
                        'type' => 'action',
                        'label' => 'Export Report',
                        'icon' => 'download',
                        'onClick' => 'exportCustomerReport',
                    ],

                ],
            ],

            [
                'type' => 'action',
                'label' => 'Refresh Customers',
                'onClick' => 'refreshCustomers',
            ],

        ],
    ],

    [
        'type' => 'menu',
        'label' => 'Administration',
        'icon' => 'settings',
        'items' => [

            [
                'type' => 'menu',
                'label' => 'Users',
                'icon' => 'users',
                'items' => [

                    [
                        'type' => 'link',
                        'label' => 'User List',
                        'href' => '/admin/users',
                    ],

                    [
                        'type' => 'action',
                        'label' => 'Create User',
                        'onClick' => 'createUser',
                    ],

                ],
            ],

            [
                'type' => 'link',
                'label' => 'Roles',
                'href' => '/admin/roles',
            ],

        ],
    ],

    [
        'type' => 'action',
        'label' => 'Settings',
        'icon' => 'settings',
        'onClick' => 'openSettings',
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
