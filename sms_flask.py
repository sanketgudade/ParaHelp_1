import os
from flask import Flask, request, jsonify
from flask_cors import CORS
from twilio.rest import Client
from config_env import get_required_env, load_env

load_env()
app = Flask(__name__)

allowed_origin = os.environ.get("ALLOWED_ORIGIN", "http://localhost")
CORS(app, resources={r"/send_sms": {"origins": [allowed_origin]}})


@app.route("/send_sms", methods=["POST"])
def send_sms():
    data = request.get_json(silent=True) or {}
    message_body = str(data.get("message", "")).strip()

    if not message_body or len(message_body) > 500:
        return jsonify({"status": "error", "message": "Invalid message"}), 400

    try:
        client = Client(
            get_required_env("TWILIO_ACCOUNT_SID"),
            get_required_env("TWILIO_AUTH_TOKEN"),
        )
        message = client.messages.create(
            body=message_body,
            from_=get_required_env("TWILIO_PHONE_NUMBER"),
            to=get_required_env("CARETAKER_PHONE_NUMBER"),
        )
        return jsonify({"status": "success", "sid": message.sid})
    except Exception:
        return jsonify({"status": "error", "message": "Unable to send SMS"}), 500


if __name__ == "__main__":
    debug_mode = os.environ.get("FLASK_DEBUG", "false").lower() == "true"
    app.run(debug=debug_mode)
