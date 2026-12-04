# gyak11 – What changed since gyak10

Starting point: the gyak10 bulletin board (post list, search, new post form, login form that only checks the password).

Goals of this lesson:
- **a menu, a registration page, and a cleaner page structure** (done – covered below)
- **authorization handling** (in class)
- **permission management** (in class)

---

## 1. Top menu

Every page now shows the same menu:

- **Left side:**
  - **Board** (`index.php`)
  - **New post** (`new-post.php`)
- **Right side:**
  - **Login** (`login.php`)

- The current page is highlighted (we compare `$page` with the file name).
- Menu styles: `.menubar` in `style.css`.

## 2. Two separate pages: Board and New post

- `index.php` is now **only the board**: search + list of posts.
- The post form moved to the new **`new-post.php`**.
- After a successful save, `new-post.php` shows "Post created." and empties the form.

## 3. Registration (`register.php`)

New page with: **name, email, password, password confirmation.**

Checks, in order:
1. Name is not empty
2. Email is a valid address (`filter_var`)
3. Password is at least 8 characters
4. The two passwords match
5. The email is not registered yet (`SELECT COUNT(*)`)

Then the user is saved with **`password_hash()`** and a prepared statement.
The login page has a new **"Register"** link.

## 4. Fix: `User` model and the password

Problem in gyak10: the `password` hook returned `null` when read, so `verifyPassword()` called `password_verify($pw, null)` and **every login failed**.

Fix ([model/user.php](model/user.php)):
- the hash lives in a **private** field: `$passwordHash`
- the public `$password` is **write-only** (only a `set` hook); reading it throws an `Error`
- `verifyPassword()` compares against `$passwordHash`

```php
private $passwordHash = null;

public $password {
  set($value) {
    $this->passwordHash = $value;
  }
}
```

## 5. Shared page structure

Repeated HTML and setup code moved out of the pages:

| File                    | Job                                                           |
| ----------------------- | ------------------------------------------------------------- |
| `utils/init.php`        | includes models/helpers, sets `$errors`, `$messages`, `$page` |
| `partials/header.php`   | `<head>`, the menu, the `<h1>` (from `$title`)                |
| `partials/messages.php` | prints `$errors` and `$messages`                              |
| `partials/footer.php`   | closes `</body></html>`                                       |

Every page now looks like this:

```php
<?php
include("utils/init.php");
// ... logic ...
$title = "Board";
include(ROOT . "/partials/header.php");
?>
  ... page content ...
<?php include(ROOT . "/partials/messages.php"); ?>
<?php include(ROOT . "/partials/footer.php"); ?>
```

## 6. Small things

- Search form is on **one line** (`form.search` in `style.css`).
- `login.php` keeps the typed email after a failed attempt (the login itself still only shows "Successful login." – no session yet).
- `post.php` no longer shows the hard-coded "Hello Marci" heading.

---

## File overview

**New:** `register.php`, `new-post.php`, `utils/init.php`, `partials/header.php`, `partials/messages.php`, `partials/footer.php`

**Changed:** `index.php`, `login.php`, `post.php`, `model/user.php`, `style.css`

**Unchanged:** `db_setup.php`, `model/post.php`, `utils/database.php`, `utils/helpers.php`

---

## Next steps (in class)

1. **Sessions** – `session_start()`, store the logged-in user in `$_SESSION`, redirect after login (add a `redirect()` helper).
2. **Logout** – create `logout.php`, remove the user from the session, redirect to login.
3. **`is_logged_in()` helper** – one function that answers "is someone logged in?".
4. **Menu depends on login state** – show "Logged in as *name*" + **Logout** instead of **Login**.
5. **Flash messages in the session** – keep `$errors` / `$messages` across a redirect (e.g. "Post created." after redirecting to the board, "Logged out." after logout).
6. **Authorization** – only logged-in users can open `new-post.php`; others are sent to the login page.
