# Links for Testing (Phase 0 Prototype — Module 1 & Module 3 Integration)

**Base URL:**
- Laragon Virtual Host: `http://earlyconnect-grp7.test`
- Artisan Server (fallback): `http://127.0.0.1:8000`

*(Replace `http://earlyconnect-grp7.test` with `http://127.0.0.1:8000` if running `php artisan serve`.)*

---

## 1. Parent Role Flow (UC001, UC002 & UC005)

| Step | Module | Screen / Action | URL | Expected Result |
|---|---|---|---|---|
| 1 | P001 (Account) | Login Page | `http://earlyconnect-grp7.test/login` | Displays **Enter as Parent** and **Enter as Admin** buttons. |
| 2 | P001 (Account) | Registration Page | `http://earlyconnect-grp7.test/register` | Submits parent registration with PDPA consent and redirects to `/login`. |
| 3 | P001 (Account) | Parent Dashboard | `http://earlyconnect-grp7.test/dashboard` | Loads parent dashboard after clicking **Enter as Parent**; sidebar links work. |
| 4 | P001 (Account) | Parent Profile | `http://earlyconnect-grp7.test/profile` | Displays parent profile edit form (email read-only). |
| 5 | P001 (Account) | Child Profiles List | `http://earlyconnect-grp7.test/children` | Lists demo children; **Add** (`/children/create`) and **Edit** buttons work. |
| 6 | P003 (Reporting) | My Reminders | `http://earlyconnect-grp7.test/reporting/reminders` | Displays child screening reminders; toggling ON/OFF, changing date/time/method, and clicking **Save changes** flashes a success banner. Clicking **Test Send** flashes `"Prototype only"`. |
| 7 | P001 (Account) | Logout | Sidebar **Logout** button (`POST /logout`) | Clears session role and redirects back to `/login`. |

---

## 2. NGO Admin Role Flow (UC001 & UC006)

| Step | Module | Screen / Action | URL | Expected Result |
|---|---|---|---|---|
| 1 | P001 (Account) | Login Page | `http://earlyconnect-grp7.test/login` | Click **Enter as Admin** to store the `admin` role in session. |
| 2 | P003 (Reporting) | NGO Statistics Dashboard | `http://earlyconnect-grp7.test/reporting/dashboard` | Displays KPI cards, Quarter goal gauge, Clients list, ASD Detection Trends chart, Support Tickets, Top states, and Contact Hub. |
| 3 | P003 (Reporting) | Screening Records (Admin) | `http://earlyconnect-grp7.test/reporting/records` | Displays completed screening records table; filtering by `All`, `Low`, `Moderate`, or `High` updates visible rows. |
| 4 | P003 (Reporting) | Export PDF | `http://earlyconnect-grp7.test/reporting/export/pdf` | Redirects back with flash message: `"Prototype only: PDF report export is disabled until Phase 1."` |
| 5 | P003 (Reporting) | Export Excel | `http://earlyconnect-grp7.test/reporting/export/excel` | Redirects back with flash message: `"Prototype only: EXCEL report export is disabled until Phase 1."` |
| 6 | P001 (Account) | Logout | Sidebar **Logout** button (`POST /logout`) | Clears session role and redirects back to `/login`. |

---

## 3. Phase 0 Sign-Off Checklist
- [ ] All sidebar links (`Dashboard`, `Child Profiles`, `Reminders`, `Logout`) navigate between Module 1 and Module 3 without 404 or view errors.
- [ ] All forms redirect with visible flash messages (no database connection errors).
- [ ] All Risk Level badges and filters use `Low`, `Moderate`, and `High`.
- [ ] All screening views include the disclaimer: *"Screening results only, not a diagnosis."*