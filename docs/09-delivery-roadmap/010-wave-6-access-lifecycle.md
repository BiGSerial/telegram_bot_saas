# 010 — Wave 6: Access Lifecycle

## Fluxo principal

```text
Ticket Redeemed
→ Subscription Activated
→ Access Grant Requested
→ Invite Link Created
→ User Joins
→ Membership Confirmed
→ Subscription Expires
→ Access Revoke Requested
→ Member Removed
→ Membership Reconciled
```

## Entregas
- join flow;
- invite links;
- expiração;
- revogação;
- retries;
- reconciliation;
- failed operations.

## Gate
O fluxo é idempotente e recuperável após falha do Telegram.
