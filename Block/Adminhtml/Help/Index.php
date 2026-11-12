<?php
/**
 * SMCstylus_AddressRegionFix – Help page block.
 *
 * The manual. Content only: the shared template in SMCstylus_MainCore
 * turns these sections into the page.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-address-region-fix
 */

declare(strict_types=1);

namespace SMCstylus\AddressRegionFix\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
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
    public function getConfigUrl(): ?string
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcaddressregionfix/about/index');
    }

    /**
     * @inheritdoc
     */
    public function getDocSections(): array
    {
        return [
            [
                'id' => 'problem',
                'title' => (string)__('The problem'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('When a customer saves an address in the account and the save fails (a required field left empty, a value Magento rejects), Magento keeps the posted form in the session and shows the form again with the error. Magento 2.4.6 and 2.4.7 read the posted `region` field there without a check, in `Magento\Customer\Block\Address\Edit`.')],
                    ['type' => 'p', 'text' => (string)__('For a country without a list of regions where the region is optional, the region input is disabled in the browser and is not posted at all. PHP raises `Undefined array key "region"`, Magento turns it into an exception and the customer gets an error page instead of the form.')],
                    ['type' => 'ul', 'items' => [
                        (string)__('Only the failed save is affected: a valid address saves normally.'),
                        (string)__('Countries with a list of regions (Romania, France, Germany, Italy...) always post the field and are not affected.'),
                        (string)__('`var/log/exception.log` collects `Undefined array key "region"` from `Block/Address/Edit.php` line 128.'),
                    ]],
                ],
            ],
            [
                'id' => 'how-it-works',
                'title' => (string)__('How the fix works'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('A plugin runs before the address form block reads the posted data. When the `region` field is missing, it adds it as empty, which is what Magento 2.4.8 does (`?? null`). A region the customer typed is left as it is, and nothing else in the posted data changes.')],
                    ['type' => 'note', 'text' => (string)__('The class is not replaced and no Magento file is changed, so the fix survives composer updates and works next to other modules that extend the address form.')],
                ],
            ],
            [
                'id' => 'steps-aside',
                'title' => (string)__('When it does nothing'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Once per request the plugin checks the source of Magento\'s address form block. When it no longer reads the region unguarded (Magento 2.4.8 and later, or a local patch with the same fallback), the plugin changes nothing. The About page shows which case applies to this store.')],
                ],
            ],
            [
                'id' => 'install',
                'title' => (string)__('Install and check'),
                'blocks' => [
                    ['type' => 'code', 'text' => "php bin/magento module:enable SMCstylus_AddressRegionFix\nphp bin/magento setup:upgrade\nphp bin/magento setup:di:compile   # production mode\nphp bin/magento cache:flush"],
                    ['type' => 'p', 'text' => (string)__('Then, in a customer account, add an address for a country without a list of regions (for example the United Kingdom, when it is allowed) and leave a required field empty with the browser checks bypassed. The form comes back with the error message and no new `Edit.php` line appears in `var/log/exception.log`.')],
                ],
            ],
            [
                'id' => 'trouble',
                'title' => (string)__('Troubleshooting'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Symptom'), (string)__('Cause and fix')], 'rows' => [
                        [(string)__('The error is still logged after installing'), (string)__('In production mode the plugin list is compiled: run setup:di:compile and flush the cache.')],
                        [(string)__('About says "Not needed" but the error is logged'), (string)__('Another file raises it. Read the file and line in the log: the module covers the customer address form only.')],
                    ]],
                ],
            ],
        ];
    }
}
