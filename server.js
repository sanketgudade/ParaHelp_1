const express = require('express');
const bodyParser = require('body-parser');
const twilio = require('twilio');

const app = express();
const port = parseInt(process.env.PORT || '3000', 10);

const accountSid = process.env.TWILIO_ACCOUNT_SID || '';
const authToken = process.env.TWILIO_AUTH_TOKEN || '';
const twilioPhoneNumber = process.env.TWILIO_PHONE_NUMBER || '';

app.disable('x-powered-by');
app.use(bodyParser.json({ limit: '16kb' }));
app.use(bodyParser.urlencoded({ extended: true, limit: '16kb' }));

app.post('/send-message', (req, res) => {
    const message = String(req.body.message || '').trim();
    const to = String(req.body.to || process.env.CARETAKER_PHONE_NUMBER || '').trim();

    if (!message || message.length > 500 || !/^\+[1-9]\d{6,15}$/.test(to)) {
        return res.status(400).send('Valid message and recipient phone number are required.');
    }

    if (!accountSid || !authToken || !twilioPhoneNumber) {
        return res.status(503).send('SMS service is not configured.');
    }

    const client = twilio(accountSid, authToken);
    client.messages
        .create({
            body: message,
            from: twilioPhoneNumber,
            to: to
        })
        .then((result) => {
            res.status(200).send(`Message sent: ${result.sid}`);
        })
        .catch(() => {
            res.status(500).send('Unable to send message right now.');
        });
});

app.listen(port, '127.0.0.1', () => {
    console.log(`Server running at http://127.0.0.1:${port}`);
});
