# How to Add Photos to Your Attendance System

To ensure photos appear correctly in your system, follow these steps:

## 1. Automatic Upload (Recommended)
The system is now configured to handle photo uploads automatically. You don't need to manually copy files into folders.

### For Students and Staff:
1. Log in to your account.
2. On the dashboard, click the **"Update Photo"** button.
3. Select your photo from your computer and click **"Upload Now"**.
4. The system will automatically:
   - Rename the file to prevent conflicts.
   - Save it in the `images/` folder.
   - Update your profile in the database.

### For Admin (Adding New Users):
1. Go to **"Manage Users"**.
2. Click **"Add New User"**.
3. Fill in the details and select a **"Profile Photo"** file.
4. When you click **"Create User"**, the photo will be saved and linked automatically.

---

## 2. Fixing Broken Team Photos (Contact Page)
If you want to use your own photos for the team members on the `contact.php` page:

1. Copy your image files (e.g., `my_photo.jpg`) into the `images/` folder of the project.
2. Open `contact.php` in a text editor.
3. Find the `$team` array (around line 34).
4. Change the `'img'` path to your filename:
   ```php
   ['name' => 'John Doe', 'role' => 'Project Manager', 'img' => 'images/my_photo.jpg', 'desc' => '...']
   ```

---

## 3. Why did the "Path Error" happen?
The error you saw (like `C:\Users\ADMIN\...`) happened because:
- **Local Paths don't work on websites**: A web browser cannot access files directly from your `C:` drive for security reasons.
- **Relative Paths are required**: The website can only see files that are inside its own folder (like `images/photo.jpg`).

**Note:** Always use the "Upload" buttons I've added to the system. They handle the paths correctly for you!
