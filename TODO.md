# GrandForm Status Update Fix - TODO

Status: In progress

## Steps from approved plan:

### 1. Update app/Http/Controllers/GrantFormController.php ✅\n- Add status fields to index() select\n\n### 2. Update app/Models/GrantForm.php ✅\n- Add 'dean_status' to fillable array

### 3. Create and run migration for dean_status column (if needed)
- php artisan make:migration add_dean_status_to_grand_forms_table
- Add column migration
- php artisan migrate

### 4. Test changes
- Update a status in admin panel
- Verify it appears in list
- Check DB with tinker

**Next step:** Implement controller edit ✅ Wait for confirmation
