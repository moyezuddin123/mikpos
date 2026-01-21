# Reseller Management Feature

## Overview

This feature allows administrators to create reseller accounts, assign packages to resellers, and enable resellers to generate and manage vouchers for their assigned packages.

## Database Changes

The following tables are added/modified:

1. **users table** - Added `role` field (ENUM: 'admin', 'reseller')
2. **packages table** - Stores package definitions (NEW)
3. **reseller_packages table** - Maps packages to resellers with custom pricing (NEW)
4. **vouchers table** - Tracks generated vouchers (NEW)

## Installation

1. Run database migrations:
   ```bash
   php spark migrate
   ```

## For Administrators

### Creating a Reseller

1. Log in as admin
2. Navigate to **Reseller Management > Resellers**
3. Click **Add Reseller**
4. Fill in the username, email, and password
5. Click **Create Reseller**

### Creating Packages

1. Navigate to **Reseller Management > Packages**
2. Click **Add Package**
3. Fill in:
   - Package Name
   - Package Type (Hotspot or PPPoE)
   - Profile Name (must match MikroTik profile)
   - Price
   - Validity (days)
   - Description (optional)
4. Click **Create Package**

### Assigning Packages to Resellers

1. Navigate to **Reseller Management > Resellers**
2. Click **Manage Packages** for a reseller
3. Select a package from the dropdown
4. Enter the reseller price (the price reseller will pay)
5. Click **Assign**

### Viewing All Vouchers

1. Navigate to **Reseller Management > Vouchers**
2. View all vouchers created by admins and resellers

## For Resellers

### Logging In

1. Navigate to the login page
2. Enter your reseller credentials
3. You will be redirected to the reseller dashboard

### Generating Vouchers

1. From the dashboard, click **Generate Vouchers** for a package
2. Enter the number of vouchers to generate
3. Click **Generate**
4. Vouchers will be created with unique codes

### Viewing Your Vouchers

1. Navigate to **My Vouchers** from the sidebar
2. View all vouchers you've generated
3. See voucher codes, usernames, passwords, and status

## Voucher Status

- **unused** - Voucher generated but not sold/used
- **sold** - Voucher has been sold to a customer
- **active** - Voucher is currently in use
- **expired** - Voucher validity period has expired

## API Endpoints

### Admin Endpoints (requires admin session)

- `GET /u/resellers` - List all resellers
- `GET /u/add_reseller` - Show add reseller form
- `POST /u/do_add_reseller` - Create new reseller
- `POST /u/do_delete_reseller` - Delete reseller
- `GET /u/packages` - List all packages
- `GET /u/add_package` - Show add package form
- `POST /u/do_add_package` - Create new package
- `POST /u/do_delete_package` - Delete package
- `GET /u/reseller_packages/{id}` - Manage reseller packages
- `POST /u/do_assign_package` - Assign package to reseller
- `POST /u/do_remove_reseller_package` - Remove package from reseller
- `GET /u/vouchers` - View all vouchers

### Reseller Endpoints (requires reseller session)

- `GET /r/dashboard` - Reseller dashboard
- `GET /r/vouchers` - View reseller's vouchers
- `POST /r/do_generate_vouchers` - Generate new vouchers

## Security Considerations

1. **Authentication** - All endpoints check for valid session
2. **Authorization** - Resellers can only see their own data
3. **Password Hashing** - Passwords are MD5 hashed (consider upgrading to bcrypt)
4. **Input Validation** - Form inputs are validated before processing

## Future Enhancements

1. Add commission tracking for resellers
2. Add voucher sales reporting
3. Add bulk voucher operations
4. Add voucher expiration automation
5. Add reseller performance analytics
6. Upgrade password hashing from MD5 to bcrypt
7. Add API authentication for external integrations

## Troubleshooting

### Reseller cannot log in
- Ensure the user has `role = 'reseller'` in the database
- Verify credentials are correct

### Cannot generate vouchers
- Ensure reseller has packages assigned
- Check that router_id is set in session
- Verify database connections

### Vouchers not appearing
- Check `reseller_id` matches logged-in reseller
- Verify vouchers table has records

## Support

For issues or questions, please open an issue on the GitHub repository.
