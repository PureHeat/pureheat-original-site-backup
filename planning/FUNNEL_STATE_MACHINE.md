# Funnel State Machine
# (engine logic) This is what agents + CRM use.

## States
VISITOR
LEAD
ZOOM_REGISTERED
ZOOM_ATTENDED
CONSULT_BOOKED
CONSULT_COMPLETED
PAID_STUDENT
RETAINED
ALUMNI

## Transitions

VISITOR → LEAD
(trigger: form submit or text)

LEAD → ZOOM_REGISTERED
(trigger: zoom signup)

ZOOM_REGISTERED → ZOOM_ATTENDED
(trigger: attendance)

ZOOM_ATTENDED → CONSULT_BOOKED
(trigger: booking)

CONSULT_BOOKED → CONSULT_COMPLETED
(trigger: meeting finished)

CONSULT_COMPLETED → PAID_STUDENT
(trigger: payment)

PAID_STUDENT → RETAINED
(trigger: 3+ months active)

RETAINED → ALUMNI
(trigger: inactive 90 days)

## Rule
Every contact must ALWAYS have exactly one state.
