# 🎯 Pure Heat Entertainment – Page Wireframes
Conversion-First UX Plan
LoveExcelsAll Funnel System
Version 1.0

Goal:
Preserve current cinematic aesthetic
BUT structure pages for conversion clarity.

Philosophy:
One page = one decision

No clutter.
No confusion.
No multiple CTAs.

---

############################################################
🎨 BRAND STYLE GUIDE (carry over current site)
############################################################

Visual DNA (from existing Pure Heat site):

Mood:
• dark
• cinematic
• studio vibe
• intimate / mentor energy

Colors:
• black backgrounds
• white text
• subtle gray
• accent red/green (LoveExcelsAll)

Fonts:
• Headings → Libre Baskerville (serif, premium)
• Subheads → Montserrat bold
• Body → Open Sans
• Icons → Font Awesome

Layout:
• full-screen hero
• centered messaging
• lots of negative space
• scroll storytelling

Rule:
Never look “salesy”
Always feel like an artist studio.

---

############################################################
SITE MAP (FINAL STRUCTURE)
############################################################

/
 /zoom
 /consult
 /programs
 /about
 /dashboard (students only)
 /admin (crm)

Keep it small.
Less pages = higher conversion.

---

############################################################
1️⃣ HOME PAGE (Landing / Conversion Page)
############################################################

Purpose:
Convert strangers → Zoom signup

ONLY CTA: Join Free Zoom

---

WIRE:

[ HERO – full screen video/photo ]
Headline:
"Learn Ableton. Finish Records. Move With Purpose."

Sub:
Free weekly mentorship with a Billboard producer.

Button:
[ Join Free Zoom ]

---

[ SOCIAL PROOF STRIP ]
Logos / stats
• 4x Billboard Top 100
• 100+ students mentored
• testimonials

---

[ WHAT YOU LEARN ]
3 columns:

Production
Mixing
Sound Design

---

[ HOW IT WORKS ]
Step 1 → Join Zoom
Step 2 → Get guidance
Step 3 → Work 1-on-1 if ready

---

[ TESTIMONIALS ]
Student quotes
before/after stories

---

[ FINAL CTA BLOCK ]
Large simple section:

"Next session starts soon."

[ Save your seat ]

---

NO:
❌ pricing
❌ long forms
❌ multiple offers

---

############################################################
2️⃣ /ZOOM (Lead Capture Page)
############################################################

Purpose:
Collect email/phone

ONLY action: sign up

---

WIRE:

Headline:
"Free Producer Mentorship"

Sub:
Ask questions. Fix real tracks live.

Form:
Name
Email
Phone (optional)

Button:
[ Reserve My Seat ]

---

After submit:
thank you page
→ triggers lead_created

---

############################################################
3️⃣ /CONSULT (Strategy Call Page)
############################################################

Purpose:
Warm leads → consult booking

ONLY action: book

---

WIRE:

Headline:
"Let’s map your next 90 days"

Bullets:
• track feedback
• custom roadmap
• career clarity

Calendar embed (Calendly/custom)

Button:
[ Book My Free Call ]

---

No extra distractions.

---

############################################################
4️⃣ /PROGRAMS (Offer Page – only seen post-consult)
############################################################

Purpose:
Explain paid options

Traffic comes ONLY from:
consult emails

---

WIRE:

Headline:
"Work Together"

3 cards:

Starter
Weekly mentorship

Pro
Deep production coaching

Intensive
Short-term sprint

Each:
simple bullet points
price
[ Apply ]

---

NOT public menu.
Hidden page.

---

############################################################
5️⃣ /DASHBOARD (Students Only)
############################################################

Purpose:
Retention

After login.

---

Sections:

Upcoming Sessions
Upload Tracks
Resources
Session Notes
Community Link (SupremePlugs)

This connects into:
LoveExcelsAll ecosystem flywheel.

---

############################################################
6️⃣ NAVIGATION
############################################################

Top nav minimal:

Logo (home)
Free Zoom
About
Login

That's it.

Less choice = more action.

---

############################################################
7️⃣ MOBILE PRIORITY
############################################################

80% traffic mobile.

Rules:
• big buttons
• short text
• no long paragraphs
• tap-friendly spacing

Think:
Instagram style simplicity

---

############################################################
8️⃣ COMPONENT LIST (for React team)
############################################################

HeroSection
CTAButton
TestimonialCard
FeatureGrid
StepsTimeline
LeadForm
CalendarEmbed
PricingCard
DashboardLayout

Reusable only.

No custom snowflakes.

---

############################################################
9️⃣ CONVERSION PSYCHOLOGY MAP
############################################################

Home:
trust

Zoom:
commitment

Consult:
diagnosis

Programs:
decision

Dashboard:
retention

Every page has exactly one emotional job.

---

############################################################
🔟 DEV HANDOFF NOTES
############################################################

Frontend:
React + Tailwind

Routes:
simple SPA or SSR

Forms:
POST → /api/leads

Buttons:
trigger events

No business logic in frontend.
Everything through API/events.

---

############################################################
MENTAL MODEL
############################################################

Site is NOT:
a brochure

Site IS:
a guided path

Like walking into a studio:

Door → greet → sit → talk → plan → work together

Digital version of that experience.

---

END
