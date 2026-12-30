import os
import smtplib
from email.message import EmailMessage
from config_env import get_required_env, load_env


def email_alert(subject, body, to):
    load_env()
    smtp_host = os.environ.get("SMTP_HOST", "smtp.gmail.com")
    smtp_port = int(os.environ.get("SMTP_PORT", "587"))
    user = get_required_env("SMTP_USER")
    password = get_required_env("SMTP_PASS")

    msg = EmailMessage()
    msg.set_content(body)
    msg["Subject"] = subject
    msg["To"] = to
    msg["From"] = user

    with smtplib.SMTP(smtp_host, smtp_port, timeout=15) as server:
        server.starttls()
        server.login(user, password)
        server.send_message(msg)


if __name__ == "__main__":
    recipient = get_required_env("ALERT_RECIPIENT_EMAIL")
    email_alert("ParaHelp Alert", "This is a test alert from ParaHelp.", recipient)
