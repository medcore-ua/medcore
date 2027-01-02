# medcore-bridge

Laravel 12 integration for `medcore-core`. Requires MySQL or MariaDB.
Data access stays on Doctrine ORM; there are no Eloquent models.

The service provider is auto-discovered.

```bash
php artisan vendor:publish --tag=medcore-config
php artisan medcore:migrate
```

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
