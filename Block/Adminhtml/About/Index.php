<?php
/**
 * SMCstylus_AddressRegionFix – About page block.
 *
 * What the fix does, whether this store needs it, and how to set it up.
 * Everything else comes from SMCstylus_MainCore.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-address-region-fix
 */

declare(strict_types=1);

namespace SMCstylus\AddressRegionFix\Block\Adminhtml\About;

use SMCstylus\AddressRegionFix\Plugin\KeepPostedRegion;
use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_AddressRegionFix';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-map-pin-line';
    }

    /**
     * @inheritdoc
     */
    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcaddressregionfix/help/index');
    }

    /**
     * @inheritdoc
     */
    public function getCapabilityGroups(): array
    {
        return [
            [
                'label' => (string)__('On this store'),
                'items' => [
                    KeepPostedRegion::isNeeded()
                        ? ['icon' => 'ri-shield-check-line', 'title' => (string)__('Guard active'), 'text' => (string)__('Magento reads the posted region without a fallback here, so the module keeps the address form from failing.')]
                        : ['icon' => 'ri-checkbox-circle-line', 'title' => (string)__('Not needed'), 'text' => (string)__('Magento already reads the posted region with a fallback (2.4.8 or later, or a local patch), so the module steps aside.')],
                ],
            ],
            [
                'label' => (string)__('What it does'),
                'items' => [
                    ['icon' => 'ri-map-pin-line', 'title' => (string)__('Form shown again'), 'text' => (string)__('When an address save fails for a country without a list of regions, Magento 2.4.6 – 2.4.7 showed an error page instead of the form. The module adds the missing region field as empty, as Magento 2.4.8 does.')],
                    ['icon' => 'ri-edit-line', 'title' => (string)__('Typed region kept'), 'text' => (string)__('A region the customer typed is left as it is; only a missing field is added.')],
                    ['icon' => 'ri-door-open-line', 'title' => (string)__('Steps aside'), 'text' => (string)__('Where Magento already has the fallback, the plugin changes nothing.')],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Install'),
                'text' => (string)__('Run setup:upgrade, then setup:di:compile in production mode. Nothing to configure.'),
            ],
            [
                'title' => (string)__('Check'),
                'text' => (string)__('In the customer account, save an address for a country without a list of regions with a required field left empty: the form comes back with the error message, not an error page.'),
            ],
            [
                'title' => (string)__('After an upgrade to 2.4.8'),
                'text' => (string)__('The module steps aside on its own; you can keep it or remove it.'),
            ],
        ];
    }
}
