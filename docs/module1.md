# Module 1: Account (P001) – User Management

Owner: Wong Zi Ping. Branch: `feature/usermanagement`. Use cases: UC001 (Register / Login), UC002 (Child Profile).
Source of names and attributes: `Database Part 2` data dictionary (latest). Rules: `EarlyConnectCore.md` and my section of `CorrectionSuggestion.md`.
Phase: clickable prototype (no database, migrations, models or tests yet; demo data from arrays).

## 1. Scope decisions
- Removed (team decision): email verification, password reset, account locking after failed logins, and the `address` field. Laravel's own authentication is used later, so these are not built again.
- Kept: registration with PDPA consent, login, logout, parent profile (fullName, phoneNumber), child profiles (create, list, edit).
- NGO Administrator accounts are seeded. There is no registration, profile or password page for the administrator.
- Shared contract methods `verify()` and `reset()` in `EarlyConnectCore.md` section 5 are therefore not implemented.

## 2. Use cases
**UC001 Register / Login.** A new parent fills in a registration form (full name, email, phone number, password, password confirmation) and ticks the PDPA consent box. After a successful registration the parent is sent to the login page with a success message. In the prototype, the login page has two buttons, "Enter as Parent" and "Enter as Admin", which store the role in the session. "Log out" ends the session and returns to the login page. Later (real build) the login uses email and password with the `parent` and `admin` guards.

**UC002 Child Profile.** A logged-in parent sees a list of their children, adds a child (full name, gender, date of birth), and edits a child. The parent can also edit their own full name and phone number. A parent sees only their own family.

## 3. Screens and routes (route names start with `account.`)
| Screen (view in `resources/views/account/`) | Method and URL | Route name | Controller method |
|---|---|---|---|
| register.blade.php | GET /register | account.register | AccountController@showRegister |
| (form post) | POST /register | account.register.store | AccountController@register |
| login.blade.php | GET /login | account.login | AccountController@showLogin |
| (button) | POST /login/parent | account.login.parent | AccountController@login |
| (button) | POST /login/admin | account.login.admin | AccountController@login |
| (button) | POST /logout | account.logout | AccountController@logout |
| dashboard.blade.php | GET /dashboard | account.dashboard | AccountController@dashboard |
| profile/edit.blade.php | GET /profile | account.profile.edit | ProfileController@editParent |
| (form post) | PUT /profile | account.profile.update | ProfileController@updateParent |
| children/index.blade.php | GET /children | account.children.index | ProfileController@indexChildren |
| children/form.blade.php | GET /children/create | account.children.create | ProfileController@createChild |
| (form post) | POST /children | account.children.store | ProfileController@storeChild |
| children/form.blade.php | GET /children/{childID}/edit | account.children.edit | ProfileController@editChild |
| (form post) | PUT /children/{childID} | account.children.update | ProfileController@updateChild |

All routes are in `routes/modules/account.php`. Controllers are in `app/Http/Controllers/Account/`, form requests in `app/Http/Requests/Account/`. Profile and children routes use the login middleware (parent role). Every `{childID}` is checked to belong to the logged-in parent.

## 4. Validation and business rules (names from the data dictionary)
| Field | Rule |
|---|---|
| fullName (Parent, Child) | required, text, max 100 characters |
| email | required, valid email, lowercase, unique among parents |
| password | required, at least 8 characters with a letter and a number, entered twice; stored as a salted hash (`hashed` cast) |
| phoneNumber | required, valid Malaysian mobile number, for example `^(\+?60|0)1[0-9]{8,9}$` |
| consentGiven | required, must be ticked (PDPA) |
| gender | required, Male or Female |
| dateOfBirth | required, valid date, not in the future (age 16 to 30 months is checked by Screening, not here) |

- A child belongs to exactly one parent (Registers, 1..1 to 0..*).
- The login email cannot be changed on the profile page.
- Child profiles are not deleted.
- Login error message is the same for a wrong email and a wrong password.

## 5. Methods (class and method names)
- `AccountController`: `showRegister`, `register`, `showLogin`, `login`, `logout`
- `ProfileController`: `editParent`, `updateParent`, `indexChildren`, `createChild`, `storeChild`, `editChild`, `updateChild`
- Models (real build): `ParentUser` (table `parents`), `NGOAdmin` (table `ngo_admins`), `Child` (table `children`). `ParentUser` hasMany `Child`.
- Middleware (replaces AccessChecker): `auth:parent`, `auth:admin`. No repository classes.
- Prototype data: demo parents and children in `app/Support/DemoData.php`.

## 6. Checks that prove it works (prototype: click-through)
1. /register: empty form shows errors; a valid form redirects to /login with a success message.
2. /login: "Enter as Parent" goes to the parent pages; "Enter as Admin" goes to the admin pages; "Log out" returns to /login.
3. /children lists the demo children; Add and Edit buttons open the form; submit redirects with a success message.
4. Opening /children/{id}/edit of a child that is not in the demo parent's family shows "not found".
5. /profile can change full name and phone number; the email field is read-only.
6. No dead buttons and no error page in UC001 and UC002.

Later (real build) feature tests: `tests/Feature/Account/RegisterTest`, `LoginTest`, `ChildProfileTest`, `ProfileOwnershipTest`.

## 7. PM decisions (answered on PR #12)
1. Account builds the parent dashboard (`account.dashboard`); Reporting builds the admin dashboard.
2. Demo data goes into `app/Support/DemoData.php` (P001 section added).
3. NGOAdmin is linked to children (Views), as suggested by Dr Rozilawati. No screen in P001 yet.
4. Login rate limit is wanted but not implemented yet.
5. Do not use the `{U}` notation in the documents (not in the syllabus). The unique-email rule stays.
6. Demo logins: parent `test` / `password`, NGO admin `admin` / `password`.
