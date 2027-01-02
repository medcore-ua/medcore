# medcore-core

Framework-independent MedCore domain: Doctrine ORM entities and repositories, services, events,
authorization policies and database migrations.

It uses standalone libraries (Doctrine, and Symfony Cache, Lock and Validator) but no framework.
`tests/Architecture/CoreIndependenceTest.php` enforces this.

A host integration provides:

| Contract | Purpose |
|---|---|
| `Doctrine\\ORM\\EntityManagerInterface` | persistence |
| `Psr\\EventDispatcher\\EventDispatcherInterface` | domain events |
| `Security\\AccessChecker` | role checks for policies |
| `Contract\\MessageDispatcher` | queued work |
| `Contract\\CurrentPatientProvider` | attribution of stock movements |

It also registers the classes in `Event\\Listener` and passes `$uploadDir` to `AttachmentService`.
