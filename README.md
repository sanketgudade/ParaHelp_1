# ParaHelp — Assistive Communication Platform

ParaHelp is a multilingual assistive communication and daily-care web application designed to help persons with mobility impairments express their needs using **capacitive touch sensors**, **eye-blink scanning glasses**, keyboard navigation, and caretaker alerts.

Developed by students of the **Department of Computer Engineering, Government Polytechnic Nagpur**.

## Features

- **Multilingual Communication Boards (24 buttons each):**
  - **English** (`Main.html`, `main1.html`) — Web Speech API voice output + 5-second auto-scan highlight
  - **Hindi / हिंदी** (`mainhindi.html`) — Pre-recorded Hindi voice notes + keyboard Enter support
  - **Marathi / मराठी** (`mainmarathi.html`) — Pre-recorded Marathi voice notes + arrow-key & Enter navigation
- **Alert & Notification Modes:**
  - SMS alert board (`sms_board.html`, `index2.html`) via Node.js (`server.js`) or Flask (`app.py`, `sms_flask.py`) + Twilio
  - Email alert scripts (`Message.py`, `USERM.py`) and email alert board (`MessageMAIN.html`)
  - Audio beep scanning board (`GRAPHSMAKING.html`)
- **Caretaker & Patient Workflows:**
  - Branded home page (`index.html`), splash (`P.html`), welcome (`Intro.html`), caretaker setup (`Caretaker.html`), and multilingual patient instructions (`patient.html`)
- **Daily Activity Trackers & Analytics:**
  - English (`dailyactivity.html`), Hindi (`DAH.html`), and Marathi (`DAM.html`) routine trackers saved in browser `localStorage`
  - Activity report pie charts (`Graphs.html`) powered by Chart.js
- **Hardware & Assistive Input Scripts:**
  - Eye-tracking & blink cursor script (`Eye.py` using OpenCV, MediaPipe, and PyAutoGUI)
  - Emergency sound trigger & keyboard helpers (`emenglish.py`, `tab.py`, `k.py`)
- **Unified Accessible Design System:**
  - Shared `parahelp.css`, `parahelp-logo.svg`, and `parahelp-ui.js` with consistent slide-out hamburger menu across every page, high-contrast scanning outlines, `prefers-reduced-motion` support, and full desktop/tablet/mobile responsiveness.

## Project Structure

```text
PARA1/
├── index.html               # Home / overview page
├── parahelp.css             # Unified responsive design system
├── parahelp-ui.js           # Shared hamburger drawer controller
├── parahelp-logo.svg        # Brand logo & favicon
├── login.html / login.php   # Login flow (env-configured DB / demo mode)
├── signup.html / signup.php # Registration (prepared SQL + unique constraint)
├── logout.php               # Secure session destruction
├── config.php               # Centralized .env loader, headers, CSRF & rate limiter
├── config_env.py            # Zero-dependency .env loader for Python scripts
├── Main.html / main1.html   # English communication boards
├── mainhindi.html           # Hindi communication board
├── mainmarathi.html         # Marathi communication board
├── sms_board.html           # Twilio SMS communication board
├── MessageMAIN.html         # Email/beep communication board
├── dailyactivity.html       # Daily Activity Tracker (EN)
├── DAH.html / DAM.html      # Daily Activity Tracker (HI / MR)
├── Graphs.html              # Activity Report charts
├── Caretaker.html           # Caretaker setup & settings drawer
├── patient.html             # Multilingual patient instructions
├── Instruction.html         # Full usage guide
├── Help1.html               # FAQ & troubleshooting
├── Contact.html / contact.php
├── Dev.html                 # Development team
├── Eye.py                   # MediaPipe eye-blink controller
├── Message.py / USERM.py    # Env-configured SMTP alert scripts
├── TEXT.py / app.py / sms_flask.py / server.js / ser.js
├── database/schema.sql      # Empty MySQL schema (users & contact_info)
├── .env.example             # Placeholder environment configuration
├── .gitignore               # Protects secrets, deps, caches & backups
└── .htaccess                # Apache security headers & sensitive-file blocking
```

## Local Setup (XAMPP)

1. Place this folder under `C:\xampp\htdocs\project123\PARA1` and start **Apache** (and **MySQL** if using DB registration/contact storage).
2. Import the empty schema into phpMyAdmin or MySQL CLI:
   ```sql
   SOURCE database/schema.sql;
   ```
3. Copy `.env.example` to `.env` and fill in your local values (never commit `.env`):
   - `PARAHELP_DB_HOST`, `PARAHELP_DB_USER`, `PARAHELP_DB_PASS`, `PARAHELP_DB_NAME`, `PARAHELP_CONTACT_DB`
   - `PARAHELP_ALLOW_DEMO_LOGIN` (`true` for local demo login with any non-empty credentials; `false` for strict database password verification)
   - `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`, `ALERT_RECIPIENT_EMAIL` (for email alerts)
   - `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN`, `TWILIO_PHONE_NUMBER`, `CARETAKER_PHONE_NUMBER` (for SMS alerts)
   - `ALLOWED_ORIGIN`, `FLASK_DEBUG=false`, `PORT=3000`
4. Open `http://localhost/project123/PARA1/` in your browser.

## Optional Backend Services

- **Node.js SMS server:**
  ```bash
  npm install
  npm start
  ```
- **Python eye-blink / alert scripts:** install required packages (`opencv-python`, `mediapipe`, `pyautogui`, `flask`, `flask-cors`, `twilio`) in a virtual environment and run the needed script with `.env` configured.

## Security Notes

- All secrets, passwords, API tokens, and personal contact numbers have been removed from source code and replaced with environment variables.
- Do **not** commit `.env`, private keys, logs, or backup directories.
- Prepared statements, password hashing (`password_hash` / `password_verify`), session regeneration, cookie security flags (`HttpOnly`, `SameSite=Lax`), CSRF helpers, login rate limiting, safe DOM manipulation (`textContent` instead of unsafe `innerHTML`), and Apache security headers are enabled.
- If any credentials were ever pushed to Git history previously, rotate/revoke them immediately and clean Git history with `git-filter-repo` after backing up.
