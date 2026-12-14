# AirAsia Rewards Redemption System – 4: Secure Access and Rewards Redemption

**Student:** Samuel Nsimba
**Course homeworks:** HW4 & 4 – Secure Access and Rewards Redemption (continues HW3)

HW4 completes the AirAsia Rewards Redemption System. The HW3 Gift Card CRUD pages still work, and the application now has:

- **Login and logout** with `password_hash()` / `password_verify()` and PHP sessions
- **Session protection** on every page except `login.php` and `authenticate.php`
- **Role based authorization** (Admin and Customer), checked on the server on every page
- **Add Customer** for Admins (USER + ACCOUNT created together)
- **Customer profile** with the current reward point balance
- **Gift card redemption** that inserts a REDEMPTION record and deducts points in one PDO transaction

## How to run (GitHub Codespaces)

1. Open the repository in a Codespace.
2. Start PHP's built-in web server from the project root:

   ```bash
   php -S 0.0.0.0:8000
   ```

3. Open the forwarded port 8000. The root URL redirects to `login.php`.
4. Log in with one of the test accounts below.
5. Validation tests (Admin only): open `/tests/validation-tests.php`.

### Test accounts

| Role | Username | Password |
|------|----------|----------|
| Admin | `bsmith` | `mysecret` |
| Customer | `pjones` | `acrobat` (starts with 6,000 points) |

The HW3 accounts also still work: `admin` / `Admin#2024` (Admin) and `aisha.r`, `daniel.l`, `mei.t`, `grace.m` / `Member#2024` (Customers).
All passwords are stored only as `password_hash()` values.

### Rebuilding the database

`database/rewards.db` is included. To reset it to the seed data:

```bash
rm database/rewards.db
php database/build-db.php
```

If the `sqlite3` command-line tool is installed, this gives the same result:

```bash
sqlite3 database/rewards.db < database/schema.sql
sqlite3 database/rewards.db < database/seed.sql
```

`build-db.php` only runs from the command line. Opening it in the browser returns 403, so nobody can reset the database from a URL.

## Project structure

```
airasia-hw4/
├── index.php                Sends the user to login.php or to the role's starting page
├── login.php                Login form (public)
├── authenticate.php         Checks the login, creates the session (public, POST only)
├── logout.php               Ends the session and returns to login.php
├── card-list.php            View a List of Gift Cards        (Admin, Customer)
├── card-details.php         View Details of One Gift Card    (Admin, Customer)
├── card-add.php             Add a Gift Card                   (Admin)
├── card-update.php          Update a Gift Card                (Admin)
├── card-delete.php          Delete a Gift Card                (Admin)
├── cust-add.php             Add a new customer                (Admin)
├── customer-profile.php     View customer profile and points  (Customer)
├── redeem.php               Choose a card, confirm, see the result (Customer)
├── process-redemption.php   Redemption transaction             (Customer, POST only)
├── includes/
│   ├── auth.php             Session start, require_login(), logout helper, CSRF tokens
│   ├── authorization.php    Roles, require_role(), is_admin(), is_customer()
│   ├── forbidden.php        Shared 403 Access Denied page
│   ├── header.php           Shared document head and site header
│   ├── nav.php              Navigation with only the links for the logged-in role
│   ├── footer.php           Shared footer
│   ├── db.php               PDO connection, find_gift_card(), find_customer_account()
│   ├── validation.php       Gift Card and Customer validation, h() output helper
│   ├── card-form.php        Gift Card form fields shared by add and update
│   └── not-found.php        Shared page for an invalid or nonexistent card_id
├── database/
│   ├── schema.sql           USER, ACCOUNT, GIFTCARD, REDEMPTION tables
│   ├── seed.sql             7 USER, 5 ACCOUNT, 20 GIFTCARD records
│   ├── build-db.php         Builds rewards.db from schema.sql + seed.sql (command line only)
│   └── rewards.db           SQLite database
├── tests/
│   └── validation-tests.php Gift Card and Customer validation tests (Admin only)
├── css/styles.css
├── images/gift-card.png
├── README.md
├── test-report.md
└── ai-use.txt
```

## Database

```
USER 1 ──── 0..1 ACCOUNT 1 ──── 0..* REDEMPTION *..0 ──── 1 GIFTCARD
USER 1 ──── 0..* GIFTCARD  (created_by: the Admin who added the card)
```

| Table | Purpose | Key columns |
|-------|---------|-------------|
| `USER` | Everyone who can log in | `user_id` (PK), `username` (unique), `password_hash`, `role` (`Admin`/`Customer`), `first_name`, `last_name`, `email` (unique), `created_at` |
| `ACCOUNT` | A Customer's rewards account | `account_id` (PK), `user_id` (FK → `USER`, unique), `points_balance` (≥ 0), `created_at` |
| `GIFTCARD` | Gift cards that can be redeemed (from HW3) | `card_id` (PK), `card_name`, `card_type`, `card_value`, `points_required`, `card_image`, `created_by` (FK → `USER`) |
| `REDEMPTION` | One row per redeemed gift card | `redemption_id` (PK), `account_id` (FK → `ACCOUNT`), `card_id` (FK → `GIFTCARD`), `points_redeemed`, `redemption_date` |

**Change from HW3:** in HW3 the login fields (username, password hash, role, name, email) were stored in `ACCOUNT`. HW4 moves them into the required `USER` table, and `ACCOUNT` now holds only the Customer's point balance linked by `user_id`. The HW3 people, point balances and all 20 gift cards are kept. Admins log in through `USER` but have no `ACCOUNT`, because they do not earn or redeem points.

A gift card that has already been redeemed cannot be deleted (`ON DELETE RESTRICT`), so customers' redemption history is never lost. The Delete page explains this to the Admin.

## Roles and permissions

| Function | Admin | Customer |
|----------|-------|----------|
| View Gift Card List and Gift Card Details | Yes | Yes |
| Add / Update / Delete Gift Cards | Yes | No |
| Add Customers | Yes | No |
| View own profile and account points | No | Yes |
| Redeem Gift Cards | No | Yes |

Each page calls `require_login()` or `require_role(...)` before it does anything else. A Customer who types the URL of an Admin page gets a **403 Access Denied** page, and the same happens to an Admin who opens a Customer page. The navigation only shows the links for the logged-in role, but hiding links is not the security check.

## Security summary

**Login (`authenticate.php`)**
- Looks up the user with a **prepared statement**, then checks the password with **`password_verify()`**.
- If the username does not exist, it still runs `password_verify()` against a dummy hash, so the response takes the same time either way.
- Every failure shows the same message, "Invalid username or password", so it never reveals which part was wrong.
- After a successful login it calls **`session_regenerate_id(true)`** and stores only `user_id`, `username` and `role` in the session.
- It redirects Admins to `card-list.php` and Customers to `customer-profile.php`.

**Sessions (`includes/auth.php`)**
- The session cookie is `HttpOnly` and `SameSite=Lax`. Strict mode is on and only cookies are used, never session IDs in URLs.
- A session ends after 30 minutes without activity.
- `logout.php` clears `$_SESSION`, deletes the session cookie, destroys the session and redirects to `login.php`.

**Forms**
- Every form that changes data has a **CSRF token**: add, update and delete Gift Card, Add Customer, and Confirm Redemption.

**Customer data**
- Customer pages take the customer's identity **only from the session**, never from URL or form values. Changing `?user_id=`, `?account_id=` or a `redemption_id` cannot show another customer's data.

**Add Customer**
- Validates every field on the server.
- Checks that the username and email are not already in use.
- Hashes the password with `password_hash()` and never stores it in plain text or shows it again.
- Inserts the USER and ACCOUNT rows in one transaction.

**Redemption (`process-redemption.php`)**
1. Starts the transaction with `$pdo->beginTransaction()`.
2. Loads the customer's account and the gift card, and checks the point balance.
3. Inserts the REDEMPTION record.
4. Deducts the points with `UPDATE ... WHERE points_balance >= :points`, then calls `$pdo->commit()`.

Any failure calls `$pdo->rollBack()`, so points are never deducted without a REDEMPTION record. The conditional UPDATE also stops two submits at the same moment from spending the same points twice.

**Carried over from HW3**
- Prepared statements for every query that uses a form or URL value.
- Server-side validation.
- `htmlspecialchars()` on all output through `h()`.
- 400/404 responses for bad IDs.
- POST-only deletes.
- Post/Redirect/Get after every change.

**Known limitation:** PHP's built-in server serves every file in the project folder, including `database/rewards.db`. A production server (Apache or Nginx) should keep the database outside the web root or block it.

## Use Case Traceability

| Use case | PHP page or pages | Database table or tables | Test evidence |
|----------|-------------------|--------------------------|---------------|
| View a List of Gift Cards | `card-list.php` (with `includes/header.php`, `nav.php`, `footer.php`, `db.php`) | `GIFTCARD` | Opened `card-list.php` and confirmed all 20 seeded cards appear with image, name and points, and that each name and image links to `card-details.php?card_id=…` (T02). Both roles; requires login. |
| View Details of One Gift Card | `card-details.php` | `GIFTCARD` | Opened `card-details.php?card_id=1` and confirmed Starbucks eGift shows Card ID, name, type, $25.00 and 2,500 points, with Update, Delete and Return links (T03). Both roles; Update/Delete shown to Admin only. |
| Add a Gift Card | `card-add.php`, `includes/card-form.php`, `includes/validation.php` | `GIFTCARD` | Submitted valid Gift Card data and confirmed the new record appeared on `card-list.php` with a success message (T04). Admin only (T13). |
| Update a Gift Card | `card-update.php`, `includes/card-form.php`, `includes/validation.php` | `GIFTCARD` | Opened the pre-filled form, changed the name, type, value and points, and confirmed `card-details.php` showed the new values with an "updated" message (T05). Admin only (T13). |
| Delete a Gift Card | `card-delete.php` | `GIFTCARD` | Confirmed the GET request only shows the card. Submitting without the checkbox did not delete it. A confirmed POST removed the card and returned to `card-list.php` (T06). Admin only (T13). |
| Log in to the system | `login.php`, `authenticate.php`, `includes/auth.php` | `USER` | `bsmith` / `mysecret` logged in and went to the Gift Card List. `pjones` / `acrobat` logged in and went to My Profile (T09, T10). A wrong password or unknown username showed the same general error (T11). |
| Log out of the system | `logout.php`, `includes/auth.php` | Session only | Log out returned to `login.php` with "You have been logged out." Reopening `customer-profile.php` with the old session cookie redirected to `login.php` (T12). |
| Add a new customer | `cust-add.php`, `includes/validation.php` | `USER`, `ACCOUNT` | Admin created `nadia.ob`. The USER row has a 60-character `$2y$` hash, ACCOUNT #6 was created with 3,000 points, and the new customer could log in (T14). |
| View customer profile and points | `customer-profile.php` | `USER`, `ACCOUNT`, `REDEMPTION`, `GIFTCARD` | `pjones` saw only his own name, username, email, account number and 6,000 points. Adding `?user_id=2&account_id=1` to the URL still showed his own data (T10, T13). |
| Redeem a Gift Card | `redeem.php`, `process-redemption.php` | `ACCOUNT`, `GIFTCARD`, `REDEMPTION` | Redeeming Starbucks eGift (2,500 points) created REDEMPTION #1 and changed the balance from 6,000 to 3,500 (T15). Best Buy (10,000 points) was refused with no record created and no change to the balance (T16). |

The full test steps and results are in [`test-report.md`](test-report.md).
