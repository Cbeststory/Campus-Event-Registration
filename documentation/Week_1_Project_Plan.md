# Week 1 – Project Planning

## Project title
Design and Implementation of a Campus Event Registration System.

## Problem statement
Students sometimes experience difficulties accessing information about upcoming campus events and registering for those events. Event organizers also face challenges managing student registrations, tracking participants and communicating registration confirmations. Manual registration can lead to duplicate entries, errors and delays. Therefore, a computerized system is needed to improve the management of campus events.

## Aim
To design and implement a web-based Campus Event Registration System that enables students to view and register for campus events while allowing administrators to manage events and student registrations efficiently.

## Objectives
1. Develop student account registration and login.
2. Allow administrators to create, update and delete campus events.
3. Allow students to view upcoming events.
4. Allow students to register for events online.
5. Send email confirmation after successful registration.

## Users
- Student
- Administrator

## Functional requirements
- Students can create accounts and log in.
- Administrators can create, edit and delete events.
- Students can browse and search upcoming events.
- Students can register for events.
- Duplicate registrations are prevented.
- Event capacity is enforced.
- Students can view their registrations.
- Registration confirmation can be sent by email when the external service is configured.

## Non-functional requirements
- Security: password hashing, prepared statements and CSRF protection.
- Usability: responsive, understandable interface.
- Reliability: validate input and handle database errors.
- Performance: efficient database queries for the expected small project scale.
- Maintainability: organized files and clear naming.

## Scope
Included: authentication, event management, event browsing, registration, registration list and email confirmation.
Excluded from the first version: payment, native mobile app and facial recognition.

## Initial risk register
| Risk | Mitigation |
|---|---|
| Team member does not contribute | Assign tasks and review commits weekly |
| Loss of source files | Push work to GitHub regularly |
| Database connection problems | Test the connection early and keep SQL backup |
| External email service unavailable | Keep registration functional and document email configuration |
| Project delay | Use weekly sprint plans and short progress meetings |

## Suggested rotating roles
Weeks 1–3: Member 1 Project Manager; Member 2 Lead Developer; Member 3 Tester; Member 4 Documentation Lead; Member 5 UI/Integration Developer.
Weeks 4–6: rotate the four formal roles among different members.
Weeks 7–8: rotate again and agree who coordinates the final presentation.
