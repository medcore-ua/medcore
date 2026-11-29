# Business Process Workflows

MedCore uses the Symfony Workflow component (`state_machine` type) to manage and audit state transitions for **patient treatment** (`patient_treatment`) and **appointment approval** (`appointment_approval`).

---

## 1. Patient Treatment Workflow (`patient_treatment`)

Subject entity: `App\Domain\Patient\Patient` (marking property: `status`)

```mermaid
stateDiagram-v2
    [*] --> new
    new --> active : activate
    new --> archived : archive
    active --> discharged : discharge
    discharged --> active : readmit
    discharged --> archived : archive
```

### Role-Based Transition Guards

| Transition | From | To | Allowed Roles |
| :--- | :--- | :--- | :--- |
| `activate` | `new` | `active` | `ROLE_ADMIN`, `ROLE_MEDICAL_MANAGER`, `ROLE_DOCTOR`, `ROLE_REGISTRAR` |
| `discharge` | `active` | `discharged` | `ROLE_ADMIN`, `ROLE_MEDICAL_MANAGER`, `ROLE_DOCTOR` |
| `readmit` | `discharged` | `active` | `ROLE_ADMIN`, `ROLE_MEDICAL_MANAGER`, `ROLE_DOCTOR` |
| `archive` | `new`, `discharged` | `archived` | `ROLE_ADMIN`, `ROLE_MEDICAL_MANAGER` |

---

## 2. Appointment Approval Workflow (`appointment_approval`)

Subject entity: `App\Domain\Appointment\Appointment` (marking property: `status`)

```mermaid
stateDiagram-v2
    [*] --> created
    created --> confirmed : confirm
    created --> cancelled : cancel
    confirmed --> completed : complete
    confirmed --> cancelled : cancel
```

### Role-Based Transition Guards

| Transition | From | To | Allowed Roles |
| :--- | :--- | :--- | :--- |
| `confirm` | `created` | `confirmed` | `ROLE_ADMIN`, `ROLE_MEDICAL_MANAGER`, `ROLE_DOCTOR`, `ROLE_REGISTRAR` |
| `complete` | `confirmed` | `completed` | `ROLE_ADMIN`, `ROLE_MEDICAL_MANAGER`, `ROLE_DOCTOR` |
| `cancel` | `created`, `confirmed` | `cancelled` | `ROLE_ADMIN`, `ROLE_MEDICAL_MANAGER`, `ROLE_DOCTOR`, `ROLE_REGISTRAR` |

---

## 3. Persistence and Visualization

- **Automatic Doctrine Persistence**: `WorkflowTransitionPersistenceSubscriber` listens to `workflow.patient_treatment.completed` and `workflow.appointment_approval.completed`, updates `updated_at`, persists and flushes the entity via `EntityManagerInterface`, and dispatches `EntityChangedEvent` for audit logging and cache invalidation.
- **Generating Mermaid Diagrams**:
  ```bash
  php bin/console workflow:dump patient_treatment --dump-format=mermaid
  php bin/console workflow:dump appointment_approval --dump-format=mermaid
  ```
