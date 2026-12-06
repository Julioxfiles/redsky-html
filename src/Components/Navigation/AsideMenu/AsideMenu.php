<?php
declare(strict_types=1);

namespace RedSky\Html\Components\Navigation\AsideMenu;

use InvalidArgumentException;
use RedSky\Html\Components\HtmlComponent;
use RedSky\Html\Components\Layout\Aside\Aside;
use RedSky\Html\Components\Navigation\MenuItem\MenuItem;
use RedSky\Html\Components\Graphics\Icon\Icon;

/**
 * Represents a hierarchical sidebar navigation menu.
 *
 * Supports nested menus, navigation links and JavaScript actions.
 * Menu definitions are provided exclusively through MenuItem objects.
 *
 * @package RedSky\Html\Components\Navigation\AsideMenu
 */
class AsideMenu extends Aside
{
    /**
     * Root menu items.
     *
     * @var array<int, MenuItem>
     */
    protected array $items = [];

    protected string $navigationLabel = 'Main navigation';

    /**
     * @var array<int, string>
     */
    protected array $activePath = [];

    protected string $instanceId;

    protected static int $instanceSequence = 0;

    /**
     * Creates a new sidebar menu.
     */
    public function __construct()
    {
        parent::__construct();

        $this->instanceId = 'aside-menu-' . (++self::$instanceSequence);

        $this->id($this->instanceId);
        $this->addClass('aside-menu');

        $this->addAttribute(
            'data-redsky-component',
            'aside-menu'
        );
    }

    /**
     * Adds a menu item.
     */
    public function addItem(MenuItem $item): static
    {
        $this->items[] = $item;

        return $this;
    }

    /**
     * Adds multiple menu items.
     *
     * @param array<int, MenuItem> $items
     */
    public function addItems(array $items): static
    {
        foreach ($items as $item) {
            if (!$item instanceof MenuItem) {
                throw new InvalidArgumentException(
                    'Every item must be an instance of MenuItem.'
                );
            }

            $this->addItem($item);
        }

        return $this;
    }

    /**
     * Removes all root menu items.
     */
    public function clearItems(): static
    {
        $this->items = [];

        return $this;
    }

    /**
     * Returns root menu items.
     *
     * @return array<int, MenuItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Sets the accessible navigation label.
     */
    public function navigationLabel(string $label): static
    {
        $label = trim($label);

        if ($label === '') {
            throw new InvalidArgumentException(
                'Navigation label cannot be empty.'
            );
        }

        $this->navigationLabel = $label;

        return $this;
    }

    /**
     * Sets the active navigation path.
     *
     * @param array<int, string> $path
     */
    public function activePath(array $path): static
    {
        foreach ($path as $label) {
            if (!is_string($label) || trim($label) === '') {
                throw new InvalidArgumentException(
                    'Every active path label must be a non-empty string.'
                );
            }
        }

        $this->activePath = array_values(
            array_map('trim', $path)
        );

        return $this;
    }

    /**
     * Returns the active navigation path.
     *
     * @return array<int, string>
     */
    public function getActivePath(): array
    {
        return $this->activePath;
    }

    /**
     * Builds a menu level recursively.
     *
     * @param array<int, MenuItem> $items
     * @param array<int, string> $parentLabels
     * @param array<int, int> $parentIndexPath
     * @param array<int, int> $ancestors
     */
    protected function buildMenu(
        array $items,
        int $level,
        array $parentLabels = [],
        array $parentIndexPath = [],
        array $ancestors = []
    ): HtmlComponent {
        $menu = new HtmlComponent('ul');

        $menu->addClass(
            $level === 1
                ? 'aside-menu-list'
                : 'aside-menu-submenu'
        );

        $menu->addAttribute(
            'data-menu-level',
            (string) $level
        );

        foreach ($items as $index => $item) {
            if (!$item instanceof MenuItem) {
                throw new InvalidArgumentException(
                    'Every menu item must be an instance of MenuItem.'
                );
            }

            $objectId = spl_object_id($item);

            if (in_array($objectId, $ancestors, true)) {
                throw new InvalidArgumentException(
                    'Circular menu references are not allowed.'
                );
            }

            $this->buildMenuItem(
                $menu,
                $item,
                $level,
                $parentLabels,
                [...$parentIndexPath, $index + 1],
                [...$ancestors, $objectId]
            );
        }

        return $menu;
    }

    /**
     * Builds an individual menu item.
     *
     * @param array<int, string> $parentLabels
     * @param array<int, int> $indexPath
     * @param array<int, int> $ancestors
     */
    protected function buildMenuItem(
        HtmlComponent $menu,
        MenuItem $source,
        int $level,
        array $parentLabels,
        array $indexPath,
        array $ancestors
    ): void {
        $label = $source->getLabel();
        $type = $source->getType();

        if (!is_string($label) || trim($label) === '') {
            throw new InvalidArgumentException(
                'Every menu item requires a non-empty label.'
            );
        }

        if (!in_array($type, ['menu', 'link', 'action'], true)) {
            throw new InvalidArgumentException(
                'Every menu item requires a valid item type.'
            );
        }

        $label = trim($label);

        $currentPath = [...$parentLabels, $label];

        $isActive = $this->isActivePath($currentPath);

        $containsActiveItem =
            $this->isActivePathPrefix($currentPath);

        $item = new HtmlComponent('li');

        $item->addClass('aside-menu-item');

        $this->copyItemAttributes($source, $item);

        if ($isActive) {
            $item->addClass('active');
        }

        if ($containsActiveItem) {
            $item->addClass('active-ancestor');
        }

        $item->addAttribute('data-menu-type', $type);

        switch ($type) {
            case 'menu':
                $this->buildSubmenu(
                    $item,
                    $source,
                    $level,
                    $currentPath,
                    $indexPath,
                    $isActive || $containsActiveItem,
                    $ancestors
                );
                break;

            case 'link':
                $this->buildLink(
                    $item,
                    $source,
                    $label,
                    $isActive
                );
                break;

            case 'action':
                $this->buildAction(
                    $item,
                    $source,
                    $label
                );
                break;
        }

        $menu->addChild($item);
    }

    /**
     * Builds an expandable submenu.
     *
     * @param array<int, string> $currentPath
     * @param array<int, int> $indexPath
     * @param array<int, int> $ancestors
     */
    protected function buildSubmenu(
        HtmlComponent $item,
        MenuItem $source,
        int $level,
        array $currentPath,
        array $indexPath,
        bool $expanded,
        array $ancestors
    ): void {
        $children = $source->getItems();

        if ($children === []) {
            throw new InvalidArgumentException(
                'Submenu items must contain at least one child.'
            );
        }

        if (
            $source->getNavigation() !== null ||
            $source->getClickScript() !== null
        ) {
            throw new InvalidArgumentException(
                'A menu-type item cannot have a URL or action.'
            );
        }

        $submenuId = $this->instanceId .
            '-submenu-' .
            implode('-', $indexPath);

        $item->addClass('has-submenu');

        $item->addAttribute('data-has-submenu', 'true');

        $toggle = new HtmlComponent('button');

        $toggle->addClass('aside-menu-toggle');
        $toggle->addAttribute('type', 'button');

        $toggle->addAttribute(
            'aria-expanded',
            $expanded ? 'true' : 'false'
        );

        $toggle->addAttribute('aria-controls', $submenuId);
        $toggle->addAttribute('data-aside-menu-toggle', 'true');

        $toggle->html(
            $this->renderItemIcon($source) .
            $this->escape($source->getLabel())
        );

        $item->addChild($toggle);

        $submenu = $this->buildMenu(
            $children,
            $level + 1,
            $currentPath,
            $indexPath,
            $ancestors
        );

        $submenu->id($submenuId);

        if (!$expanded) {
            $submenu->hidden();
        }

        $item->addChild($submenu);
    }

    /**
     * Builds a navigation link.
     */
    protected function buildLink(
        HtmlComponent $item,
        MenuItem $source,
        string $label,
        bool $active
    ): void {
        $href = $source->getNavigation();

        if (
            !is_string($href) ||
            trim($href) === '' ||
            preg_match('/[\x00-\x20]/', $href)
        ) {
            throw new InvalidArgumentException(
                'Menu links require a valid non-empty URL.'
            );
        }

        if ($source->getClickScript() !== null) {
            throw new InvalidArgumentException(
                'A link-type item cannot have a JavaScript action.'
            );
        }

        $href = trim($href);

        $scheme = parse_url($href, PHP_URL_SCHEME);

        if (
            $scheme !== null &&
            $scheme !== false &&
            !in_array(
                strtolower($scheme),
                ['http', 'https', 'mailto', 'tel'],
                true
            )
        ) {
            throw new InvalidArgumentException(
                'Unsupported URL scheme in menu link.'
            );
        }

        if (str_starts_with($href, '//')) {
            throw new InvalidArgumentException(
                'Protocol-relative URLs are not supported.'
            );
        }

        $link = new HtmlComponent('a');

        $link->addClass('aside-menu-link');
        $link->addAttribute('href', $href);

        if ($active) {
            $link->aria('current', 'page');
        }

        $link->html(
            $this->renderItemIcon($source) .
            $this->escape($label)
        );

        $item->addChild($link);
    }

    /**
     * Builds a JavaScript action button.
     */
    protected function buildAction(
        HtmlComponent $item,
        MenuItem $source,
        string $label
    ): void {
        $action = $source->getClickScript();

        if (
            !is_string($action) ||
            !preg_match(
                '/^[a-zA-Z][a-zA-Z0-9_.:-]*$/',
                $action
            )
        ) {
            throw new InvalidArgumentException(
                'Menu action must be a valid action identifier.'
            );
        }

        if ($source->getNavigation() !== null) {
            throw new InvalidArgumentException(
                'An action-type item cannot have a navigation URL.'
            );
        }

        $button = new HtmlComponent('button');

        $button->addClass('aside-menu-action');
        $button->addAttribute('type', 'button');

        $button->addAttribute(
            'data-menu-action',
            $action
        );

        $button->html(
            $this->renderItemIcon($source) .
            $this->escape($label)
        );

        $item->addChild($button);
    }

    /**
     * Copies MenuItem attributes to its rendered list item.
     */
    protected function copyItemAttributes(
        MenuItem $source,
        HtmlComponent $target
    ): void {
        foreach ($source->attributes() as $name => $value) {
            if ($name === 'class') {
                if (is_string($value) && trim($value) !== '') {
                    $target->addClass($value);
                }

                continue;
            }

            $target->addAttribute($name, $value);
        }
    }

    /**
     * Checks whether a path is the active path.
     *
     * @param array<int, string> $path
     */
    protected function isActivePath(array $path): bool
    {
        return $this->activePath !== [] &&
            $path === $this->activePath;
    }

    /**
     * Checks whether a path is an ancestor of the active path.
     *
     * @param array<int, string> $path
     */
    protected function isActivePathPrefix(array $path): bool
    {
        if (
            $this->activePath === [] ||
            count($path) >= count($this->activePath)
        ) {
            return false;
        }

        return array_slice(
            $this->activePath,
            0,
            count($path)
        ) === $path;
    }

    /**
     * Escapes text for HTML output.
     */
    protected function escape(string $value): string
    {
        return htmlspecialchars(
            $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    /**
     * Renders the complete sidebar navigation.
     */
    public function render(): string
    {
        $navigation = new HtmlComponent('nav');

        $navigation->addClass('aside-menu-navigation');

        $navigation->aria(
            'label',
            $this->navigationLabel
        );

        $navigation->addChild(
            $this->buildMenu($this->items, 1)
        );

        $attributes = $this->renderAttributes();

        if ($attributes !== '') {
            $attributes = ' ' . $attributes;
        }

        return sprintf(
            '<aside%s>%s%s%s</aside>',
            $attributes,
            $navigation->render(),
            $this->renderContent(),
            $this->renderChildren()
        );
    }

    /**
     * Renders an optional menu item icon.
     *
     * @param MenuItem $item
     *
     * @return string
     */
    private function renderItemIcon(MenuItem $item): string
    {
        $name = $item->getIcon();

        if ($name === null) {
            return '';
        }

        $icon = new Icon($name);

        $icon->size(18);

        return sprintf(
            '<span class="aside-menu-icon">%s</span>',
            $icon->render()
        );
    }

}
