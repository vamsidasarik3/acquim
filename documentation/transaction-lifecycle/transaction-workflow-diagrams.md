# AcquiMerge — Transaction Workflow Diagrams

All Mermaid diagrams reflect the **actual implemented behavior** in the AcquiMerge CodeIgniter 3 codebase (with broken/missing enforcement annotated explicitly).

---

## A. Seller Proposal Creation

```mermaid
flowchart TD
    S1["Seller visits /signup"] --> S2["OTP stored in temp_customer_signup"]
    S2 --> S3["POST /verifyotp -> customerlist (verify_otp=1, status=0)"]
    S3 --> A1["Admin activates customerlist.status=1"]
    A1 --> S4["Seller logs in -> /sellerpanel"]
    S4 --> S5["Optional: Edit Profile (no auth guard, overwrites raw password)"]
    S4 --> S6["Optional: Register Business -> INSERT business (54 cols)"]
    S4 --> S7["Optional: Upload KYC Doc -> doc_upload.pan_card (status=0)"]
    S4 --> S8["Select Plan -> POST Welcome/planpost (NO payment gateway!)"]
    S8 --> DB1[("active_seller_plan (status=1)<br/>customerlist.plan_id = X<br/>oppounity.payment = 1")]
    DB1 --> S9["POST /saveoppounity (AJAX)"]
    S9 --> C1{"plan_id != 0 AND<br/>count < oppounity_limit?"}
    C1 -- No --> ERR["JSON error: buy/upgrade plan"]
    C1 -- Yes --> DB2[("INSERT oppounity<br/>status='0', payment='1'")]
    DB2 --> A2["Admin/Employee/Broker sets status='1' or '4'"]
    A2 --> PUB["Visible on /, pagelisting, filterpage, viewlisting"]
```

---

## B. Buyer Bidding

```mermaid
flowchart TD
    B1["Buyer registers & Admin sets status=1"] --> B2["Browse /, pagelisting/{1,2,3}, filterpage"]
    B2 --> B3["Save? -> localStorage.favorites ONLY (not DB)"]
    B2 --> B4["Open /Welcome/viewlisting/{id}"]
    B4 --> B5["Submit Bid Form -> POST Welcome/buyerdealpost"]
    B5 --> WARN["NO session check | NO numeric/dup validation | comment = bid amount"]
    WARN --> DB[("INSERT deals_interest<br/>user_id=buyer, deal_id=oppounity.id,<br/>seller_id=POST, status=0, accept_status=0")]
    DB --> B6["Visible in /buyerpanel (interestedpost) & /interested"]
    DB --> S6["Visible in /sellerpanel ($taxlist5) & /acquimer_admin/allbids"]
```

---

## C. Seller Bid Acceptance

```mermaid
flowchart TD
    S1["Seller opens Bids tab (/sellerpanel)"] --> S2["Clicks Accept (status=1) or Reject (status=2)"]
    S2 --> P1["POST Welcome/acceptstatus (NO session/owner check)"]
    P1 --> DB1[("UPDATE deals_interest<br/>SET accept_status = 1|2 WHERE id = bid_id")]
    DB1 --> GAP1["status stays 0!<br/>Other bids NOT rejected!<br/>oppounity.status unchanged!<br/>NO email/notification!"]
    GAP1 --> AD["Separately: Admin/Employee updates deals_interest.status"]
    AD --> BUG["Admin changebidstatus() updates WHERE deal_id (ALL bids!)"]
    AD --> OK["Admin statusupdatebids() updates WHERE id (single bid)"]
```

---

## D. Deal Creation (Virtual Deal)

```mermaid
flowchart LR
    BID["deals_interest row"] -->|"Seller sets<br/>accept_status = 1"| S_VIEW["Visible in Seller Panel ($taxlist6)<br/>& Admin alldeals"]
    BID -->|"Admin ALSO sets<br/>status = 1"| B_VIEW["Visible in Buyer Panel<br/>(assigneddeal & dealstatus)"]
    NOTE["NO separate deals table exists.<br/>Deal ID = 'DL' + oppounity.id.<br/>No bid_id stored downstream."]
    BID -.-> NOTE
```

---

## E. Agreement & Document Exchange

```mermaid
flowchart TD
    A1["Admin: /acquimer_admin/assignagreement"] --> DB1[("INSERT assign_ageeement<br/>deal_id, seller_id, document<br/>(buyer_id=0, status=0!)")]
    DB1 --> FIX["Manual DB/Admin patch needed:<br/>set buyer_id & status=1"]
    FIX --> B1["Buyer agree tab<br/>(WHERE buyer_id=me AND status=1)"]
    B1 --> B2["Buyer uploads buyer_assign -> POST Welcome/assignbuyeragreement"]
    B2 --> DB2[("UPDATE assign_ageeement<br/>SET buyer_status=1, buyer_assign<br/>WHERE deal_id (COLLISION RISK!)")]
    DB2 --> S1["Seller sees row ($taxlist7: buyer_status=1)"]
    S1 --> S2["Seller uploads seller_assign -> POST Welcome/assignselleragreement"]
    S2 --> DB3[("UPDATE assign_ageeement<br/>SET seller_status=1, seller_assign<br/>WHERE deal_id")]
    DB3 --> B3["Buyer sees counter-signed copy ($taxlist6)"]
```

---

## F. Financial Closure & Manual Payment

```mermaid
flowchart TD
    B1["Buyer: dealpayment tab / Welcome/payment"] --> P1["Upload payment_proof[] + self-select<br/>payment_amount & payment_status (1/2/3)"]
    P1 --> DB1[("INSERT deal_payment (ALWAYS inserts!)<br/>status = 0 (Pending)")]
    DB1 --> A1["Admin: /acquimer_admin/dealpayment<br/>-> changepaymentstatus (NO auth guard)"]
    A1 --> DB2[("UPDATE deal_payment SET status = 1")]
    DB1 --> S1["Seller: Welcome/finanicalcloser<br/>or financialclosureedit (ALWAYS inserts!)"]
    S1 --> DB3[("INSERT financial_closer<br/>transation_value, payment_status,<br/>agreement_file (NO Admin approval!)")]
    DB2 -. "No reconciliation or trigger" .-> DB3
```

---

## G. Asset Closure

```mermaid
flowchart TD
    S1["Seller: POST Welcome/assetscloser<br/>(comment, closer_file[])"] --> DB1[("INSERT/UPDATE assets_closer<br/>buyer_id from assign_ageeement<br/>closure_status = 0")]
    DB1 --> B1["Buyer: /Welcome/buyerassetscloser/{deal_id}"]
    B1 --> B2["Sets buyer_comment & closure_status<br/>(0=Pending, 1=In-Prog, 2=Completed, 3=Cancelled)"]
    B2 --> DB2[("UPDATE assets_closer<br/>WHERE deal_id ONLY<br/>(NO Seller/Admin sign-off!)")]
    DB2 --> AD["Admin: /acquimer_admin/assetscloser (view-only)"]
    DB2 -. "Does NOT auto-update!" .-> END["deals_interest.status=3 & oppounity.status=3<br/>must be updated MANUALLY by Admin"]
```

---

## H. Complete End-to-End Transaction

```mermaid
sequenceDiagram
    actor Seller
    actor Admin
    actor Buyer
    participant DB as aqua MySQL (No FKs)

    Seller->>DB: Signup + OTP -> customerlist (status=0)
    Buyer->>DB: Signup + OTP -> customerlist (status=0)
    Admin->>DB: Activate Seller & Buyer (status=1, raw mail())
    Seller->>DB: Register business (54 cols) + doc_upload.pan_card
    Seller->>DB: planpost (no gateway) -> active_seller_plan + plan_id
    Seller->>DB: saveoppounity -> oppounity (status=0, payment=1)
    Admin->>DB: Publish oppounity (status=1 or 4)
    Buyer->>DB: Discover & buyerdealpost -> deals_interest (status=0, accept_status=0)
    Seller->>DB: acceptstatus -> deals_interest (accept_status=1)
    Note over Seller,Buyer: Gap: Buyer only sees deal after Admin ALSO sets status=1
    Admin->>DB: statusupdatebids -> deals_interest (status=1)
    Admin->>DB: assignagreement -> assign_ageeement (doc uploaded, buyer_id=0, status=0)
    Note over Admin,Buyer: Gap: Requires buyer_id & status=1 to appear in Buyer tab
    Buyer->>DB: assignbuyeragreement -> buyer_status=1, buyer_assign
    Seller->>DB: assignselleragreement -> seller_status=1, seller_assign
    Buyer->>DB: payment -> deal_payment (manual proof, status=0)
    Admin->>DB: changepaymentstatus -> deal_payment (status=1)
    Seller->>DB: finanicalcloser -> financial_closer (no Admin approval)
    Seller->>DB: assetscloser -> assets_closer (closure_status=0)
    Buyer->>DB: buyerassetscloser -> assets_closer (closure_status=2)
    Note over Buyer,Admin: Gap: Manual Admin step required to mark Deal/Opp complete
    Admin->>DB: Manually set deals_interest.status=3 & oppounity.status=3
```
