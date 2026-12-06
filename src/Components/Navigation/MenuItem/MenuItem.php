<?php
declare(strict_types=1);

namespace RedSky\Html\Components\Navigation\MenuItem;

use InvalidArgumentException;
use RedSky\Html\Components\HtmlComponent;
use RedSky\Html\Components\Navigation\Menu\Menu;

/**
 * Represents an HTML menu item component.
 *
 * Supports traditional Menu usage and fluent AsideMenu
 * definitions with nested menu, link and action items.
 *
 * @package RedSky\Html\Components\Navigation\MenuItem
 */
class MenuItem extends HtmlComponent
{
    /**
     * Supported item types.
     */
    public const TYPE_MENU = 'menu';
    public const TYPE_LINK = 'link';
    public const TYPE_ACTION = 'action';

    /**
     * Navigation target.
     *
     * @var string|null
     */
    protected ?string $navigation = null;

    /**
     * JavaScript action.
     *
     * @var string|null
     */
    protected ?string $clickScript = null;

    /**
     * Keyboard shortcut.
     *
     * @var string|null
     */
    protected ?string $shortcut = null;

    /**
     * AsideMenu item type.
     *
     * Null represents a traditional MenuItem.
     *
     * @var string|null
     */
    protected ?string $itemType = null;

    /**
     * Plain text label.
     *
     * @var string|null
     */
    protected ?string $label = null;

    /**
     * Nested fluent menu items.
     *
     * @var array<int, MenuItem>
     */
    protected array $items = [];

    /**
     * Optional icon name.
     */
    protected ?string $icon = null;

    /**
     * Creates a new menu item.
     *
     * @param string|null $text
     */

    public function __construct(?string $text = null)
    {
        parent::__construct('li');

        $this->class('menu-item');

        if ($text !== null) {
            $this->text($text);
        }
    }


    /**
     * Creates a submenu item.
     *
     * @param string $label
     *
     * @return static
     */
    public static function menu(string $label): static
    {
        $item = new static($label);

        $item->itemType = self::TYPE_MENU;

        return $item;
    }


    /**
     * Creates a navigation link item.
     *
     * @param string $label
     *
     * @return static
     */
    public static function link(string $label): static
    {
        $item = new static($label);

        $item->itemType = self::TYPE_LINK;

        return $item;
    }


    /**
     * Creates a JavaScript action item.
     *
     * @param string $label
     *
     * @return static
     */
    public static function action(string $label): static
    {
        $item = new static($label);

        $item->itemType = self::TYPE_ACTION;

        return $item;
    }


    /**
     * Sets menu item text.
     *
     * @param string $text
     *
     * @return static
     */
    public function text(string $text): static
    {
        $this->label = $text;

        $this->setContent($text);

        return $this;
    }


    /**
     * Returns the item label.
     *
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }


    /**
     * Returns the item type.
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->itemType;
    }


    /**
     * Sets navigation target.
     *
     * @param string $href
     *
     * @return static
     */
    public function href(string $href): static
    {
        $this->navigation = $href;
        $this->clickScript = null;

        if ($this->itemType === null) {
            $this->itemType = self::TYPE_LINK;
        }

        return $this;
    }


    /**
     * Alias of href().
     *
     * @param string $url
     *
     * @return static
     */
    public function url(string $url): static
    {
        return $this->href($url);
    }


    /**
     * Alias of href().
     *
     * @param string $uri
     *
     * @return static
     */
    public function uri(string $uri): static
    {
        return $this->href($uri);
    }


    /**
     * Sets JavaScript action.
     *
     * @param string $script
     *
     * @return static
     */
    public function onClick(string $script): static
    {
        $this->clickScript = $script;
        $this->navigation = null;

        if ($this->itemType === null) {
            $this->itemType = self::TYPE_ACTION;
        }

        return $this;
    }


    /**
     * Adds a nested fluent menu item.
     *
     * Only menu-type items can contain nested items.
     *
     * @param MenuItem $item
     *
     * @return static
     */
    public function addItem(MenuItem $item): static
    {
        if ($this->itemType !== self::TYPE_MENU) {
            throw new InvalidArgumentException(
                'Only menu-type items can contain nested items.'
            );
        }

        if ($item === $this) {
            throw new InvalidArgumentException(
                'A menu item cannot contain itself.'
            );
        }

        $this->items[] = $item;

        return $this;
    }


    /**
     * Adds multiple nested fluent menu items.
     *
     * @param array<int, MenuItem> $items
     *
     * @return static
     */
    public function addItems(array $items): static
    {
        foreach ($items as $item) {
            if (!$item instanceof MenuItem) {
                throw new InvalidArgumentException(
                    'Every nested item must be an instance of MenuItem.'
                );
            }

            $this->addItem($item);
        }

        return $this;
    }


    /**
     * Returns nested fluent menu items.
     *
     * @return array<int, MenuItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }


    /**
     * Determines whether this item has fluent children.
     *
     * @return bool
     */
    public function hasItems(): bool
    {
        return $this->items !== [];
    }


    /**
     * Adds a traditional Menu submenu.
     *
     * Preserves compatibility with existing Menu components.
     *
     * @param Menu $menu
     *
     * @return static
     */
    public function addSubmenu(Menu $menu): static
    {
        $this->class('menu-item has-submenu');

        $this->addAttribute('tabindex', '0');

        $this->aria('haspopup', 'true');

        $this->aria('expanded', 'false');

        return $this->addChild($menu);
    }


    /**
     * Determines whether this item contains a submenu.
     *
     * @return bool
     */
    public function hasSubmenu(): bool
    {
        if ($this->hasItems()) {
            return true;
        }

        foreach ($this->children() as $child) {
            if ($child instanceof Menu) {
                return true;
            }
        }

        return false;
    }


    /**
     * Sets keyboard shortcut.
     *
     * @param string $shortcut
     *
     * @return static
     */
    public function shortcut(string $shortcut): static
    {
        $this->shortcut = $shortcut;

        return $this;
    }


    /**
     * Gets navigation target.
     *
     * @return string|null
     */
    public function getNavigation(): ?string
    {
        return $this->navigation;
    }


    /**
     * Gets click action.
     *
     * @return string|null
     */
    public function getClickScript(): ?string
    {
        return $this->clickScript;
    }


    /**
     * Renders menu item.
     *
     * Keeps the existing MenuItem rendering behavior.
     *
     * @return string
     */
    public function render(): string
    {
        if ($this->navigation !== null) {
            $this->addAttribute(
                'data-menu-href',
                $this->navigation
            );
        } else {
            $this->removeAttribute('data-menu-href');
        }

        if ($this->clickScript !== null) {
            $this->addAttribute(
                'data-menu-onclick',
                $this->clickScript
            );
        } else {
            $this->removeAttribute('data-menu-onclick');
        }

        return parent::render();
    }


    /**
     * Adds shortcut after children.
     *
     * @return string
     */
    protected function renderChildren(): string
    {
        $html = parent::renderChildren();

        if ($this->shortcut === null) {
            return $html;
        }

        return $html . sprintf(
            '<span class="menu-item-shortcut">%s</span>',
            htmlspecialchars(
                $this->shortcut,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            )
        );
    }

    /**
     * Sets the menu item's icon.
     */
    public function icon(string $name): static
    {
        $this->icon = trim($name) !== '' ? trim($name) : null;

        return $this;
    }

    /**
     * Returns the menu item's icon name.
     */
    public function getIcon(): ?string
    {
        return $this->icon;
    }
    
}
