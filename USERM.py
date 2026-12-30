import os
import smtplib
from email.message import EmailMessage
from flask import Flask, render_template, request, jsonify
from config_env import get_required_env, load_env

load_env()
app = Flask(__name__)


def email_alert(subject, body, to):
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


@app.route("/")
def index():
    return render_template("Main.html")


@app.route("/send_email", methods=["POST"])
def send_email():
    data = request.get_json(silent=True) or {}
    message = str(data.get("message", "")).strip()
    if not message or len(message) > 1000:
        return jsonify({"status": "error", "message": "Invalid message"}), 400
    try:
        recipient = get_required_env("ALERT_RECIPIENT_EMAIL")
        email_alert("Assistive Alert", message, recipient)
        return jsonify({"status": "success", "message": "Email sent successfully"})
    except Exception:
        return jsonify({"status": "error", "message": "Unable to send email"}), 500


if __name__ == "__main__":
    debug_mode = os.environ.get("FLASK_DEBUG", "false").lower() == "true"
    app.run(debug=debug_mode)
