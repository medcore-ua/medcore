# medcore-bundle

Symfony 7.4 integration for `medcore-core`.

Register the bundle:

```php
// config/bundles.php
MedCore\Bundle\MedCoreBundle::class => ['all' => true],
```

It adds the Doctrine mappings, the migrations path and the role hierarchy, registers repositories,
services and listeners, and exposes the policies through a voter.

The application still configures: DoctrineBundle (with the `underscore_number_aware` naming strategy),
SecurityBundle, Messenger, Mailer with `MAIL_FROM`, the framework cache and lock, and the workflows.
Route these messages to a transport: `MedCore\Core\Message\SendEmailNotification` and `CalculateKpis`.

Controllers, templates and the session authenticator are part of the application, not the bundle.
