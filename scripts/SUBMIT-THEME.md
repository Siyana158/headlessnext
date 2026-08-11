# WordPress.org theme resubmission — HeadlessNext 1.0.6

Your ticket is **#283692** (status: reviewing). Updates go to **SVN**, not a new ZIP upload.

## Done for you

- [x] Fixes in theme source (keyboard nav + title overflow)
- [x] ZIP built: `headlessnext\dist\headlessnext-1.0.6.zip`
- [x] SVN checkout: `C:\xampp\htdocs\headlessnext-svn\headlessnext`
- [x] Version folder `1.0.6` copied and `svn add` staged locally

## You must do (needs WordPress.org password)

### 1. SVN commit (2 minutes)

Open **PowerShell** and run:

```powershell
$svn = "C:\Program Files\SlikSvn\bin\svn.exe"
cd C:\xampp\htdocs\headlessnext-svn\headlessnext
& $svn status
& $svn commit -m "Release 1.0.6: keyboard submenu navigation and long title overflow"
```

When prompted:

- **Username:** your WordPress.org username (`aarudhnextgen`)
- **Password:** your WordPress.org **application password** (not your login password)

Create application password: https://profiles.wordpress.org/me/profile/edit/group/3/

### 2. Trac comment

Open: https://themes.trac.wordpress.org/ticket/283692

Paste:

```
Hi @bijayyadav,

Thank you for the review feedback. Version 1.0.6 is now in the theme SVN (folder 1.0.6):

- Keyboard navigation: submenus stay open via CSS :focus-within on the parent menu item; removed the JS blur handler that hid submenus before child links could receive Tab focus.
- Long titles: overflow-wrap / word-break on entry, page, archive, site title, and post-navigation titles so content does not cause horizontal scrolling.

Ready for re-review. Thank you.
```

Optional: attach `C:\xampp\htdocs\headleespro\headlessnext\dist\headlessnext-1.0.6.zip` to the ticket.

### 3. Rebuild ZIP later

```powershell
cd C:\xampp\htdocs\headleespro\headlessnext
powershell -ExecutionPolicy Bypass -File scripts\build-theme-zip.ps1
```

### 4. Sync source → SVN folder later

```powershell
powershell -ExecutionPolicy Bypass -File scripts\sync-to-svn.ps1
```

## Note: review SVN layout

This repo uses version folders (`1.0.5`, `1.0.6`, …) not `trunk/` until the theme is live on wordpress.org/themes.
