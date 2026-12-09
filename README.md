<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Address Region Fix

**Keeps Magento's customer address form working on 2.4.6 – 2.4.7 when a save fails for a country without a list of regions.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)

[Why](#why) · [What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Uninstall](#uninstall)

<br>

<a href="media/readme/admin-about.png"><img src="media/readme/admin-about.png" alt="The About page of the module in the Magento admin: the guard is active on this store, what the module does and how to set it up" width="900"></a>

<sub>SMCstylus Tools, Address Region Fix, About: whether this store needs the guard, what it does and the three setup steps.</sub>

</div>

---

## Why

When a customer saves an address in the account and the save fails (a required field left
empty, a value Magento rejects), Magento keeps the posted form in the session and shows the
form again with the error. Magento 2.4.6 – 2.4.7 read the posted `region` field there without
a check.

For a country without a list of regions where the region is optional, the browser disables the
region input, so the field is not posted at all:

```
main.CRITICAL: Exception: Warning: Undefined array key "region"
in vendor/magento/module-customer/Block/Address/Edit.php on line 128
```

The customer gets an error page instead of the form and the error message. Countries with a
list of regions always post the field and are not affected. Magento fixed it in 2.4.8.

## What it does

<table>
<tr>
<td width="33%" valign="top">

### 📍 Form shown again
A plugin adds the missing `region` field, as empty, before the address form block reads the
posted data: the same result as Magento 2.4.8 (`?? null`).

</td>
<td width="33%" valign="top">

### ✍️ Typed region kept
A region the customer typed is left as it is; nothing else in the posted data changes.

</td>
<td width="33%" valign="top">

### 🚪 Steps aside
Where Magento already guards the read (2.4.8 and later, or a local patch), the plugin changes
nothing.

</td>
</tr>
<tr>
<td valign="top">

### 🧩 No rewrite
No class preference and no Magento file changed: it survives composer updates and sits next to
other modules.

</td>
<td valign="top">

### 🔎 Status in the admin
**SMCstylus Tools → Address Region Fix → About** shows whether this store needs the guard.

</td>
<td valign="top">

### ⚙️ Nothing to set
No settings, no database tables.

</td>
</tr>
</table>

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 – 2.4.7 (on 2.4.8 and later it is not needed and
  steps aside)
- PHP 8.1 – 8.2
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.27.0 or later

## Install

**Prerequisites:** a Magento 2.4.6 – 2.4.7 store with Composer, and
[SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.27.0 or later
(Composer installs it as a dependency).

```bash
composer require smcstylus/module-address-region-fix
bin/magento module:enable SMCstylus_AddressRegionFix
bin/magento setup:upgrade
bin/magento setup:di:compile   # production mode
bin/magento cache:flush
```

<details>
<summary>Without Composer</summary>

Copy the module to `app/code/SMCstylus/AddressRegionFix` (and SMCstylus_MainCore to
`app/code/SMCstylus/MainCore` if it is not there yet), then run the four `bin/magento` commands
above.

</details>

**First run:** nothing to configure. Open **SMCstylus Tools → Address Region Fix → About**: it
says *Guard active* on 2.4.6 – 2.4.7 and *Not needed* where Magento already has the fix.

**Check:** in a customer account, add an address for a country without a list of regions and
leave a required field empty with the browser checks bypassed. The form comes back with the
error message and `var/log/exception.log` gets no new `Edit.php` lines.

**Update:** `composer update smcstylus/module-address-region-fix`, then `setup:upgrade`,
`setup:di:compile` (production mode) and `cache:flush`.

## Uninstall

The module has no settings, tables or files of its own, so nothing is left behind.

```bash
bin/magento module:disable SMCstylus_AddressRegionFix
composer remove smcstylus/module-address-region-fix
bin/magento setup:upgrade
bin/magento setup:di:compile   # production mode
bin/magento cache:flush
```

## Where things are

- Admin: **SMCstylus Tools → Address Region Fix → Help / About**
- Plugin: `Plugin/KeepPostedRegion.php`, on `Magento\Customer\Block\Address\Edit` (storefront only)

## Links

- Repository: <https://github.com/smcstylus/magento2-address-region-fix>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-address-region-fix/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-address-region-fix>

## License

MIT. See [LICENSE](LICENSE).

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
