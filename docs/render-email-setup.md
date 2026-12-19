# Render email setup

In the Render service dashboard, add these environment variables under **Environment** and redeploy:

| Variable | Value |
| --- | --- |
| `EMAIL_PROTOCOL` | `smtp` |
| `SMTP_HOST` | Your email provider's SMTP hostname |
| `SMTP_PORT` | `587` for STARTTLS, or the port required by your provider |
| `SMTP_CRYPTO` | `tls` for STARTTLS, or `ssl` if your provider requires implicit TLS |
| `SMTP_USER` | SMTP login username |
| `SMTP_PASS` | SMTP password or provider-issued app password |
| `EMAIL_FROM` | Sender address authorized by that SMTP account |
| `EMAIL_FROM_NAME` | `LucasPMS Website` (optional) |

The demo request handler sends to `admin@tickageek.store`; `EMAIL_FROM` controls the sender address. Keep the SMTP password in Render's environment settings and do not commit it to the repository.
