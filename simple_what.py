from datetime import datetime, timedelta
import pywhatkit
from config_env import get_required_env

if __name__ == "__main__":
    recipient = get_required_env("CARETAKER_PHONE_NUMBER")
    send_time = datetime.now() + timedelta(minutes=3)
    message = "Hi, this message is from ParaHelp."
    pywhatkit.sendwhatmsg(recipient, message, send_time.hour, send_time.minute)
