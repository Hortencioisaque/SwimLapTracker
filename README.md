# Swimming Progress Tracker

A small PHP and Chart.js web app for recording swim sessions, viewing pace history, and managing entries in a MySQL database.

## What This Project Does

- Adds swim entries with a date, total time, and distance
- Displays saved entries in a table
- Calculates pace per 100m
- Shows bar charts for 100m, 250m, 500m, and 1000m pace
- Lets you edit and delete existing entries
- Lets you hide very slow entries from the table and charts

## Files In This Folder

- `index.html` - Main application page. Contains the UI, styling, Chart.js setup, filtering logic, and frontend fetch calls to the PHP endpoints.
- `styles.css` - Standalone stylesheet file. This appears to be an extra stylesheet and may not currently be linked from `index.html`.
- `get_swims.php` - Returns swim entries from the database as JSON.
- `add_swim.php` - Inserts a new swim entry into the database.
- `update_swim.php` - Updates an existing swim entry.
- `delete_swim.php` - Deletes an entry by ID.
- `index - Copy.html` - Older or alternate copy of the main HTML file.
- `indexOld.txt` - Older saved version of the page source.

## Requirements

- PHP with MySQLi enabled
- A MySQL-compatible database
- A web server such as Apache, XAMPP, WAMP, or Laragon
- Internet access for Chart.js, because it is loaded from a CDN

## Database

The PHP files expect a table named `swim_entries`.

Recommended structure:

```sql
CREATE TABLE swim_entries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  date DATE NOT NULL,
  total_time VARCHAR(20) NOT NULL,
  distance INT NOT NULL
);
```

## How To Run

1. Place the folder inside your local web server root.
2. Make sure the database connection settings in the PHP files are correct.
3. Create the `swim_entries` table if it does not already exist.
4. Open `index.html` through your local server environment.
5. Add, edit, or delete swim entries from the form and table.

## Notes

- The main page currently includes most of its CSS directly inside `index.html`.
- The app uses `fetch()` to call the PHP files, so the PHP files need to be served by a web server.
- Database credentials are currently hardcoded inside the PHP files. For a safer setup, move them into a separate config file that is not publicly accessible.
- The bar charts are designed to support horizontal scrolling when there are many entries.

## Suggested Cleanup

- Link `styles.css` from `index.html` if you want the CSS separated from the HTML.
- Remove `index - Copy.html` and `indexOld.txt` if they are no longer needed.
- Move shared database settings into one reusable PHP config file.
