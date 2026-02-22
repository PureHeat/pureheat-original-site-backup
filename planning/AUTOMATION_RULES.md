# 🎯 Pure Heat Entertainment – Automation Rules
LoveExcelsAll Funnel Engine
Version 1.0

Goal:
Define EXACTLY what happens when something happens.

This file = single source of truth for:
• backend workers
• CRM automations
• email/SMS triggers
• funnel transitions

---

############################################################
CORE PRINCIPLE
############################################################

Everything is event-driven.

NEVER:
❌ manually change statuses
❌ manually send messages

ALWAYS:
✅ emit event
✅ automation reacts

Think:
Stripe → Webhooks
GitHub → Actions
Same idea.

---

############################################################
SYSTEM ARCHITECTURE
############################################################

Frontend → API → DB → Event created
                         ↓
                  Automation Worker
                         ↓
               Executes rules below

---

Worker runs:
• immediately on new event
• OR every 1 minute queue check

---

############################################################
CONTACT STATE MACHINE
############################################################

Valid states:

visitor
lead
zoom_registered
zoom_attended
consult_booked
consult_completed
student
retained
alumni

RULE:
One state only.

Transitions happen automatically.

---

############################################################
RULE FORMAT
############################################################

WHEN: event
IF: condition
DO: actions

---

############################################################
1️⃣ LEAD CAPTURE
############################################################

WHEN:
lead_created

DO:
update contact.status = lead
send template: welcome_sms
send template: welcome_email
schedule: invite_zoom_email (2 days later)

---

############################################################
2️⃣ ZOOM REGISTRATION
############################################################

WHEN:
zoom_registered

DO:
update status = zoom_registered
send template: zoom_confirmation
schedule: zoom_reminder_24h
schedule: zoom_reminder_1h
schedule: zoom_reminder_5m

---

############################################################
3️⃣ ZOOM ATTENDANCE
############################################################

WHEN:
zoom_attended

DO:
update status = zoom_attended
send template: post_zoom_thanks
schedule: consult_invite_sms (2 hours later)
schedule: consult_invite_email (same day)

---

############################################################
4️⃣ ZOOM NO-SHOW
############################################################

WHEN:
zoom_registered
AND no zoom_attended within 24h

DO:
send template: replay_link
send template: next_session_invite

---

############################################################
5️⃣ CONSULT BOOKED
############################################################

WHEN:
consult_booked

DO:
update status = consult_booked
send template: consult_confirmation
schedule: consult_reminder_24h
schedule: consult_reminder_1h

---

############################################################
6️⃣ CONSULT COMPLETED
############################################################

WHEN:
consult_completed

DO:
update status = consult_completed
send template: custom_plan_email
schedule: offer_followup_sms (1 day)
schedule: offer_followup_email (3 days)

---

############################################################
7️⃣ PAYMENT RECEIVED
############################################################

WHEN:
payment_received

DO:
update status = student
create enrollment record
send template: onboarding_email
send template: welcome_student_sms
tag: active_student

---

############################################################
8️⃣ RETENTION CHECK
############################################################

CRON:
every 30 days

IF:
status = student
AND no session activity 30 days

DO:
send template: checkin_message

---

############################################################
9️⃣ REFERRAL TRIGGER
############################################################

WHEN:
student_active_30_days

DO:
send template: referral_invite
tag: advocate_candidate

---

############################################################
🔟 RE-ENGAGEMENT (COLD LEADS)
############################################################

CRON:
weekly

IF:
status = lead
AND no events in 14 days

DO:
send template: value_tip_email

IF:
no response 30 days

DO:
send template: last_call_message

---

############################################################
1️⃣1️⃣ MESSAGE SAFETY
############################################################

Before sending ANY message:

CHECK:
messages sent today < 3

If exceeded:
delay until tomorrow

Prevents spam feeling.

---

############################################################
1️⃣2️⃣ WORKER PSEUDOCODE
############################################################

Example Node worker:

---

onEvent(event):

  switch(event.type):

    case "lead_created":
      updateStatus("lead")
      send("welcome_sms")
      send("welcome_email")
      schedule("invite_zoom_email", +2d)

    case "zoom_attended":
      updateStatus("zoom_attended")
      send("post_zoom_thanks")
      schedule("consult_invite_sms", +2h)

---

############################################################
1️⃣3️⃣ DELAY ENGINE
############################################################

Implementation idea:

jobs table:

id
contact_id
template
run_at
status

Worker checks:
run_at <= now()

Executes.

---

############################################################
1️⃣4️⃣ METRICS CALCULATIONS
############################################################

Because everything is events:

lead_count
zoom_registered_count
zoom_attended_count
consult_booked_count
student_count

Then:

attendance_rate = attended / registered
close_rate = students / consults
LTV = payments sum

No extra code needed.

---

############################################################
1️⃣5️⃣ HUMAN OVERRIDE RULE
############################################################

If you manually message someone:

record event:
manual_touchpoint

This pauses automations 24h.

Prevents double messaging.

---

############################################################
MENTAL MODEL
############################################################

Contacts flow like water:

event happens
↓
rule fires
↓
message sent
↓
state updates
↓
next rule waits

Fully automatic.

You focus only on:
Teach → Consult → Serve

System handles:
Chasing → Reminding → Following up

---

END
