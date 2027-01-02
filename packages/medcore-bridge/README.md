# medcore-bridge

Laravel 12 integration for `medcore-core`. Requires MySQL or MariaDB.
Data access stays on Doctrine ORM; there are no Eloquent models.

The service provider is auto-discovered.

```bash
php artisan vendor:publish --tag=medcore-config
php artisan medcore:migrate
```

MedCore data and locks use Laravel cache stores. `MEDCORE_CACHE_STORE` and
`MEDCORE_LOCK_STORE` select stores from `config/cache.php`; when unset, each
uses Laravel's default store. Doctrine metadata uses the PSR-6 backend selected
by `MEDCORE_DOCTRINE_CACHE_DSN` (defaults to `filesystem`).

Use the users table for authentication:

```php
// config/auth.php
'providers' => ['users' => ['driver' => 'medcore']],
```

Authorization goes through the Gate. Wrap array subjects, or Laravel spreads them into arguments:

```php
Gate::allows('PATIENT_VIEW', $patientId);
Gate::allows('PATIENT_VIEW', [$patientArray]);
```

## Not provided

- HTTP controllers, routes and views.
- Two-factor authentication. Accounts with MFA enabled are refused at login.
- "Remember me" and password rehashing.
- Appointment and patient workflow guards, which live in the Symfony application.
- Export services and API serializers.

Without a web session, stock movements are attributed to no patient.
