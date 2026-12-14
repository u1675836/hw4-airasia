# HW3 & 4 Test Report – AirAsia Rewards Redemption System (HW3 + HW4)

**Tester:** Samuel Nsimba
**Environment:** PHP 8.3 built-in server (`php -S 0.0.0.0:8000`), SQLite database `database/rewards.db`
**HW3 starting data:** fresh database built from the HW3 `schema.sql` and `seed.sql` (5 ACCOUNT, 20 GIFTCARD records).
**HW4 starting data:** fresh database built from the HW4 `schema.sql` and `seed.sql` (7 USER, 5 ACCOUNT, 20 GIFTCARD, 0 REDEMPTION records). In HW4, tests T01–T08 were rerun while logged in as Admin `bsmith`, and they still pass.

## Summary

| Test ID | Test | Status |
|---------|------|--------|
| T01 | Validation test harness | Pass |
| T02 | View Gift Card List | Pass |
| T03 | View Gift Card Details | Pass |
| T04 | Add Gift Card | Pass |
| T05 | Update Gift Card | Pass |
| T06 | Delete Gift Card | Pass |
| T07 | Invalid or altered input handling | Pass |
| T08 | Invalid Gift Card identifier handling | Pass |
| T09 | Admin login | Pass |
| T10 | Customer login | Pass |
| T11 | Invalid login | Pass |
| T12 | Unauthenticated page access and logout | Pass |
| T13 | Customer attempts Admin page access | Pass |
| T14 | Add Customer | Pass |
| T15 | Successful redemption | Pass |
| T16 | Insufficient point redemption | Pass |
| T17 | Redemption rollback when a step fails | Pass |

---

## HW3 tests (rerun in HW4 as Admin)

## T01 – Validation test harness

- **Steps and input:** Opened `/tests/validation-tests.php`. The page runs `validate_gift_card()` on 13 test inputs and `validate_card_id()` on 6 IDs. It does not connect to the database. The inputs include the five required cases:
  - valid data
  - blank Card Name
  - altered Card Type (`Gaming`)
  - zero and negative Card Value
  - invalid Points Required (`25.5`, `0`, `-100`, `ten`)
- **Expected result:** Valid data passes and every invalid input fails, with each row marked PASS. The GIFTCARD row count stays at 20.
- **Actual result:** "19 of 19 tests passed." Every row showed **PASS**. The GIFTCARD count was still 20 after loading the page.
- **HW4 retest:** 13 Customer validation tests were added (blank or short username, SQL text in the username, short password, password without a number, passwords that do not match, HTML in a name, invalid email, and negative or decimal starting points). The page now requires an Admin login and shows "32 of 32 tests passed." 
- **Status:** **Pass**

## T02 – View Gift Card List

- **Steps and input:** Opened `/card-list.php`.
- **Expected result:** All 20 Gift Cards appear with image, Card Name and Points Required. Each name and image links to `card-details.php?card_id=…`, and there is a link to `card-add.php`.
- **Actual result:** 20 cards were shown in alphabetical order, starting with AirAsia Flight Voucher at 9,000 points. Each image and name linked to the matching `card_id`. The "+ Add Gift Card" button and the "Add Gift Card" navigation link both opened `card-add.php`.
- **Status:** **Pass**

## T03 – View Gift Card Details

- **Steps and input:** Clicked "Starbucks eGift" on the list, which opened `/card-details.php?card_id=1`.
- **Expected result:** A read-only view of Card ID, Card Name, Card Type, Card Value and Points Required, with links to Update, Delete and the Gift Card List.
- **Actual result:** The page showed Card ID 1, Starbucks eGift, Food & Beverage, $25.00 and 2,500. The "Update Gift Card" link pointed to `card-update.php?card_id=1` and "Delete Gift Card" to `card-delete.php?card_id=1`. "Return to Gift Card List" went back to the list.
- **Status:** **Pass**

## T04 – Add Gift Card

- **Steps and input:** Opened `/card-add.php` and confirmed there is no Card ID field. Submitted:
  - Card name: `Test Card <b>X</b>`
  - Type: Travel
  - Value: 12.50
  - Points: 1250
  - Image: gift-card.png
- **Expected result:** The record is inserted with a prepared statement and the browser is redirected to `card-list.php` with a success message. The new card appears in the list, and the HTML in its name is displayed as text.
- **Actual result:** The server responded with a 302 redirect to `card-list.php?status=added`. "The gift card was added." was shown and the list now had 21 cards. The name displayed literally as `Test Card <b>X</b>`, because the HTML was escaped to `&lt;b&gt;` and not run. The new card got `card_id` 21.
- **Status:** **Pass**

## T05 – Update Gift Card

- **Steps and input:** From the details page of card 21, clicked "Update Gift Card" (`/card-update.php?card_id=21`). Checked that the form was pre-filled: name, Travel selected, value `12.50` and points 1250. Changed the values to:
  - Name: `Test Card Updated`
  - Type: Shopping
  - Value: 30
  - Points: 3000
- **Expected result:** The record is updated with a prepared statement and the details page shows the new values.
- **Actual result:** The server redirected to `card-details.php?card_id=21&status=updated`. The page showed "The gift card was updated. The new details are shown below." along with Test Card Updated, Shopping, $30.00 and 3,000.
- **Status:** **Pass**

## T06 – Delete Gift Card

- **Steps and input:**
  1. From card 21, clicked "Delete Gift Card", which loads the page with GET.
  2. Clicked "Delete Gift Card" without ticking the confirmation box. Browser validation was bypassed for this step.
  3. Ticked the box and submitted.
- **Expected result:** The GET request only displays the card. An unconfirmed POST does not delete it. A confirmed POST deletes the card and returns to `card-list.php`.
- **Actual result:**
  - GET showed "You are about to permanently delete this gift card" with the card details, and the card was still in the database.
  - The unconfirmed POST showed "Please tick the confirmation box to delete this gift card", and the card was not deleted.
  - The confirmed POST redirected to `card-list.php?status=deleted` and showed "The gift card was deleted." The list was back to 20 cards, and `card-details.php?card_id=21` now returns 404 "No gift card exists with that ID".
- **Status:** **Pass**

## T07 – Invalid or altered input handling

- **Steps and input:** The browser's `required`, `min`, `step` and dropdown limits were bypassed in two ways: with browser DevTools (`form.noValidate = true`) and with direct POST requests using `curl`.
  1. Add form: Card name blank, Card type `Gaming` (not in the dropdown), Card value `-5`, Points required `2.5`, Card image `../x`.
  2. Update form for card 1: Card value `0`, Points required `0`.
- **Expected result:** The server rejects each invalid field, shows helpful messages next to the fields and at the top, keeps the user's other entries, and does not change the database.
- **Actual result:**
  1. The add form showed: "Card name is required.", "Card type is not an allowed value.", "Card value must be greater than 0.", "Points required must be a whole number." and "Please choose a valid card image." Nothing was inserted.
  2. The update form showed: "Card value must be greater than 0." and "Points required must be greater than 0." Card 1 still had its original Food & Beverage, $25.00 and 2,500 values.
- **Status:** **Pass**

## T08 – Invalid Gift Card identifier handling

- **Steps and input:** Requested the pages with bad IDs:
  - `card-details.php?card_id=` with `abc`, `0`, `-3`, `999`, `1 OR 1=1` and an empty value
  - `card-update.php?card_id=xyz`
  - `card-delete.php?card_id=999`
  - a POST to `card-delete.php` with `card_id=abc&confirm=yes`
- **Expected result:** No PHP errors and no query runs with a bad ID. Invalid IDs show "missing or invalid", and valid but nonexistent IDs show "No gift card exists". Both give a link back to the list, and no record changes.
- **Actual result:**
  - `abc`, `0`, `-3`, `1 OR 1=1`, the empty value and `xyz` returned **400** with "The gift card ID is missing or invalid."
  - `999` returned **404** with "No gift card exists with that ID."
  - The delete POST with `abc` returned 400 and deleted nothing.
  - The server log showed no warnings or errors, and the GIFTCARD count stayed at 20.
- **Status:** **Pass**

---

## Defects found and fixed

| # | Problem found | Fix | Retest |
|---|---------------|-----|--------|
| D1 | When updating a card, the value field showed `12.5` and not `12.50`, because SQLite returns the REAL value without trailing zeros. | `includes/card-form.php` now formats stored numeric values with `number_format(…, 2, '.', '')`. | T05: the form now shows `12.50`. **Pass** |
| D2 | A negative Card Value (`-5`) gave the message "must be a number with up to 2 decimal places", which did not explain the actual problem. | The number patterns in `validate_card_value()` and `validate_points_required()` now accept a leading minus sign, so the "greater than 0" check runs and gives the right message. | T07: shows "Card value must be greater than 0." T01 still 19/19. **Pass** |
| D3 | The `sqlite3` command was not installed in the test environment, so the database could not be built from the SQL files. | Added `database/build-db.php`, which runs `schema.sql` and `seed.sql` through PDO. | The database rebuilt with 5 ACCOUNT and 20 GIFTCARD records. **Pass** |

---

## HW4 tests

## T09 – Admin login

- **Steps and input:** Opened `/` (redirected to `login.php`). Entered username `bsmith` and password `mysecret`, then clicked Log In.
- **Expected result:** The Admin logs in and goes to the Admin starting page.
- **Actual result:**
  - `authenticate.php` redirected (302) to `card-list.php`, which showed the 20 gift cards.
  - The navigation showed Gift Card List, Add Gift Card, Add Customer, "bsmith (Admin)" and Log out.
  - The session cookie value changed between the login page and after login, which shows `session_regenerate_id(true)` ran. The cookie is marked HttpOnly.
- **Status:** **Pass**

## T10 – Customer login

- **Steps and input:** Logged in with username `pjones` and password `acrobat`.
- **Expected result:** The Customer logs in and goes to the Customer starting page.
- **Actual result:**
  - Redirected to `customer-profile.php`, which showed Pat Jones, username `pjones`, `pjones@example.com`, rewards account #5 and **6,000** available points.
  - The navigation showed My Profile, Gift Card List, Redeem Gift Card, "pjones (Customer)" and Log out, with no Admin links.
  - The HW3 accounts `admin` / `Admin#2024` and `aisha.r` / `Member#2024` also logged in and went to the correct page for their role.
- **Status:** **Pass**

## T11 – Invalid login

- **Steps and input:** Tried three logins:
  1. Correct username with a wrong password: `bsmith` / `wrong`.
  2. Unknown username: `nobody` / `mysecret`.
  3. SQL injection text as the username: `' OR 1=1 --`.
  Also opened `authenticate.php` with GET.
- **Expected result:** Login fails safely, no session is created, and the message does not say whether the username or the password was wrong.
- **Actual result:**
  - All three logins redirected to `login.php?status=failed` and showed the same message: "Invalid username or password. Please try again."
  - The typed username was kept in the form. The password was not.
  - No protected page could be opened afterwards.
  - GET on `authenticate.php` redirected to `login.php`.
- **Status:** **Pass**

## T12 – Unauthenticated page access and logout

- **Steps and input:**
  1. Without logging in, requested every protected page directly: `card-list.php`, `card-details.php?card_id=1`, `card-add.php`, `card-update.php?card_id=1`, `card-delete.php?card_id=1`, `cust-add.php`, `customer-profile.php`, `redeem.php`, `process-redemption.php` (GET and POST), `index.php` and `tests/validation-tests.php`.
  2. Logged in as `pjones`, clicked Log out, then reopened `customer-profile.php` using the old session cookie.
- **Expected result:** Every protected page redirects to `login.php` and shows no protected content. After logout, the old session cannot open a protected page.
- **Actual result:**
  - Every request returned **302 → `login.php`** with an empty body (0 bytes of page content).
  - Log out returned to `login.php?status=loggedout` with "You have been logged out."
  - Reusing the old cookie on `customer-profile.php` redirected to `login.php`.
- **Status:** **Pass**

## T13 – Customer attempts Admin page access

- **Steps and input:**
  1. Logged in as `pjones` and typed the Admin URLs directly: `card-add.php`, `card-update.php?card_id=1`, `card-delete.php?card_id=1`, `cust-add.php` and `tests/validation-tests.php`.
  2. Sent direct POST requests to `card-add.php` (a new card) and `card-delete.php` (`card_id=1&confirm=yes`).
  3. Checked that the card details page has no Update or Delete buttons for a Customer.
  4. Opened `customer-profile.php?user_id=2&account_id=1`.
  5. Reverse check: logged in as `bsmith` and opened `customer-profile.php`, `redeem.php` and a POST to `process-redemption.php`.
- **Expected result:**
  - The Customer is denied every Admin-only page, even by typed URL or direct POST, and nothing changes.
  - The Customer cannot see another customer's profile.
  - The Admin is denied the Customer-only pages.
- **Actual result:**
  - Every Customer request returned **403** with the "Access denied" page. GIFTCARD still had 20 rows and REDEMPTION still had 0.
  - The details page showed only "Redeem this Gift Card", with no Update or Delete buttons.
  - The profile URL with `?user_id=2&account_id=1` still showed `pjones` and 6,000 points, not Aisha's account.
  - The Admin got **403** on all three Customer pages.
- **Status:** **Pass**

## T14 – Add Customer

- **Steps and input:**
  1. Logged in as `bsmith` and opened `cust-add.php`.
  2. Submitted invalid data: blank first name, last name `<b>x</b>`, email `bad`, username `pjones`, password `short`, starting points `-1`.
  3. Submitted `PJONES` (the existing username in different letter case) with otherwise valid data.
  4. Submitted valid data: Nadia O'Brien, `Nadia.OBrien@example.com`, username `nadia.ob`, password `Travel2026` entered twice, 3,000 starting points.
  5. Logged in as `nadia.ob`.
- **Expected result:**
  - Invalid data is rejected on the server, and a duplicate username is refused.
  - Valid data creates a USER with role Customer and a hashed password, plus a linked ACCOUNT.
  - The plain text password is never stored or shown.
- **Actual result:**
  - The invalid submission listed five errors (password length, first name required, last name characters, invalid email, negative points). Nothing was inserted.
  - `PJONES` showed "That username is already in use. Please choose another." The page HTML did not contain the submitted password.
  - The valid submission redirected to `cust-add.php?created=8` and showed: "Customer Nadia O'Brien was created with username nadia.ob, rewards account #6 and 3,000 points. The password was stored as a secure hash."
  - The database had USER #8 (`nadia.ob`, role Customer, email stored in lower case) with a 60-character `$2y$10$` hash, and ACCOUNT #6 linked by `user_id` with 3,000 points.
  - No `password_hash` value contained the text `Travel2026`.
  - `nadia.ob` logged in and saw 3,000 points on My Profile.
- **Status:** **Pass**

## T15 – Successful redemption

- **Steps and input:**
  1. Logged in as `pjones` (6,000 points) and opened Redeem Gift Card.
  2. Selected Starbucks eGift ($25.00, 2,500 points). The confirmation page showed the name, value, points required, available points and "Balance after redemption: 3,500".
  3. Clicked Confirm Redemption.
  4. Also checked that a POST without the CSRF token is rejected.
- **Expected result:** A REDEMPTION record is created and the Customer's points drop by 2,500, in one transaction. The confirmation shows the card and the new balance.
- **Actual result:**
  - The POST without a token returned 400 and changed nothing.
  - The confirmed POST redirected to `redeem.php?redemption_id=1`, which showed "Your gift card was redeemed successfully", Starbucks eGift, $25.00, 2,500 points used and an **updated point balance of 3,500 points**.
  - In the database: REDEMPTION row `1 | account 5 | card 1 | 2500` and ACCOUNT 5 `points_balance = 3500`.
  - My Profile listed the redemption.
  - Aisha (`aisha.r`) opening `redeem.php?redemption_id=1` got 404 "That redemption could not be found in your account".
  - A form sent with an extra `account_id=1&user_id=2` still charged only pjones's account 5.
- **Status:** **Pass**

## T16 – Insufficient point redemption

- **Steps and input:**
  1. As `pjones` with 3,500 points, selected Best Buy Gift Card (10,000 points).
  2. Bypassed the page and sent the POST to `process-redemption.php` directly with `card_id=10`.
- **Expected result:** A helpful error appears. No REDEMPTION record is created and the points do not change.
- **Actual result:**
  - The confirmation page showed "You need 6,500 more points to redeem this gift card" with no Confirm button.
  - The direct POST redirected to `redeem.php?card_id=10&error=insufficient`, which showed "You do not have enough points to redeem this gift card. No points were deducted."
  - REDEMPTION still had 1 row, and the balance was still 3,500.
- **Status:** **Pass**

## T17 – Redemption rollback when a step fails

- **Steps and input:**
  1. To prove the transaction, a temporary SQLite trigger was added that makes every `UPDATE ACCOUNT` fail. With the trigger in place, the ACCOUNT update fails after the REDEMPTION insert has already run.
  2. As `pjones` (1,700 points), redeemed Grab Ride Voucher (1,200 points), then removed the trigger.
  3. Separately, sent three Confirm Redemption requests for the same card at the same time.
- **Expected result:**
  - The whole transaction rolls back, so there is no REDEMPTION record and no deduction.
  - With three requests at once, only one can be paid from 1,700 points.
- **Actual result:**
  - With the trigger: redirected to `redeem.php?card_id=19&error=failed`, which showed "The redemption could not be completed. No points were deducted." REDEMPTION stayed at 2 rows and the balance stayed at 1,700. The server log recorded "Redemption failed: … simulated failure".
  - Three requests at once: one succeeded (redemption #3) and two showed the insufficient-points message. The balance ended at 500, and only one REDEMPTION row exists for card 19.
- **Status:** **Pass**

## Additional HW4 checks

- **HW3 CRUD still works for Admin.** Add, update and delete of a test card all succeeded. The new card's `created_by` was set to `bsmith`'s user_id (6). Invalid update data showed 5 field errors. Bad card IDs still returned 400 or 404. Every form without a CSRF token returned 400.
- **Redeemed cards are protected.** Deleting a gift card that has redemptions sends the Admin back to the card with "This gift card has already been redeemed by customers, so it cannot be deleted." The card and its history stay in the database.
- **No PHP warnings, notices or errors** appeared in the server log during testing.

## HW4 defects found and fixed

| # | Problem found | Fix | Retest |
|---|---------------|-----|--------|
| D4 | `tests/validation-tests.php` is one folder down, so the shared `require_login()` redirect to `login.php` pointed to `tests/login.php`, which does not exist. | The test page does its own login check and redirects to `../login.php`. | Opening it logged out goes to the real login page. A Customer gets 403. An Admin sees 32/32. **Pass** |
| D5 | Once a gift card was redeemed, deleting it would fail with a foreign key error from the REDEMPTION table. | `card-delete.php` counts the card's redemptions first and explains why the card cannot be deleted. | Deleting card 1 after T15 shows the message, and the card is kept. **Pass** |
| D6 | The first version of `database/build-db.php` could be opened in the browser, which would reset the database and all passwords. | The script now only runs from the command line (`PHP_SAPI` check). It returns 403 in the browser. | **Pass** |
