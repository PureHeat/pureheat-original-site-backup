# 🎯 Pure Heat Entertainment – CRM Schema
LoveExcelsAll Conversion Engine
Version 1.0

Goal:
Minimal, clean schema that supports:
• lead tracking
• funnel states
• automations
• messaging
• student lifecycle
• analytics

Philosophy:
Keep tables small.
Add only what drives decisions.

---

############################################################
CORE IDEA
############################################################

Every human = ONE Contact
Everything else = events

We avoid messy duplicates.

---

############################################################
TABLE: contacts
############################################################

Purpose:
Master record for each person

Columns:

id (uuid, pk)
first_name (text)
last_name (text)
display_name (text)
email (text, unique)
phone (text)
timezone (text)

source (text)
  examples:
  - website
  - text
  - zoom
  - referral
  - instagram

status (enum)
  visitor
  lead
  zoom_registered
  zoom_attended
  consult_booked
  consult_completed
  student
  retained
  alumni

tags (text[])
  examples:
  - ableton
  - mixing
  - beginner
  - advanced

notes (text)

created_at (timestamp)
updated_at (timestamp)

---

RULE:
One person = one row only.

---

############################################################
TABLE: events
############################################################

Purpose:
Track everything that happens

This powers automations + analytics.

Columns:

id (uuid)
contact_id (fk)

type (text)
  examples:
  lead_created
  zoom_registered
  zoom_attended
  consult_booked
  consult_completed
  payment_received
  email_opened
  link_clicked

metadata (jsonb)

created_at

---

WHY:
Events = infinite flexibility
Never add 20 new columns later

---

############################################################
TABLE: messages
############################################################

Purpose:
History of emails/SMS sent

Columns:

id
contact_id
channel (email | sms)
template_name
status (sent | delivered | opened | failed)
provider_id
sent_at

---

This prevents double sending.

---

############################################################
TABLE: consultations
############################################################

Purpose:
Track strategy calls

Columns:

id
contact_id
scheduled_at
completed_at
notes
outcome (no_show | follow_up | enrolled | not_fit)

---

############################################################
TABLE: enrollments
############################################################

Purpose:
Paid students

Columns:

id
contact_id
program_name
price
start_date
end_date
status (active | paused | completed | cancelled)

---

############################################################
TABLE: payments
############################################################

Purpose:
Money tracking

Columns:

id
contact_id
enrollment_id
amount
method (stripe | paypal | cash)
status
created_at

---

############################################################
TABLE: tags (optional normalization)
############################################################

If you want scalable tagging later.

id
name

---

############################################################
RELATIONSHIP MAP
############################################################

contacts
   ↑
   ├── events
   ├── messages
   ├── consultations
   ├── enrollments
   └── payments

Everything references contact_id

---

############################################################
STATE MACHINE RULE
############################################################

Only ONE status per contact.

Transitions happen only when events occur.

Example:

lead_created → status = lead
zoom_registered → zoom_registered
zoom_attended → zoom_attended
consult_completed → consult_completed
payment_received → student

Never update manually.

Always event-driven.

---

############################################################
MINIMUM MVP TABLES
############################################################

If launching fast:

ONLY build:
✔ contacts
✔ events
✔ messages
✔ consultations

Add payments/enrollments later.

---

############################################################
ANALYTICS YOU GET FREE
############################################################

Because of events:

• lead → zoom rate
• zoom → consult rate
• consult → close rate
• lifetime value
• retention months

All simple SQL.

---

############################################################
DEV NOTES
############################################################

Backend:
Node/Django services emit events

Automation worker:
Listens to events → triggers sequences

Frontend:
Admin dashboard shows:
- contacts
- pipeline
- filters
- notes

---

END
