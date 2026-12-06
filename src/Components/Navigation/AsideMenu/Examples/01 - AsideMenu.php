<?php
declare(strict_types=1);

use RedSky\Html\Components\Navigation\AsideMenu\AsideMenu;
use RedSky\Html\Components\Navigation\MenuItem\MenuItem;

/**
 * Example 01 - AsideMenu
 *
 * Demonstrates how to build a multi-level sidebar menu
 * using the fluent PHP API.
 */

// Create the sidebar menu.
$asideMenu = new AsideMenu();

// Define the menu structure.
$asideMenu
    // First level: Link
    ->addItem(
        MenuItem::link('Dashboard')
            ->href('/dashboard')
    )

    // First level: Menu
    ->addItem(
        MenuItem::menu('Customers')
            ->icon('save')
            // Second level: Link
            ->addItem(
                MenuItem::link('Rental Customers')
                    ->href('/customers/rentals')
            )

            // Second level: Link
            ->addItem(
                MenuItem::link('Customer Types')
                    ->href('/customers/types')
            )

            // Second level: Menu
            ->addItem(
                MenuItem::menu('Customer Reports')

                    // Third level: Link
                    ->addItem(
                        MenuItem::link('Monthly Report')
                            ->href('/customers/reports/monthly')
                    )

                    // Third level: Action
                    ->addItem(
                        MenuItem::action('Export Report')
                            ->onClick('exportCustomerReport')
                    )
            )

            // Second level: Action
            ->addItem(
                MenuItem::action('Refresh Customers')
                    ->onClick('refreshCustomers')
            )
    )

    // First level: Menu
    ->addItem(
        MenuItem::menu('Administration')

            // Second level: Menu
            ->addItem(
                MenuItem::menu('Users')

                    // Third level: Link
                    ->addItem(
                        MenuItem::link('User List')
                            ->href('/admin/users')
                    )

                    // Third level: Action
                    ->addItem(
                        MenuItem::action('Create User')
                            ->onClick('createUser')
                    )
            )

            // Second level: Link
            ->addItem(
                MenuItem::link('Roles')
                    ->href('/admin/roles')
            )
    )

    // First level: Action
    ->addItem(
        MenuItem::action('Settings')
            ->icon('settings')
            ->onClick('openSettings')
    );

// Set the active option.
// Its parent menus will be expanded automatically.
$asideMenu->activePath([
    'Customers',
    'Customer Reports',
    'Monthly Report'
]);

?>

<!-- Render the sidebar -->
<?= $asideMenu->render() ?>
