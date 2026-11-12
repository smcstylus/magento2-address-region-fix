<?php
/**
 * SMCstylus_AddressRegionFix – Posted region guard.
 *
 * When a customer saves an address and the save fails, Magento keeps the
 * posted form in the session and shows the form again. Magento 2.4.6 – 2.4.7
 * read `$postedData['region']` from it unguarded in
 * `Customer\Block\Address\Edit::_prepareLayout()`. The field is not posted for
 * a country with no list of regions where the region is optional (the region
 * updater disables the input), so the warning becomes an exception and the
 * customer gets an error page instead of the form. Magento 2.4.8 reads it with
 * `?? null`; this plugin gives older versions the same result by adding the
 * missing key, as null, before the block reads it. A region the customer typed
 * is left as it is.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-address-region-fix
 */

declare(strict_types=1);

namespace SMCstylus\AddressRegionFix\Plugin;

use Magento\Customer\Block\Address\Edit;
use Magento\Customer\Model\Session;
use Magento\Framework\View\LayoutInterface;

class KeepPostedRegion
{
    /** The unguarded read of Magento 2.4.6 – 2.4.7. */
    private const UNGUARDED_READ = "'region' => \$postedData['region'],";

    /**
     * @var bool|null Whether Magento still reads the region unguarded; null until checked.
     */
    private static ?bool $needed = null;

    /** @var Session */
    private Session $customerSession;

    /**
     * @param Session $customerSession
     */
    public function __construct(Session $customerSession)
    {
        $this->customerSession = $customerSession;
    }

    /**
     * Adds the region key, as null, to posted form data that lacks it.
     *
     * @param Edit $subject
     * @param LayoutInterface $layout
     * @return null
     */
    public function beforeSetLayout(Edit $subject, LayoutInterface $layout)
    {
        if (!self::isNeeded()) {
            return null;
        }
        $posted = $this->customerSession->getAddressFormData();
        if (is_array($posted) && !array_key_exists('region', $posted)) {
            $posted['region'] = null;
            $this->customerSession->setAddressFormData($posted);
        }

        return null;
    }

    /**
     * Whether Magento's Edit block still reads the posted region unguarded;
     * false on 2.4.8 and later, or where a local patch already guards it.
     *
     * @return bool
     */
    public static function isNeeded(): bool
    {
        if (self::$needed === null) {
            $file = (string)(new \ReflectionClass(Edit::class))->getFileName();
            $source = $file !== '' ? (string)@file_get_contents($file) : '';
            self::$needed = str_contains($source, self::UNGUARDED_READ);
        }

        return self::$needed;
    }
}
