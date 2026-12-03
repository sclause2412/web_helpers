# Web Helpers

A small collection of web development helpers—from practical tools to fun experiments.

The projects in this repository are AI-generated, with more to come.

## Helpers

- **[Color Scheme Finder](public/color.php)** — Find the closest colors across nine color palettes, using ten color-distance models.
- **[Water Sort Puzzle Solver](public/sort.php)** — Solve water sort puzzles or investigate puzzles with hidden color layers.
- **[TOTP Tester](public/totp.php)** — Calculate and refresh time-based one-time passwords from a Base32 secret entirely in your browser.
- **[SVG Path Optimizer](public/svg.php)** — Remove unnecessary separators from SVG path data, optionally round numeric values, and preview or copy the result.

## Usage

Use a web server to run the tools; PHP files cannot be opened directly as regular files. Set `public/` as the web root, then visit `/` to access the tools from the index.

Shared PHP templates live in `includes/` outside the web root. Deploy this directory alongside `public/`; the PHP process must be able to read it. The TOTP tester remains independent of external resources and retains its restrictive content security policy.

Each page buffers its page-specific head and body content and passes them to `includes/layout.php`, which provides the shared document structure.

## Local development server

PHP CLI is sufficient to run the tools locally. Each example changes to the repository directory first; `public/` is the web root.

### Windows

Download and extract the x64 Non Thread Safe ZIP from the [official PHP for Windows downloads](https://www.php.net/downloads.php?os=windows). No `PATH` changes are needed; use the full path to `php.exe`:

```powershell
cd C:\path\to\repo
C:\php\php.exe -S 127.0.0.1:8000 -t public
```

### Linux

Install PHP CLI using your distribution's package manager, then run:

```sh
cd /path/to/repo
php -S 127.0.0.1:8000 -t public
```

### macOS

Install [Homebrew](https://brew.sh/), then install PHP:

```sh
brew install php
```

```sh
cd /path/to/repo
php -S 127.0.0.1:8000 -t public
```

### Open the index (Windows, Linux, and macOS)

After starting the server with the command for your operating system, open `http://127.0.0.1:8000/` in your browser and select a helper. If you start the server on a different port, replace `8000` with that port.

Stop the server with Ctrl+C. PHP's built-in server is for local development, not production.

## License

Released under the [GNU General Public License v3.0](./LICENSE).
