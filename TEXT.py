from twilio.rest import Client
from config_env import get_required_env


def send_sms(to_number, message_body):
    account_sid = get_required_env("TWILIO_ACCOUNT_SID")
    auth_token = get_required_env("TWILIO_AUTH_TOKEN")
    twilio_phone_number = get_required_env("TWILIO_PHONE_NUMBER")

    client = Client(account_sid, auth_token)
    try:
        message = client.messages.create(
            body=message_body,
            from_=twilio_phone_number,
            to=to_number,
        )
        print(f"SMS sent successfully. SID: {message.sid}")
    except Exception:
        print("Failed to send SMS. Please verify Twilio configuration and recipient number.")


if __name__ == "__main__":
    to_number = input("Enter the recipient phone number: ").strip()
    message_body = input("Enter the message body: ").strip()
    if to_number and message_body:
        send_sms(to_number, message_body)
    else:
        print("Both recipient number and message body are required.")
