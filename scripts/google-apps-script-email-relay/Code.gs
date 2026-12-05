/** Danxomè mail relay. Deploy as a web app that executes as the script owner. */
function authorizeMailApp() {
  // Run this once from the editor to grant the script its mail-sending scope.
  MailApp.getRemainingDailyQuota();
}

function doPost(e) {
  try {
    const raw = e && e.postData ? e.postData.contents : '';
    if (!raw || raw.length > 8 * 1024 * 1024) {
      return json_({ ok: false, error: 'invalid_request' });
    }

    const input = JSON.parse(raw);
    const expected = PropertiesService.getScriptProperties().getProperty('EMAIL_API_SECRET') || '';
    if (!expected || !constantTimeEquals_(String(input.secret || ''), expected)) {
      return json_({ ok: false, error: 'unauthorized' });
    }

    const to = cleanRecipients_(input.to);
    const cc = cleanRecipients_(input.cc);
    const bcc = cleanRecipients_(input.bcc);
    const replyTo = cleanRecipients_(input.replyTo);
    const recipients = [to, cc, bcc].filter(Boolean).join(',');
    const recipientCount = recipients ? recipients.split(',').length : 0;
    const subject = String(input.subject || '').trim();
    const body = String(input.body || ' ');
    const htmlBody = String(input.htmlBody || '');

    if (!recipientCount || recipientCount > 20 || !subject || subject.length > 240 || body.length > 500000 || htmlBody.length > 1000000) {
      return json_({ ok: false, error: 'invalid_message' });
    }
    if (MailApp.getRemainingDailyQuota() < recipientCount) {
      return json_({ ok: false, error: 'daily_quota_exceeded' });
    }

    const options = {
      to: to || cc || bcc,
      subject: subject,
      body: body,
      name: String(input.name || 'Danxomè').slice(0, 100),
    };
    if (cc) options.cc = cc;
    if (bcc) options.bcc = bcc;
    if (replyTo) options.replyTo = replyTo.split(',')[0];
    if (htmlBody) options.htmlBody = htmlBody;

    const files = Array.isArray(input.attachments) ? input.attachments : [];
    if (files.length > 5) return json_({ ok: false, error: 'too_many_attachments' });
    if (files.length) {
      options.attachments = files.map(function (file) {
        const bytes = Utilities.base64Decode(String(file.data || ''));
        return Utilities.newBlob(bytes, String(file.mimeType || 'application/octet-stream'), String(file.filename || 'piece-jointe'));
      });
    }

    MailApp.sendEmail(options);
    return json_({ ok: true });
  } catch (error) {
    // Expose only a safe category. Never log recipients, content, secrets or raw Google errors.
    const code = classifyMailError_(error);
    console.error('Danxomè mail relay failure category: ' + code);
    return json_({ ok: false, error: code });
  }
}

function classifyMailError_(error) {
  const message = String(error && error.message ? error.message : '').toLowerCase();
  if (/quota|too many times|daily limit/.test(message)) return 'mail_quota';
  if (/authoriz|permission|not allowed|access denied|scope/.test(message)) return 'mail_authorization';
  if (/invalid.*(email|recipient)|recipient.*invalid/.test(message)) return 'invalid_recipient';
  return 'delivery_failed';
}

function cleanRecipients_(value) {
  const recipients = String(value || '').split(',').map(function (address) { return address.trim(); }).filter(Boolean);
  if (recipients.some(function (address) { return !/^[^\s@,]+@[^\s@,]+\.[^\s@,]+$/.test(address); })) {
    throw new Error('invalid_recipient');
  }
  return recipients.join(',');
}

function constantTimeEquals_(left, right) {
  if (!left || left.length !== right.length) return false;
  let mismatch = 0;
  for (let i = 0; i < left.length; i++) mismatch |= left.charCodeAt(i) ^ right.charCodeAt(i);
  return mismatch === 0;
}

function json_(value) {
  return ContentService.createTextOutput(JSON.stringify(value)).setMimeType(ContentService.MimeType.JSON);
}
