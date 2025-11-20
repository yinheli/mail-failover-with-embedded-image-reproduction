# Laravel Mail Failover with Embedded Image - Reproduction

A minimal Laravel 12 project to reproduce and verify the embedded image issue in mail failover scenarios.

## Purpose

This project was created to test and reproduce the bug described in Laravel Framework PR [#57726](https://github.com/laravel/framework/pull/57726), which addresses an issue where embedded images (using CID - Content-ID) fail to work properly when the mail failover mechanism triggers.

**The Bug:** When Laravel's failover mailer switches from a failed primary transport to a backup transport, embedded images attached via `$message->embed()` are not properly re-attached to the retry attempt, resulting in broken images or missing attachments.

## Project Setup

This project was rapidly generated using **Claude Code** with manual adjustments for testing purposes.

### Key Components

- **Laravel Version:** 12.x
- **Mail Transport:** Failover configuration
  - **Primary:** Mailgun (intentionally misconfigured to trigger failover)
  - **Backup:** Mailtrap
- **Test Command:** `send:test-email` - Sends a test email with embedded image
- **Mailable:** `TestEmailWithEmbeddedImage` - Email template with embedded SVG logo

## Quick Start

### 1. Clone and Install

```bash
git clone <repository-url>
cd mail-failover-with-embedded-image-reproduction
composer install
```

### 2. Configure Environment

Copy the `.env.example` file:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Mail Settings

Update your `.env` file with the following mail configuration:

```env
# Mail Configuration
MAIL_MAILER=failover

# Mailgun (Primary - Intentionally Wrong Credentials)
MAILGUN_DOMAIN=invalid-domain.mailgun.org
MAILGUN_SECRET=invalid-secret-key
MAILGUN_ENDPOINT=api.mailgun.net

# Mailtrap (Backup - Valid Credentials)
MAILTRAP_HOST=sandbox.smtp.mailtrap.io
MAILTRAP_PORT=2525
MAILTRAP_USERNAME=your_mailtrap_username
MAILTRAP_PASSWORD=your_mailtrap_password
MAILTRAP_ENCRYPTION=tls

# Sender Information
MAIL_FROM_ADDRESS="test@example.com"
MAIL_FROM_NAME="Laravel Mail Failover Test"
```

**Important Configuration Notes:**

- **Mailgun credentials are intentionally invalid** to trigger failover
- **Mailtrap credentials must be valid** - [Get free credentials here](https://mailtrap.io/)
- The failover transport is configured in `config/mail.php` (lines 99-106)

**⚠️ Why Mailgun (Not SMTP) as Primary Transport?**

The bug being reproduced is caused by incorrect usage of Mail message `addPart()`, which requires the Mail object to be **rendered** (i.e., `$message->toIterable()` must be called) before the bug manifests.

- **SMTP transport won't work** for this reproduction because:
  - When configured with invalid credentials, SMTP fails during the **connection phase** (Code: [SmtpTransport.php](https://github.com/symfony/symfony/blob/v7.3.1/src/Symfony/Component/Mailer/Transport/Smtp/SmtpTransport.php#L211))
  - The Mail object is **not rendered** before failover occurs
  - Therefore, the bug cannot be triggered

- **Mailgun transport is required** because:
  - Mailgun builds the message body **before sending** (Code: [MailgunHttpTransport.php](https://github.com/symfony/mailgun-mailer/blob/7.3/Transport/MailgunHttpTransport.php#L55))
  - This triggers the Email render process
  - The bug becomes observable during failover

### 4. Run the Test

Send a test email with embedded image:

```bash
php artisan send:test-email hello@example.com
```

Expected behavior:
1. Laravel attempts to send via Mailgun (fails due to invalid credentials)
2. Failover mechanism triggers
3. Email is sent via Mailtrap (backup transport)
4. **Check if the embedded image displays correctly** in the received email

## Results & Screenshots

After running the test command

### Screenshot 1: Email Rendered in Mailtrap (HTML View)

![Email with embedded image successfully rendered](./assets/screenshot-1.png)

### Screenshot 2: Email Source Code (Raw View)

![Email source showing CID attachment](./assets/screenshot-2.png)

