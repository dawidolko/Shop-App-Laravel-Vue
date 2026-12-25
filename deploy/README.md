# The public demo

`shop.dawidolko.pl` runs from this folder: one container of at most 160 MB with nginx, PHP-FPM, the built Vue pages and one SQLite file. The file starts over with the 30 products at every start and every night at 02:00 UTC, so there is no database server and nothing to back up.

| File | What it is |
| --- | --- |
| `Dockerfile`, `Dockerfile.dockerignore` | The image, built on the server |
| `nginx.conf`, `nginx-headers.conf`, `php-fpm.conf`, `php.ini`, `start.sh` | What runs in the container |
| `compose.yaml`, `.env.example` | Project `demo-shop`, no published port, the network of the shared nginx |
| `demo.env.example`, `init-env.sh` | The settings, with a key made on the server |
| `release.sh` | Builds a commit, starts it, checks two pages and goes back when they do not answer |
| `shop.dawidolko.pl.conf` | The server block for the shared nginx |

## First start

On the server, in a clone of this repository:

```bash
sudo deploy/init-env.sh
sudo deploy/release.sh main
```

Then point the DNS name at the server, add it to the certificate, copy `shop.dawidolko.pl.conf` to the sites of the shared nginx, test the configuration and reload it. The container needs no other service.

```bash
curl -sI https://shop.dawidolko.pl/ | grep -iE '^HTTP|x-robots-tag|content-security-policy'
curl -s 'https://shop.dawidolko.pl/api/products/1' | head -c 200
```

## A new version

```bash
sudo git fetch origin
sudo deploy/release.sh origin/main
```

## What the demo does differently

`DEMO_MODE=true` turns on `App\Http\Middleware\DemoMode` (settings in `backend/config/demo.php`), and the pages are built with `VITE_DEMO=true`:

- Registration, signing in with an address, the account settings, the checkout with an address and a card, the newsletter and the contact form are off, in the pages and on the server.
- The checkout is one page with the way of delivery and one button, without a field for personal data. A visitor who is not signed in becomes a guest on the way, with one past order, at most 20 guests a day from one address.
- An order does not lower the stock, so one visitor cannot buy the shop empty for the others.
- The product photos without a recorded source stay out of the image. The demo shows free ones, listed in `CREDITS.md`.
- Search engines are kept out until `DEMO_INDEX=true`.
