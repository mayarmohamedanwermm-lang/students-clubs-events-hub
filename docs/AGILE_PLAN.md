# Agile Plan — Students Clubs & Events Hub

## Product vision
Help university students discover communities, join clubs, and participate in campus events through one simple platform.

## MVP epics
1. Authentication & Profiles
2. Clubs & Membership
3. Events Management
4. Registration & Capacity / Waiting List

## Key business rule
An event must never exceed its configured capacity. A student may have only one active registration per event. When a registered student cancels, the earliest waiting-list member is promoted.

## Four-sprint proposal
| Sprint | Goal | Candidate stories |
|---|---|---|
| 1 | Establish secure app foundation | Sign up, login, logout, roles, dashboard |
| 2 | Make clubs discoverable and joinable | Browse, search, view club, join, leave |
| 3 | Deliver events and safe registration | Browse events, create event, register, prevent duplicates, capacity |
| 4 | Finish quality and release | Cancel, waiting-list promotion, tests, feedback, deployment, v1.0 |

## Suggested 4-person role split
- Member 1 — Product Owner: product backlog, user feedback, acceptance criteria, demo intro.
- Member 2 — Scrum Master: sprint planning, Jira updates, retrospectives, burndown/velocity.
- Member 3 — Developer: frontend pages, interactions, responsive UI.
- Member 4 — Developer / CI-CD: PHP, database, automated tests, GitHub Actions, deployment.
All members must contribute code commits and understand the code they present. Rotate responsibilities where possible; role labels do not replace shared ownership.

## Jira stories (create each as a separate issue)
1. As a student, I want to create an account so I can use the platform.
2. As a student, I want to log in securely so I can access my account.
3. As a user, I want to log out so my session is closed.
4. As a student, I want to view my dashboard so I can manage my activity.
5. As a student, I want to browse clubs so I can discover communities.
6. As a student, I want to search clubs so I can find relevant groups.
7. As a student, I want to view club details so I can decide whether to join.
8. As a student, I want to join a club so I can become a member.
9. As a student, I want to leave a club so I can manage memberships.
10. As an admin, I want to create an event so students can discover it.
11. As a student, I want to browse upcoming events so I can plan attendance.
12. As a student, I want to view event details so I can decide to attend.
13. As a student, I want to register for an event so I can reserve a seat.
14. As a student, I want duplicate registrations to be rejected so my reservation is unique.
15. As a student, I want to join a waiting list when an event is full.
16. As a student, I want to cancel my registration so I can release my seat.
17. As a waiting-list student, I want automatic promotion when a seat opens.
18. As an admin, I want to set event capacity so attendance is controlled.
19. As an admin, I want to view registrations so I can plan an event.
20. As a student, I want to see my registered events so I can track my schedule.

## Example Given-When-Then criteria
### Register for an available event
Given a logged-in student and an event with available seats, when the student registers, then the registration status is `registered`.

### Reject a duplicate registration
Given a student already has an active registration for an event, when they submit another registration, then the system rejects it and does not create a second active registration.

### Enforce capacity
Given an event has no remaining seats, when another student registers, then the registration status is `waitlisted` and the registered count does not exceed capacity.

### Promote waiting list
Given a registered student cancels and at least one student is waitlisted, when the cancellation is processed, then the earliest waiting-list registration becomes `registered`.

### Prevent anonymous registration
Given a visitor is not logged in, when they try to register, then they are redirected to login.

## Definition of Done
A story is Done only when implementation, acceptance criteria, code review, automated tests, documentation, and deployment verification are complete. No known critical defect remains.

## Sprint 4 retrospective action items
Complete this after the real Sprint 4 retrospective. Record: observation, agreed action, owner, due date, and status. Do not fabricate retrospective outcomes.

## User feedback
Collect feedback from at least three real student users. Record date, test task, anonymized user label, observed issue, feedback, and resulting backlog change. Do not invent user feedback.
