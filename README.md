# Aurora Framework

## Superadmin sessions

Each superadmin login creates a separate row in `core_superadmin_sessions` with
a session identifier hash and an expiration time. During initial setup or an
upgrade where the table is still missing, sign in through the admin panel and
run the database update in the same browser. Keep the PHP session cookie until
the first authenticated request after the table is created. That request moves
the session into the database, preserving the token and its original expiration.
Database connection and query errors do not enable temporary sign-in.

`SuperAdminAuthTokenExpirationLifetimeDays` sets an absolute lifetime for new
superadmin sessions (default and minimum 1 day). Logout revokes the current session.
After upgrading from a version without this store, superadmins must sign in again,
including API clients. Expired rows are removed on subsequent admin logins.

`StoreAuthTokenInDB` is deprecated and applies only to non-superadmin sessions.
Existing installations retain their configured behavior. `UsedDevices` and
`AuthTokenExpirationLifetimeDays` continue to apply to their existing user flows.

# Development
This repository has a pre-commit hook. To make it work you need to configure git to use the particular hooks folder.

`git config --local core.hooksPath .githooks/`

# Licensing
This package is licensed under AGPLv3 license or Afterlogic Software License if commercial version of the product was purchased.
