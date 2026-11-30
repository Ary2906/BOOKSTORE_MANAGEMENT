# Deploying to Vercel (container)

## Before deploying
1. Add your `css/`, `js/` and `uploaded_img/` folders to the project.
2. Create an online MySQL database and import `shop_db.sql` into it.
   For an existing database, use `upgrade_existing_db.sql`.

## Vercel environment variables
| Name | Value |
|---|---|
| DB_HOST | database host |
| DB_PORT | database port (usually 3306) |
| DB_USER | database user |
| DB_PASS | database password |
| DB_NAME | database name |
| DB_SSL  | `true` if your provider requires SSL |
| DB_SSL_CA | optional path to the provider's CA certificate |

Never commit these values to GitHub.

## Creating an admin
Public sign-up only creates customers. Register normally, then run in your database:

    UPDATE users SET user_type = 'admin' WHERE email = 'you@example.com';

Also check for admin accounts you do not recognise:

    SELECT id, name, email FROM users WHERE user_type = 'admin';

## Known limitation
Covers uploaded through the admin panel are saved inside the container and
will be lost when it restarts or scales. Images committed in `uploaded_img/`
are fine. Connect object storage (such as Vercel Blob) before relying on uploads.
