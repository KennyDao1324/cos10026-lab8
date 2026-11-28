# Lab 08 - PHP Sessions and MySQL Data Types

This submission completes both Lab 08 activities:

1. A PHP login flow using sessions, include files, and a hidden field.
2. A MySQL `blog_site` database with related `users` and `posts` tables.

## PHP activity

The login page is `login.php`, not `login.html`, because PHP must execute the `include` statements for `header.inc` and `footer.inc`.

### Test credentials

- Username: `DaoDuyKha`
- Password: `106390888`
- Hidden token sent by the form: `d106390888`

### Run with XAMPP

Copy this folder to XAMPP's `htdocs` directory, start Apache, and visit:

`http://localhost/lab08/login.php`

The application:

- accepts the form using `POST`;
- validates the username, password, and hidden token;
- regenerates the session ID after login;
- stores the username in `$_SESSION['user']`;
- redirects unauthenticated visitors away from `welcome.php`;
- provides a POST-based logout that clears the session; and
- escapes session values before rendering them as HTML.

Hidden fields are not secret. The token is validated for the exercise, but a production login would store password hashes in a database and use a random CSRF token.

## MySQL activity

In phpMyAdmin, select **Import**, choose `blog_site.sql`, and run the import. The script creates:

- `users`: `INT`, `VARCHAR`, and `BOOLEAN` fields;
- `posts`: `INT`, `VARCHAR`, and `TEXT` fields; and
- a foreign key from `posts.user_id` to `users.user_id`.

It also inserts two users and two posts as required.

## Validation checklist

- Run PHP syntax checks on all `.php` files.
- Test valid and invalid login submissions.
- Confirm `welcome.php` redirects when no session exists.
- View each generated page source and validate the resulting HTML with the W3C HTML validator.
- Import `blog_site.sql` through phpMyAdmin and verify both tables and their sample rows.
