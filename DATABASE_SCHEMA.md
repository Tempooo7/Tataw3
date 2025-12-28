# Tatwa3 Database Schema

```mermaid
erDiagram
    users ||--o{ campaigns : creates
    users ||--o{ donations : makes
    users ||--o{ volunteer_opportunities : creates
    users ||--o{ volunteer_applications : submits
    users ||--o{ comments : writes
    users ||--o{ saved_cards : has
    
    campaigns ||--o{ donations : receives
    campaigns ||--o{ comments : has
    
    volunteer_opportunities ||--o{ volunteer_applications : receives
    volunteer_opportunities ||--o{ comments : has

    users {
        int id PK
        varchar username UK
        varchar email UK
        varchar password_hash
        enum role "admin, donor, volunteer, organization"
        varchar full_name
        varchar phone
        varchar avatar
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    campaigns {
        int id PK
        int user_id FK
        varchar title
        varchar slug UK
        text description
        varchar image
        decimal goal_amount
        decimal current_amount
        varchar category
        varchar location
        enum status "pending, active, completed, cancelled"
        datetime start_date
        datetime end_date
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    donations {
        int id PK
        int user_id FK "nullable"
        int campaign_id FK
        decimal amount
        enum status "pending, completed, failed, refunded"
        varchar transaction_id
        datetime created_at
        datetime updated_at
    }

    volunteer_opportunities {
        int id PK
        int user_id FK
        varchar title
        text description
        varchar location
        varchar image
        varchar category
        int volunteers_needed
        int volunteers_registered "deprecated"
        enum status "open, closed, cancelled"
        datetime start_date
        datetime end_date
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    volunteer_applications {
        int id PK
        int user_id FK
        int opportunity_id FK
        varchar birth_certificate
        enum status "pending, approved, rejected, completed"
        datetime created_at
        datetime updated_at
    }

    comments {
        int id PK
        int user_id FK
        int related_id
        enum type "campaign, volunteer"
        text content
        int rating "1-5"
        enum status "pending, approved, rejected"
        datetime created_at
        datetime updated_at
    }

    stories {
        int id PK
        varchar title
        varchar slug UK
        text excerpt
        text content
        varchar image
        varchar category
        datetime published_at
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    saved_cards {
        int id PK
        int user_id FK
        varchar card_holder
        varchar card_number "encrypted"
        varchar expiry
        varchar card_type
        datetime created_at
        datetime updated_at
    }
```

## Key Relationships

- **Users** can create multiple **Campaigns** and **Volunteer Opportunities**
- **Users** can make multiple **Donations** to different **Campaigns**
- **Users** can submit **Volunteer Applications** to **Volunteer Opportunities**
- **Users** can write **Comments** on both **Campaigns** and **Volunteer Opportunities**
- **Users** can save multiple payment **Cards** for future donations
- **Campaigns** receive **Donations** and can have **Comments**
- **Volunteer Opportunities** receive **Applications** and can have **Comments**
- **Stories** are standalone content managed by admins

## Notes

- `volunteers_registered` field in `volunteer_opportunities` is deprecated - actual count is calculated via subquery on `volunteer_applications`
- Anonymous donations are supported (user_id can be NULL in donations table)
- Comments use polymorphic relationship (related_id + type) to link to campaigns or volunteer opportunities
