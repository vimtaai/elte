# PHP Cheatsheet

## 1. Logic first, HTML template last

```php
<?php
include("utils/init.php"); // global initialization
require_logged_in();       // login guard before logic and output

// READ - VALIDATE - PROCESS
include(ROOT . "/partials/header.php");
?>
...HTML with <?= $value ?>, <?php foreach: ?> ... <?php endforeach; ?>
<?php include(ROOT . "/partials/messages.php"); include(ROOT . "/partials/footer.php");
```

- **Syntax:** `<?= $value ?>` echo · `if: / endif;` · `foreach: / endforeach;` · · `??`
- **Recommended folders:** `model/` (classes) · `utils/` (init, database, helpers) · `partials/` (header, messages, footer) · `data/database.sqlite` · `scripts/` · `_setup-database.php`

## 2. Init script

Included first on **every** page, so each page starts with the same ready environment:

```php
<?php
// Development settings
ini_set("display_errors", "on");
error_reporting(E_ALL);
// Root path constant
const ROOT = __DIR__ . "/..";
// Include model files
include(ROOT . "/model/user.php");
// Include helpers
include(ROOT . "/utils/helpers.php");
include(ROOT . "/utils/database.php");
// Start session, declare global variables, handle flash messages
session_start();
$inputs = [];
$errors = $_SESSION["errors"] ?? [];
$messages = $_SESSION["messages"] ?? [];
unset($_SESSION["errors"], $_SESSION["messages"]);
// Store name of the current script for the menu
$page = basename($_SERVER["SCRIPT_FILENAME"]);
```

## 3. Input / Output

### Input sources

- **GET** (search, filters, ids in the URL):
  - read: `$_GET["x"]` · form: `method="get"` · link: `page.php?x=1`
  - `isset($_GET["x"])` first
- **POST** (forms that change data):
  - read: `$_POST["x"]` · form: `method="post"`
  - `isset($_POST["x"])` first, or `keys_exist($_POST, [...])` ([utils/helpers.php](utils/helpers.php)) / `isset($_POST["a"], $_POST["b"])` for several keys
- **JSON body** (`fetch` with a body):
  - read: `read_json_body()` (wraps `file_get_contents("php://input")` + `json_decode`)
  - returns `NULL` on an empty or invalid body, so `isset($body["x"])` first
  - `$_POST` stays empty for JSON bodies
- **Request method** (which action was requested):
  - read: `$_SERVER["REQUEST_METHOD"]` → `"GET"`, `"POST"`, `"DELETE"`, ...
  - an HTML form only sends GET or POST, other methods come from `fetch`
  - answer a wrong method with `send_json([...], 405)`
- **Also available:** `$_SESSION["x"]` (login state, flash messages), `$_SERVER["SCRIPT_FILENAME"]` (current page)

### Input processing

**Sanitize into `$inputs[]`, never use raw `$_GET`/`$_POST` later:**
- IDs/numbers → `(int)$_GET["id"]` (non-numeric becomes `0`, so `=== 0` doubles as a validity check)
- Text → `trim()`; passwords are **never** trimmed or escaped
- Whitelist enums → `in_array($currency, ["HUF","USD","EUR"])`, otherwise `NULL`
- **Escape strings with `htmlspecialchars($text)`**

**Validate inputs based on preconditions:**
- Push messages to `$errors[]`
- Check `count($errors) === 0` before the DB write
- **Always validate server-side.** HTML `required`/`minlength` is only a convenience.

### Output

- **HTML page:** `<?= $value ?>` prints the value as it is, so it must already be escaped (see Input processing).
- **Redirect:** `redirect("page.php")` after a successful action, with a flash message (see Flash messages).
- **JSON response:** `send_json($data, $status)`, see JSON endpoint.

## 4. Database (PDO + SQLite)

```php
// Connect to database (in init.php)
$database = new PDO("sqlite:" . ROOT . "/data/database.sqlite");
$database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Prepare with placeholders (:name or ?), then execute
$statement = $database->prepare("SELECT * FROM `users` WHERE `email` = :email");
$statement->execute(["email" => $inputs["email"]]);

// Return array of objects
$users = $statement->fetchAll(PDO::FETCH_CLASS, "User");
// Get first row or NULL
$firstUser = $users[0] ?? NULL;
```

Check the result of a write, or count rows:

```php
// UPDATE / DELETE: number of affected rows, 0 means nothing matched (e.g. 404)
$statement = $database->prepare("DELETE FROM `transactions` WHERE `id` = :id");
$statement->execute(["id" => $inputs["id"]]);

if ($statement->rowCount() === 0) {
  $errors[] = "Transaction not found.";
}

// INSERT: id of the newly created row
$statement = $database->prepare("INSERT INTO `posts` (`title`, `text`) VALUES (:title, :text)");
$statement->execute(["title" => $inputs["title"], "text" => $inputs["text"]]);
$newPostId = $database->lastInsertId();

// SELECT COUNT(*): a single value, read with fetchColumn()
$statement = $database->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = :email");
$statement->execute(["email" => $inputs["email"]]);

if ($statement->fetchColumn() > 0) {
  $errors[] = "This email address is already registered.";
}
```

- `rowCount()` is for `UPDATE`/`DELETE`, don't rely on it for `SELECT`.
- With `ERRMODE_EXCEPTION` a failed query throws, so a finished `execute()` means the query ran. Check `rowCount()` only to see whether any row was affected.

### Important practices

- **Always use prepared statements.** Never concatenate user input into SQL.
- `FETCH_CLASS`: public property names must match column names. Setter hooks or the constructor can transform values.
- Load lists **after** the INSERT in the same request, so the new row shows up.
- Relations: foreign key column (`creditcard_id`), join table (`course_completion`), or a CSV column (`permissions = 'view_list,new_post'` → `explode(",")`).

### Setup script

A separate page (e.g. `_setup-database.php`) that creates the tables and seed data. Open it once in the browser.

```php
<?php
include("utils/init.php");
header("Content-Type: text/plain");

// Create the table only if it does not exist yet
$database->query("CREATE TABLE IF NOT EXISTS `users` (
  `id`       INTEGER PRIMARY KEY AUTOINCREMENT,
  `email`    TEXT UNIQUE,
  `password` TEXT,
  `role`     TEXT
)");

// Seed data: ignored if the row (same id or unique email) already exists
$database->query("INSERT OR IGNORE INTO `users`
  (`id`, `email`, `password`, `role`) VALUES
  (1, 'admin@example.com', '" . password_hash("adminpass", PASSWORD_DEFAULT) . "', 'admin')
");
```

- **Idempotent:** `CREATE TABLE IF NOT EXISTS` + `INSERT OR IGNORE`, so it is safe to re-run.
- **Columns:** `id INTEGER PRIMARY KEY AUTOINCREMENT`, `email TEXT UNIQUE`.
- **Seed passwords** with `password_hash("password", PASSWORD_DEFAULT)`, never plain text.
- **Concatenation:** seeding with string concatenation is only acceptable for fixed values written by you, never for user input.

## 5. Auth, sessions, roles

- **Registration:** Validate → duplicate check → `password_hash($password, PASSWORD_DEFAULT)` → INSERT
- **Passwords:** Never store plain text, never `var_dump` a hash.
- **Login:** Look up user first, verify password after. Never distinguish between invalid username and invalid password.

```php
// Initialize session (in init.php)
session_start();

// Login: query the user by email (see Database), then verify the password
$user = $users[0] ?? NULL;

if ($user === NULL || !$user->verifyPassword($password)) {
  $errors[] = "Invalid username or password.";
} else {
  // Save user to session
  $_SESSION["user"] = $user;
  redirect("index.php");
}

// Logout (or session_destroy())
unset($_SESSION["user"]);
```

### Helpers

- `is_logged_in()`: checks whether a user is logged in
- `has_role("admin")`: checks whether the logged in user has a specific role
- `has_permission("new_post")`: checks whether the logged in user has a specific permission (permission-list variant of `has_role`)
- `require_logged_in()`: redirects to the login page with an error message if nobody is logged in
- `require_role("admin")`: redirects to the index page with an error message if the user does not have the role
- `redirect("index.php")`: sends the browser to another page
- `keys_exist($_POST, ["email", "password"])`: checks that all the keys exist and are not `NULL`
- `read_json_body()`: returns the decoded JSON request body, or `NULL` if it is empty or invalid
- `send_json($data, 404)`: sends a JSON response with a status code (default `200`)

- **Guard the page AND hide the UI:** `require_role("admin")` at the top, plus `<?php if (has_role("admin")): ?>` around the link or form. Hiding alone is not security.
- Also check the role on the POST handler itself (e.g. `&& has_role("admin")` on the new-card branch), not just on the form.

### Flash messages

A flash message is stored in the session before a redirect and shown (then deleted) on the next page, so it survives the redirect exactly once.

```php
// Set before redirecting (init.php reads and clears them, see Init script)
$_SESSION["messages"][] = "Logged out.";
redirect("login.php");
```

## 6. Language features and useful hints

### Language features

- **Model:** plain class with public properties matching columns, plus small behaviour methods (`getAmount()`, `verifyPassword()`, `hasPermission()`).
- **Callbacks** (anonymous functions) need `use` or an arrow function to see outer variables:
  ```php
  array_filter($items, function ($item) use ($inputs) { ... })
  fn($item) => ...
  ```

### Useful hints

- Use `array_column($objects, "id")` + `in_array` → check an id exists
- Use `===` and `!==` instead of `==` and `!=`
- Use `??` for defaults (`$inputs["x"] ?? ""`)
- Use `count($errors) === 0` or `empty($errors)` to check for errors

## 7. Forms & patterns

When one page contains several forms, give each a hidden field such as `<input type="hidden" name="action" value="new-card">` and branch on it with `if ($inputs["action"] === "new-card")`. This way the page knows which form was submitted and only validates and saves that one.

In a `<select>`, mark the current choice with `selected`.

```php
<option
  value="<?= $creditCard->id ?>"
  <?= $isSelected ? "selected" : "" ?>
>
```

Use a **GET** form for searching and filtering, and fill the field back in with the submitted value.

Use **POST** for anything that creates, updates or deletes data, or `fetch` with the appropriate HTTP method (`POST`, `PUT`, `DELETE`) when the page talks to a JSON endpoint.

### JSON endpoint (fetch)

Used when JavaScript calls the server without reloading the page, e.g. deleting a table row. The PHP side answers with JSON and a status code instead of HTML.

#### PHP side

```php
<?php
include("utils/init.php");
require_role("admin");

// Check request method is valid
if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
  send_json(["success" => FALSE, "error" => "method not allowed"], 405);
}

// Decoded JSON request body (an array), or NULL if it is empty or invalid
$body = read_json_body();

// Missing or invalid input: 400
if (!isset($body["transactionId"])) {
  send_json(["success" => FALSE, "error" => "transactionId is missing"], 400);
}

// Input is ok, do the work
$statement = $database->prepare(/* ... */);
$statement->execute(/* ... */);

// Nothing deleted: 404, otherwise 200
if ($statement->rowCount() === 0) {
  send_json(["success" => FALSE, "error" => "transaction not found"], 404);
}

send_json(["success" => TRUE]);
```

- `send_json()` sets the status code and `Content-Type`, prints the JSON and stops the script, so no code runs after a response.
- Status codes: `405` wrong method · `400` bad input · `404` not found · `200` success.

#### JS side

You can use data attributes to indicate actions for buttons and store IDs on HTML elements for the `fetch` request.

```js
// Event delegation
document.querySelector(parentSelector).addEventListener("click", handleActionClick);

// Event handler - must be async to use `await`
async function handleActionClick(event) {
  // Ignore clicks on anything else than the expected button
  if (event.target.dataset.action !== actionName) {
    return;
  }

  const response = await fetch("endpoint.php", {
    method: "DELETE", // HTTP method to use
    body: JSON.stringify(payload) // The JSON data to send
  });

  // Update the page only if the server confirmed
  if (response.ok) {
    // Read the response JSON if the endpoint returns data
    const responseData = await response.json();

    /* update the DOM according to the changes - insert, delete, modify */
  }
}
```

- Pass data from PHP to JS through `data-*` attributes, e.g. a delete button: `<button data-action="delete" data-id="<?= $transaction->id ?>">`.
- Do not write `!event.target.dataset.action === "delete"`: `!` binds first, so the condition is always false.
