# Job & Application Tracker Portal: Technical Design Document (PK-FS-W1-02)

Stack: Laravel 13, Vue 3, Inertia, Tailwind, MySQL 8.4.

## 1. Modules and user stories

M = Mandatory, S = Stretch.

| # | Module | User story | Scope |
|---|---|---|---|
| 1 | Authentication | As a user, I can register, log in and reset my password. | M |
| 2 | Roles and permissions | As an admin, I can control what each role may do. | M |
| 3 | Candidate profile | As a candidate, I can maintain my education, experience and city. | M |
| 4 | Company profile | As an employer, I can manage my company details. | M |
| 5 | Opportunities | As an employer, I can create, publish and close jobs. | M |
| 6 | Skills | As a candidate or employer, I can tag skills on a profile or job. | M |
| 7 | Search and filters | As a candidate, I can filter jobs by keyword, city, type and skill. | M |
| 8 | Applications | As a candidate, I can apply once and withdraw. | M |
| 9 | Status tracking | As an employer, I can move applications through stages with notes. | M |
| 10 | Notifications | As a candidate, I am told when my application status changes. | M (email: S) |
| 11 | Dashboards | As any user, I see a summary relevant to my role. | M (charts: S) |
| 12 | Activity logs and moderation | As an admin, I can verify companies and audit actions. | M (export: S) |

## 2. Database ERD

```mermaid
erDiagram
    users ||--o| candidate_profiles : has
    users ||--o{ companies : owns
    companies ||--o{ opportunities : posts
    opportunities ||--o{ opportunity_skill : requires
    skills ||--o{ opportunity_skill : in
    candidate_profiles ||--o{ candidate_skill : has
    skills ||--o{ candidate_skill : in
    opportunities ||--o{ applications : receives
    candidate_profiles ||--o{ applications : submits
    applications ||--o{ application_status_histories : records
    users ||--o{ application_status_histories : changes
    users ||--o{ notifications : receives
    users ||--o{ activity_logs : performs
```

## 3. Tables

All tables have `id` as primary key and timestamps unless noted.

| Table | Columns (FK = foreign key) | Unique constraints and indexes |
|---|---|---|
| users | name, email, password, role (candidate/employer/admin) | UQ(email), IDX(role) |
| candidate_profiles | user_id FK, headline, city, experience_years, bio, resume_path | UQ(user_id), IDX(city, experience_years) |
| companies | user_id FK, name, slug, city, website, verified_at | UQ(slug), IDX(user_id) |
| opportunities | company_id FK, title, description, type, city, salary_min, salary_max, status (draft/open/closed), deadline | IDX(status, type, city), IDX(status, deadline), IDX(company_id, status), FULLTEXT(title, description) |
| skills | name | UQ(name) |
| opportunity_skill | opportunity_id FK, skill_id FK, is_required (no id) | PK(opportunity_id, skill_id), IDX(skill_id, opportunity_id) |
| candidate_skill | candidate_profile_id FK, skill_id FK, level (no id) | PK(candidate_profile_id, skill_id), IDX(skill_id, candidate_profile_id) |
| applications | opportunity_id FK, candidate_id FK (candidate_profiles.id), cover_letter, status | **UQ(opportunity_id, candidate_id)**, IDX(candidate_id, status), IDX(opportunity_id, status) |
| application_status_histories | application_id FK, from_status (nullable), to_status, changed_by FK (users.id), note, created_at only | IDX(application_id, created_at) |
| notifications | Laravel standard: id (UUID), type, notifiable_type, notifiable_id, data, read_at | IDX(notifiable_type, notifiable_id) |
| activity_logs | user_id FK (nullable), action, subject_type, subject_id, meta (JSON), created_at only | IDX(user_id, created_at), IDX(subject_type, subject_id) |

**Normalization (3NF):** many-to-many skills use pivot tables, company data is not repeated in opportunities, and every non-key column depends only on its table's key. `applications.status` is kept as the current state for fast filtering; history holds the transitions, and both are written in one transaction.

**Duplicate applications:** UQ(opportunity_id, candidate_id) blocks double-apply even under concurrent requests.

**Deletes:** users, companies and opportunities use soft deletes so application history is preserved.

## 4. RBAC permission matrix

| Action | Candidate | Employer | Admin |
|---|---|---|---|
| Edit candidate profile | Own | No | Any |
| Edit company | No | Own | Any |
| Verify company | No | No | Yes |
| Create or edit opportunity | No | Own company | Any |
| Search open opportunities | Yes | Yes | Yes |
| Apply or withdraw | Own | No | No |
| View applications | Own | For own jobs | All |
| Change application status | Withdraw only | For own jobs | Any |
| Manage skills and users | No | No | Yes |
| View activity logs | No | No | Yes |

## 5. System architecture

```mermaid
flowchart LR
    V[Vue 3 pages] --> W[Inertia web routes]
    X[API clients] --> A[REST /api/v1]
    W --> C[Controllers]
    A --> C
    C --> R[Form Requests]
    C --> P[Policies]
    C --> S[Service classes]
    S --> D[(MySQL)]
    S --> Q[Queued jobs]
    Q --> N[Notifications and logs]
```

- **Web:** Inertia routes return Vue pages using session authentication.
- **API:** `/api/v1` returns JSON, protected with Laravel Sanctum.
- **Controllers** stay thin. Form Requests validate input and Policies check ownership and role.
- **Services** (e.g. `ApplicationService`) hold business rules and database transactions.
- **Queued jobs** send notifications after the transaction commits.

## 6. Six-week plan

| Week | Deliverables |
|---|---|
| 1 | Project setup, GitHub workflow, this design |
| 2 | Migrations, models, seeders, core APIs |
| 3 | Vue dashboards, job posting and application flows |
| 4 | Role permissions, search, notifications |
| 5 | Automated tests, security checks, code review |
| 6 | Bug fixes, documentation, release and walkthrough |

## 7. Risks and mitigations

| Risk | Mitigation |
|---|---|
| Users reaching other users' data | Policies on every action, plus feature tests |
| Slow search | Composite and full-text indexes, pagination, check with EXPLAIN |
| Double applications | Database unique constraint and friendly error message |
| Invalid status changes | Allowed-transition map in the service |
| Scope too large for 6 weeks | Finish Mandatory items before Stretch |
| Unsafe resume uploads | Check type and size, store privately |

## 8. Synthetic data plan

Factories and seeders will create fake users for all three roles, about 10 companies, 40 opportunities, 30 skills and 100 applications. Emails use `example.com`. No real personal data is used.
