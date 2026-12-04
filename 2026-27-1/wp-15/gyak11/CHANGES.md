# gyak11 – User registration

Audience: students. This lesson adds **registration**, so new users can create an account instead
of relying on the two seeded ones (`joe`, `jean`).

## Changes

1. **New page: `register.php`**
   - Form with **name**, **email**, **password**, **confirm password**.
   - Same structure as `new-course.php` and `login.php`:
     read input → validate → process → show messages.
2. **Link on the login page**
   - `login.php` now shows: *"No account yet? Create one"* → `register.php`.
3. **Cleanup in `model/user.php`**
   - Removed a leftover `var_dump()` from `verifyPassword()`.
   - It printed the password hash on every login attempt.

## How registration works

1. Read the POST fields and `trim()` name and email.
2. Validate:
   - name: at least 2 characters
   - email: `filter_var(..., FILTER_VALIDATE_EMAIL)`
   - password: at least 8 characters
   - password and confirmation: must match
   - email: must not already exist (`SELECT COUNT(*)`)
3. If there are no errors, insert the user:

```php
$statement->execute([
  "name" => $inputs["name"],
  "email" => $inputs["email"],
  "password" => password_hash($inputs["password"], PASSWORD_DEFAULT)
]);
```

4. Show a success message with a link to the login page.

## Key points to discuss

- 🔒 **Never store plain-text passwords.** Use `password_hash()` to store them and
  `password_verify()` to check them (already used in `User::verifyPassword()`).
- 🛡️ **Prepared statements** prevent SQL injection. Never put `$_POST` values directly into SQL.
- 🧼 **Escape output** with `htmlspecialchars()` when re-filling the form, to prevent XSS.
- ✅ **Server-side validation is mandatory.** The HTML attributes (`required`, `minlength`) are
  only a convenience for the user.
- 🐞 **Remove debug code** (`var_dump`) before finishing.

## Next steps

1. **Log the user in after registering.** Set `$_SESSION["user"]` and redirect to `index.php`.
2. **Post/Redirect/Get.** Redirect after a successful POST so a page refresh doesn't resubmit
   the form.
3. **Protect pages.** Redirect guests away from `new-course.php`, and hide its nav link.
4. **Show the course list per user.** Use the `course_completion` table to mark completed courses.
5. **Better password rules.** Check for digits or mixed case, or reject common passwords.
6. **CSRF protection.** Add a hidden token to the forms and check it on submit.
7. **Handle the unique-email race.** Catch the `PDOException` from the `UNIQUE` constraint
   instead of relying only on the `SELECT` check.
8. **Refactor.** Move the user lookup and insert into `model/user.php` (for example
   `User::findByEmail()` and `User::create()`).
