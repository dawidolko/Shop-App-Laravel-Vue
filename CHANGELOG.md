# Changelog

What changed for the people who use the project. Versions follow [SemVer](https://semver.org).

## Unreleased

### Added
- Public demo in one container (`deploy/`): a guest account at one click, an order without personal data, reset every night.
- Categories and the contact page in the menu on a phone.
- Tests for the catalogue, the cart, orders, accounts and the demo.
- A labelled search field, sorting by price or name and the number of products above every list.
- Shared links show a picture of the shop above a band with the logo, the name and the address.

### Changed
- The list, the cart and the order use the price with the discount. Before, only the product page showed it and the order charged the full price.
- The checkout no longer saves the card number and the security code. A migration deletes the saved ones and keeps the last four digits.
- A new password needs the current one and ends every other session. A session lasts 30 days, and logging out ends only the current one.
- Sign-in attempts and requests are limited per address.
- A cart filled before signing in moves to the account.
- Fonts, icons and the banner come from the application, not from other servers. The banner says what the shop sells and has a new photo with a known licence.
- Product pictures fill their column, all in one shape, and the whole card opens the product. A reduced price stands beside the old one.
- The product page, the cart, the account and the forms are laid out again in the same colours. The categories start at the top of the sidebar, stay in view and mark the open one.
- Prices are written as $477.85, and the product names and descriptions are tidied.
- The pages use their own styles instead of the W3.CSS template.
- The pages call the API on their own address, or on the one in `VITE_API_URL`.
- A new password made of spaces only is refused. It was saved without asking for the current one.

### Removed
- A foreign API key from the Docker manual.

### Fixed
- The product search of the API answered "not found".
- The chosen quantity was ignored when a signed-in user added a product.
- Two quick clicks could place one order twice, and a failed checkout left a transaction open.
- An old session made the API answer with an error page.
- The login no longer tells whether an address has an account.
- Categories, brands, pictures and questions work with the keyboard, and the pages no longer start under the menu.
- The product OPPO F19 pointed to a picture that does not exist.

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

**Live demo:** https://www.youtube.com/watch?v=WTi2i2wHPt0 (video)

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

**Live demo:** https://www.youtube.com/watch?v=WTi2i2wHPt0 (video)

**Full changelog:** https://github.com/dawidolko/Shop-App-Laravel-Vue/commits/ver1.0
