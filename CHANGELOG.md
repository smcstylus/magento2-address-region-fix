# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.1] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.0.0] - 2026-11-12

### Added

- First public release, under the MIT licence: keeps Magento's customer address form working on
  2.4.6 – 2.4.7 when a save fails for a country without a list of regions, where Magento read the
  missing region field unguarded and showed an error page instead of the form. The missing field
  is added as empty, as Magento 2.4.8 does, and the module steps aside where Magento already has
  the fix. Needs SMCstylus Main Core 1.27.0 or later.
