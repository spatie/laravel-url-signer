# Changelog

All notable changes to `laravel-url-signer` will be documented in this file.

## 3.3.1 - 2026-12-16

### What's Changed

* Document the existing `UrlSigner::sign()` and `UrlSigner::validate()` facade methods so PHPStan and IDEs recognize their signatures, including the default expiration and custom signature key. By @helmipradita in https://github.com/spatie/laravel-url-signer/pull/67, fixing https://github.com/spatie/laravel-url-signer/issues/66 reported by @dragermrb.

This patch changes PHPDoc only; URL signing and validation behavior are unchanged. Other changes since 3.3.0 are limited to CI, documentation, and the changelog.

**Full Changelog**: https://github.com/spatie/laravel-url-signer/compare/3.3.0...3.3.1

## 3.3.0 - 2026-02-22

Add Laravel 13.x support

## 3.2.1 - 2025-02-21

### What's Changed

* Laravel 12.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-url-signer/pull/55

**Full Changelog**: https://github.com/spatie/laravel-url-signer/compare/3.2.0...3.2.1

## 3.2.0 - 2024-05-14

### What's Changed

* Implement Key Generation Command for Enhanced Security by @NoahNxT in https://github.com/spatie/laravel-url-signer/pull/54

### New Contributors

* @NoahNxT made their first contribution in https://github.com/spatie/laravel-url-signer/pull/54

**Full Changelog**: https://github.com/spatie/laravel-url-signer/compare/3.1.0...3.2.0

## 3.1.0 - 2024-02-28

### What's Changed

* Bump aglipanci/laravel-pint-action from 1.0.0 to 2.2.0 by @dependabot in https://github.com/spatie/laravel-url-signer/pull/48
* Bump actions/checkout from 2 to 3 by @dependabot in https://github.com/spatie/laravel-url-signer/pull/47
* Laravel 11.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-url-signer/pull/53

### New Contributors

* @dependabot made their first contribution in https://github.com/spatie/laravel-url-signer/pull/48

**Full Changelog**: https://github.com/spatie/laravel-url-signer/compare/3.0.1...3.1.0

## 3.0.1 - 2023-01-17

### What's Changed

- Laravel 10.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-url-signer/pull/46

### New Contributors

- @laravel-shift made their first contribution in https://github.com/spatie/laravel-url-signer/pull/46

**Full Changelog**: https://github.com/spatie/laravel-url-signer/compare/3.0.0...3.0.1

## 2.7.0 - 2022-01-21

- allow Laravel 9

## 2.6.1 - 2021-01-20

- allow PHP 8

## 2.6.0 - 2020-09-09

- add support for Laravel 8

## 2.5.0 - 2020-03-04

- add support for Laravel 7

## 2.4.0 - 2019-09-04

- add support for Laravel 6

## 2.3.0 - 2019-02-27

- drop support for Laravel 5.7 and below
- drop support for PHP 7.1 and below

## 2.2.2 - 2019-02-27

- Added: Laravel 5.8 compatibility

## 2.2.1 - 2018-09-04

- Added: Laravel 5.7 compatibility

## 2.2.0 - 2018-02-08

- Added: Laravel 5.6 compatibility

## 2.1.1 - 2017-11-07

- Changed: Avoid using `config` in config file

## 2.1.0 - 2017-08-13

- Added: Laravel 5.5 compatibility

## 2.0.0 - 2017-02-09

- Added: Laravel 5.4 compatibility
- Removed: Dropped support for older Laravel versions

## 1.1.3 - 2016-08-23

- Added: Laravel 5.3 compatibility

## 1.1.2 - 2016-01-13

- Fixed: A security vulnerability with the signature key

## 1.1.1 - 2016-01-04

- Fixed: Explicit Laravel version constraints
- Fixed: Moved config file to standardized location

## 1.1.0 - 2015-12-22

- Added: Laravel 5.2 compatibility

## 1.0.0 - 2015-08-15

- Initial release
