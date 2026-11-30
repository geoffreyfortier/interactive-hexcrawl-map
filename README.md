# Interactive Hexcrawl Map

A lightweight, browser-based interactive hexcrawl mapper built with HTML, CSS, and vanilla JavaScript on an HTML5 `<canvas>`. It supports pan/zoom (mouse and touch), coordinate jumping, live search across hexes/titles/notes, custom category pins, local `localStorage` persistence, JSON export/import, and optional server-side saving via PHP. A sample, importable .json file is included. 

## Quick Start

1. Place `index.html`, `save-map.php` (if using online saving), and your map image in the same folder (default image filename: `map.jpg`).
2. Serve the folder over a local or web server (e.g., `python -m http.server` or a PHP-enabled host). Opening `index.html` directly via `file://` may block `fetch()` for `hex-notes.json` due to browser security restrictions.
3. Click any hex to add exploration notes, mark it explored, or assign a pin category.

## Online Saving & Token Setup

To save changes back to `hex-notes.json` on a PHP server:

1. **Set the server token in `save-map.php`:** Open `save-map.php` and replace `"CHANGE_ME_TOKEN"` in `$EXPECTED_TOKEN` with a strong secret token.
2. **Ensure file permissions:** Make sure the web server user can write to `hex-notes.json` in the same directory as `save-map.php`.
3. **Enter the token in the browser:**
   * Click **Save Online** in the toolbar: if no token has been entered for the current browser tab yet, a prompt will ask for it.
   * Alternatively, click the **Sync** status pill in the toolbar at any time to set, update, or clear your session token.
   * The token is stored only in `sessionStorage` under `hexcrawl_map_token` for that tab and is cleared when the tab closes.

For static hosting (such as GitHub Pages) where you do not want server-side writes, set `SAVE_ENDPOINT = "";` in `index.html` and use browser `localStorage` alongside **Export JSON** / **Import JSON**.

## Configuration

At the top of the `<script>` tag in `index.html`, you can customize:

* `IMAGE_SRC`: Path or filename of your map image (default: `"map.jpg"`).
* `DEFAULT_JSON_SRC`: Optional JSON file loaded automatically at startup if present (default: `"hex-notes.json"`). Set to `""` or `null` to disable.
* `SAVE_ENDPOINT`: Backend URL for online saving (default: `"save-map.php"`). Set to `""` to disable online saving.
* `TOTAL_MILES_WIDTH` and `MILES_PER_HEX`: Scale settings used to calculate hex dimensions across the map width.
* `DEFAULT_CALIB`: Default grid alignment (`shiftX`, `shiftY`, `scalePct`, `borderPct`, `gridOpacity`).
* `PIN_META` and `PIN_PATH_DATA`: Pin labels, colors, and `512x512` `Path2D` vector shapes.

## Attribution & License

* Add your own map/setting credits in `#credit-footer` inside `index.html`.
* If you use icons from [Game-icons.net](https://game-icons.net/), include their required CC BY 3.0 attribution (e.g., Delapouite, Lorc).
* Include your preferred repository license in a `LICENSE` file.
