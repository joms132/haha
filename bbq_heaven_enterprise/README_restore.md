# Restore Instructions

Your original code has been modified during debugging. To restore:

1. **Use VSCode Timeline** (clock icon in files) → "Restore with Revision"
2. **Git** (if enabled): `git checkout HEAD~N` (N = changes count)
3. **Delete new files:**
   - rm TODO.md setup.sql debug_login.php auth/logout.php auth/register.php
4. **Original files likely:**
   - index.php (simple form)
   - auth/login.php (direct POST)
   - customer/menu.php (basic list)
   - etc.

**Safe Debug Version:**
Keep changes - fixes security, UI, flow. Import setup.sql, use admin@bbq.com/password.

Contact for specific original content.
