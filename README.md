# PHP User Directory – Profile Update & Deactivation (MVC Project)

This project is part of the CodeStream Solutions development curriculum.  
It continues the work from the previous "Insert & Read Records" assignment by completing the CRUD cycle through **update** and **deactivate** functionality.

The application follows a simplified **MVC architecture**, uses **PDO** for secure MySQL interaction, and demonstrates real-world development workflow using **Git feature branches**.

---

## 📌 Project Features

### ✔ Registration (Create)
- Users can register with **username** and **password**.
- Data is inserted into MySQL using a prepared PDO statement.
- Users are redirected to their profile using the newly inserted `id`.

### ✔ Profile Viewing (Read)
- `profile.php?id=##` loads user data by ID.
- The view mode shows:
  - Username  
  - Password (plain text for class assignments only)
  - Navigation buttons for Edit and Deactivate

### ✔ Profile Editing (Update)
- Uses a shared partial view:  
`views/profile/partials/form-fields.php`
- Sticky form fields  
- Server-side validation performed in `UserController`
- Updates saved using PDO prepared statements
- Redirects with success messages shown via Bootstrap alerts

### ✔ Account Deactivation (Soft Delete)
- Two-step confirmation process:
1. User clicks **Deactivate Profile**
2. User is shown a confirmation page
- Soft delete implemented using an `is_blocked` column:
```sql
ALTER TABLE users ADD COLUMN is_blocked TINYINT(1) NOT NULL DEFAULT 0;
