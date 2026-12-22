# ERD

```mermaid
erDiagram
  USERS ||--o| STUDENT_PROFILES : has
  USERS ||--o| LECTURER_PROFILES : has
  FACULTIES ||--o{ STUDY_PROGRAMS : has
  USERS ||--o{ ACHIEVEMENTS : submits
  ACHIEVEMENTS ||--o{ ACHIEVEMENT_MEMBERS : has
  ACHIEVEMENTS ||--o{ ACHIEVEMENT_DOCUMENTS : has
  ACHIEVEMENTS ||--o{ ACHIEVEMENT_VERIFICATIONS : has
  ACHIEVEMENTS ||--o{ ACHIEVEMENT_STATUS_HISTORIES : has
  PKM_SCHEMES ||--o{ PKM_TEAMS : used_by
  PKM_PERIODS ||--o{ PKM_TEAMS : has
  PKM_TEAMS ||--o{ PKM_TEAM_MEMBERS : has
  PKM_TEAMS ||--o{ PKM_SUPERVISORS : has
  PKM_TEAMS ||--o| PKM_SUBMISSIONS : has
  PKM_SUBMISSIONS ||--o{ PKM_DOCUMENTS : has
  PKM_SUBMISSIONS ||--o{ PKM_VERIFICATIONS : has
  PKM_SUBMISSIONS ||--o{ PKM_STATUS_HISTORIES : has
  USERS ||--o{ CONVERSATIONS : creates
  CONVERSATIONS ||--o{ CONVERSATION_PARTICIPANTS : contains
  USERS ||--o{ CONVERSATION_PARTICIPANTS : participates
  CONVERSATIONS ||--o{ MESSAGES : has
  USERS ||--o{ MESSAGES : sends
  MESSAGES ||--o{ MESSAGE_ATTACHMENTS : has
  USERS ||--o{ NOTIFICATIONS : receives
```
Konteks chat bersifat polimorfik (`conversations.context_type/context_id` → `achievements` atau `pkm_submissions`), sehingga tidak digambar sebagai FK.
