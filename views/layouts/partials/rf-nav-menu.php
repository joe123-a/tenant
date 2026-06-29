<?php

use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var array $menuItems
 * @var string $menuClass AdminMenu::class or PortalMenu::class
 */
?>

<?php foreach ($menuItems as $item): ?>
    <?php if ($item['type'] === 'section'): ?>
        <p class="rf-nav-label"><?= Html::encode($item['title']) ?></p>
    <?php elseif ($item['type'] === 'dropdown'): ?>
        <?php
        $dropdownOpen = $menuClass::isDropdownActive($item);
        $dropdownId = 'rf-nav-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($item['label']));
        ?>
        <div class="rf-nav-group <?= $dropdownOpen ? 'open is-active' : '' ?>" data-nav-group>
            <button type="button"
                    class="rf-nav-link rf-nav-toggle"
                    aria-expanded="<?= $dropdownOpen ? 'true' : 'false' ?>"
                    aria-controls="<?= $dropdownId ?>"
                    data-nav-toggle>
                <i class="typcn <?= Html::encode($item['icon']) ?>"></i>
                <span class="flex-grow-1 text-start"><?= Html::encode($item['label']) ?></span>
                <i class="typcn typcn-chevron-down rf-nav-chevron"></i>
            </button>
            <div class="rf-nav-children" id="<?= $dropdownId ?>">
                <div class="rf-nav-tree">
                    <?php foreach ($item['children'] as $child): ?>
                        <?php $childActive = $menuClass::isLinkActive($child); ?>
                        <a class="rf-nav-sublink <?= $childActive ? 'active' : '' ?>"
                           href="<?= Url::to($child['url']) ?>"
                           data-nav-link
                           data-label="<?= Html::encode(strtolower($child['label'])) ?>">
                            <span class="rf-nav-line"></span>
                            <span class="rf-nav-dot"></span>
                            <span><?= Html::encode($child['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php $linkActive = $menuClass::isLinkActive($item); ?>
        <a class="rf-nav-link <?= $linkActive ? 'active' : '' ?>"
           href="<?= Url::to($item['url']) ?>"
           data-nav-link
           data-label="<?= Html::encode(strtolower($item['label'])) ?>">
            <i class="typcn <?= Html::encode($item['icon']) ?>"></i>
            <span><?= Html::encode($item['label']) ?></span>
        </a>
    <?php endif; ?>
<?php endforeach; ?>
