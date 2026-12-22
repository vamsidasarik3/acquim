# AcquiMerge — Current Database Relationships (Logical Only)

**Enforced SQL Foreign Keys in `aqua`:** **0** — every relationship below is logical only, maintained solely in PHP queries.

```mermaid
erDiagram
    customerlist ||--o{ customer_oauth : "id = customer_id"
    customerlist ||--o{ business : "id = user_id"
    customerlist ||--o{ oppounity : "id = user_id"
    customerlist ||--o{ doc_upload : "id = user_id"
    customerlist ||--o{ active_seller_plan : "id = seller_id"
    plan ||--o{ active_seller_plan : "id = plan_id"
    category ||--o{ business : "id = category"
    category ||--o{ oppounity : "id = category"
    category ||--o{ subcategory : "id = cat_id"
    business ||--o{ oppounity : "id = business_id"
    oppounity ||--o{ deals_interest : "id = deal_id"
    customerlist ||--o{ deals_interest : "id = user_id / seller_id"
    oppounity ||--o{ assign_ageeement : "id = deal_id"
    oppounity ||--o{ deal_payment : "id = deal_id"
    oppounity ||--o{ financial_closer : "id = deal_id"
    oppounity ||--o{ assets_closer : "id = deal_id"
    oppounity ||--o{ broker_interest : "id = deal_id"
    apply_broker ||--o{ broker_interest : "id = broker_id"
    employee ||--o{ oppounity : "id = employee_id"
    investor ||--o{ myinvest : "id = investor_id"
```

## Known Relationship Anomalies

- `deals_interest` uses `user_id` for the Buyer; `deal_payment`, `financial_closer`, `assets_closer`, and `assign_ageeement` use `buyer_id`.
- `deals_interest.id=64` has `user_id = seller_id = 69` (self-bid).
- `assign_ageeement.id=24` links `deal_id=119` to `buyer_id=19`, while `deals_interest.id=54` for `deal_id=119` belongs to `user_id=17`.
- `deal_payment.deal_id` is `VARCHAR(255)` while `oppounity.id` is `INT(11)`.
- `doc_upload.user_id` is `VARCHAR(255)` while `customerlist.id` is `INT(11)`.
