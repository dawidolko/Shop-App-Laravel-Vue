# Changelog

What changed for the people who use the project. Versions follow [SemVer](https://semver.org).

## Unreleased

- The share pictures carry the new dawidolko.pl logo.

### Fixed
- `composer install` works on PHP 8.2 and 8.3 again: the lock file had been made on PHP 8.4 and asked for packages those versions cannot run.

## 2.0.0 (2026-12-26)

A new look as a shop shelf, filters in the address, a cart drawer, orders, and a public demo.

### Added
- Filters by department, price, rating and brand that stay in the address, with the number of products beside each, and sorting by reduction and rating.
- A cart drawer over the open page, a removed product that can be put back, and the ways of delivery with their cost.
- Orders: every purchase has a number, a delivery and a sum, and can be ordered again. Older purchases become orders in a migration.
- Pictures to switch and enlarge on the page of a product, its delivery times, and products close in price.
- A light and a dark theme with a switch.
- Photos of the departments and new free photos for twelve products, with their authors on the page and in `CREDITS.md`.
- Public demo in one container (`deploy/`): a guest account at one click, an order without personal data, reset every night.
- Tests for the catalogue, the cart, orders, accounts and the demo.
- Shared links show a picture of the shop above a band with the logo, the name and the address.

### Changed
- A new look: products stand on one shelf against one wall, with the price on the edge of the shelf. The sidebar and the banner are gone, the departments are in the bar at the top.
- The checkout of the demo is one page: the delivery and the order, without a field for personal data.
- Lists of the API return at most 60 products, and the search takes at most 100 characters.
- The addresses `/category/...`, `/brand/...` and `/mypanel` lead to the new pages.
- The list, the cart and the order use the price with the discount. Before, only the product page showed it and the order charged the full price.
- The checkout no longer saves the card number and the security code. A migration deletes the saved ones and keeps the last four digits.
- A new password needs the current one and ends every other session. A session lasts 30 days, and logging out ends only the current one.
- Sign-in attempts and requests are limited per address.
- A cart filled before signing in moves to the account.
- Fonts and icons come from the application, not from other servers.
- The whole card opens the product, and a reduced price stands beside the old one.
- Prices are written as $477.85, and the product names and descriptions are tidied.
- The pages use their own styles instead of the W3.CSS template.
- The pages call the API on their own address, or on the one in `VITE_API_URL`.
- A new password made of spaces only is refused. It was saved without asking for the current one.

### Removed
- A foreign API key from the Docker manual.

### Fixed
- A cart that could not be read because the server was away no longer looks empty, and the next product does not write over it.
- The product search of the API answered "not found".
- The chosen quantity was ignored when a signed-in user added a product.
- Two quick clicks could place one order twice, and a failed checkout left a transaction open.
- An old session made the API answer with an error page.
- The login no longer tells whether an address has an account.
- Categories, brands, pictures and questions work with the keyboard, and the pages no longer start under the menu.
- The product OPPO F19 pointed to a picture that does not exist.

**Live demo:** https://shop.dawidolko.pl

**Full changelog:** https://github.com/dawidolko/Shop-App-Laravel-Vue/compare/ver1.1...v2.0.0

## 1.1 (2026-12-07)

The shop moves its backend to Laravel 12, replaces watermarked photos and gets the shared accessibility panel.

### Highlights
- Backend moved to Laravel 12 with vulnerable dependencies updated.
- Watermarked stock product photos replaced with placeholders.
- Shared accessibility panel.
- Docker setup refined.

### Added
- Shared accessibility panel.

### Changed
- Docker setup: improved backend entrypoint, storage permissions and a simpler compose file.
- README rewritten in the shared format; code comments in English.

### Fixed
- Vulnerable dependencies updated and the backend moved to Laravel 12.
- Watermarked stock product photos replaced with placeholders.

**Live demo:** https://shop.dawidolko.pl (the current version)

**Full changelog:** https://github.com/dawidolko/Shop-App-Laravel-Vue/compare/ver1.0...ver1.1

## 1.0 (2026-02-15)

First release of Shop App, an online store built with Laravel and Vue on a ready w3 template with 30 sample products.

### Highlights
- Product catalogue from a JSON file with 30 sample products.
- Laravel backend and Vue front end.
- Docker setup with a working frontend-backend proxy.

### Added
- Store application with Laravel and Vue.
- Docker setup.
- Issue templates and a funding file.

### Fixed
- Frontend-backend proxy configuration.

**Live demo:** https://shop.dawidolko.pl (the current version)

**Full changelog:** https://github.com/dawidolko/Shop-App-Laravel-Vue/commits/ver1.0
