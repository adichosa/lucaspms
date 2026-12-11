# LucasPMS subscription payments

LucasPMS uses PayPal Subscriptions for automatic monthly renewals and PayMongo Hosted Checkout for one-time GCash payments. A GCash payment covers one monthly period; the tenant must pay again at renewal. PayMongo's current Subscriptions API documentation lists cards and Maya for recurring billing, not GCash.

## Environment settings

Add these values to the server's private `.env` file. Never commit the file or expose secret keys in browser code.

```ini
PAYPAL_MODE = sandbox
PAYPAL_CLIENT_ID =
PAYPAL_CLIENT_SECRET =
PAYPAL_WEBHOOK_ID =
PAYPAL_PLAN_STARTER_MONTHLY =
PAYPAL_PLAN_GROWTH_MONTHLY =
PAYPAL_PLAN_BUSINESS_MONTHLY =

PAYMONGO_SECRET_KEY =
PAYMONGO_WEBHOOK_SECRET =
```

Use sandbox credentials and plan IDs for development. `PAYPAL_MODE = live` selects PayPal's live API. Use the matching webhook ID for the same PayPal app/environment. PayMongo keys and webhook secrets are also mode-specific; create separate test and live webhook endpoints.

## PayPal setup

1. In PayPal Developer, create a REST app and copy its client ID and secret into `.env`.
2. Create a LucasPMS product and three active monthly plans in PHP. Set each regular billing cycle to the matching LucasPMS monthly price and allow indefinite renewals. Do not add a second free trial; LucasPMS already provides its own trial.
3. Put the three PayPal plan IDs in the matching `PAYPAL_PLAN_*_MONTHLY` settings.
4. Register `https://YOUR-DOMAIN/webhooks/paypal` in the PayPal app. Subscribe to:
   - `BILLING.SUBSCRIPTION.ACTIVATED`
   - `BILLING.SUBSCRIPTION.CANCELLED`
   - `BILLING.SUBSCRIPTION.SUSPENDED`
   - `BILLING.SUBSCRIPTION.PAYMENT.FAILED`
   - `PAYMENT.SALE.COMPLETED`
   - `PAYMENT.SALE.REFUNDED`
   - `PAYMENT.SALE.REVERSED`
5. Save the webhook ID as `PAYPAL_WEBHOOK_ID`.

PayPal's browser approval only records the subscription reference. LucasPMS verifies the PayPal subscription server-side and waits for a verified sale webhook before activating paid access.

## GCash / PayMongo setup

1. Complete PayMongo business verification and activate GCash for the account.
2. Put the matching secret API key in `PAYMONGO_SECRET_KEY`.
3. Register `https://YOUR-DOMAIN/webhooks/paymongo` as a PayMongo webhook endpoint and subscribe to `checkout_session.payment.paid`.
4. Copy that endpoint's signing secret into `PAYMONGO_WEBHOOK_SECRET`.
5. Test the endpoint with PayMongo's test-mode webhook delivery tool before switching to live credentials.

The browser is redirected to PayMongo's hosted checkout. A return to LucasPMS does not confirm payment; a valid signed webhook must report a paid checkout with the expected reference, currency, and amount.

## Before accepting live payments

- Apply the `2026-12-11-000003_AddSubscriptionPayments` migration.
- Use a public HTTPS domain for both webhook URLs. Localhost and private-network URLs cannot receive provider webhooks.
- Check the configured plan prices against the PayPal plans and the LucasPMS plan catalog.
- Complete a sandbox GCash checkout and a PayPal subscription approval, then verify that the payment appears in Billing and that only confirmed payments change the paid-through date.
- Configure the live API keys, live webhook endpoints, and live PayPal plan IDs only after sandbox checkout succeeds.
