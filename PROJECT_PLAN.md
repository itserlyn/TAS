# Teacher Attendance Tracking System

## Phase 1: Project Planning

## 1. Project Overview

The Teacher Attendance Tracking System is a web application where teachers can register, sign in, and manage their own attendance records. Each teacher's attendance data belongs to that teacher and must not be visible or editable by another teacher.

Administrators have a separate role. They manage teacher accounts and publish announcements. They do not manage students, sections, or teacher attendance records.

The system will be built with PHP 8, MySQL, PDO, HTML5, CSS3, Bootstrap 5, and JavaScript. It is intended to run locally through XAMPP during development and be usable on desktop and mobile screens.

## 2. Objectives

- Let teachers create and securely access their own accounts.
- Let each teacher create, view, update, and delete their own attendance records.
- Prevent teachers from accessing another teacher's private records.
- Let administrators manage teacher accounts and announcements without accessing attendance management.
- Store application data in MySQL and access it from PHP using PDO prepared statements.
- Provide clear, responsive pages that are understandable to beginner developers and users.
- Keep shared code organized so it can be reused rather than copied between pages.

## 3. Scope

### In scope

- Teacher registration, sign-in, and sign-out.
- Securely stored passwords.
- Teacher attendance record management.
- Teacher-only access to the signed-in teacher's records.
- Administrator sign-in and teacher account management.
- Administrator announcement creation and management.
- Displaying announcements to teachers.
- Input validation and clear success or error messages.
- A responsive interface using Bootstrap 5.
- A MySQL database for accounts, attendance records, and announcements.

### Out of scope

- Student, class, or section management.
- Administrators creating, changing, or deleting attendance records.
- Teachers viewing or changing another teacher's data.
- Payroll, salary, leave approval, or biometric-device integration.
- Multi-school organization management or school-specific roles.
- Email or SMS delivery unless added in a later, approved phase.
- A mobile application separate from the responsive website.

## 4. Functional Requirements

### Teacher account requirements

- A visitor can register a teacher account with required, validated information.
- A registered teacher can sign in and sign out.
- Passwords are stored as password hashes, never as readable text.
- A teacher can view and update permitted profile information.
- A teacher can only access teacher features after signing in.

### Teacher attendance requirements

- A signed-in teacher can create an attendance record.
- A teacher can view a list of their own attendance records and the details of an individual record.
- A teacher can update or delete their own attendance records.
- The application checks record ownership on the server for every read or change; hiding another teacher's records in the page is not sufficient.
- Attendance input is validated before it is saved.

### Administrator requirements

- An administrator can sign in to a protected administrator area.
- An administrator can view and manage teacher accounts, such as activating or deactivating an account.
- An administrator can create, edit, publish, and remove announcements.
- Administrators cannot manage attendance records, students, or sections through this system.

### Announcement requirements

- A teacher can view announcements published by the administrator.
- Unpublished announcements are not shown to teachers.
- The system records basic announcement content and publication state.

### General requirements

- Pages display useful validation feedback without exposing sensitive technical details.
- Forms use server-side validation even if browser-side JavaScript validation is also used.
- Database operations use PDO prepared statements.
- Protected pages check the user's session and role before displaying or changing data.

## 5. Non-Functional Requirements

- **Security:** Use password hashing, session-based authentication, role checks, ownership checks, input validation, and prepared statements. Escape untrusted text when displaying it in HTML.
- **Privacy:** Teachers must not be able to read or alter another teacher's attendance data, including by changing a URL or submitted record ID.
- **Reliability:** Show clear errors when an operation fails; do not report success if data was not saved.
- **Usability:** Use consistent labels, navigation, form feedback, and accessible contrast. Keep pages simple for first-time users.
- **Responsive design:** Pages should work on common phone, tablet, and desktop screen sizes using Bootstrap 5.
- **Maintainability:** Separate configuration, shared components, role-specific pages, and static assets.
- **Compatibility:** Use PHP 8, MySQL, and a current browser supported by the XAMPP development environment.
- **Performance:** Use appropriate database keys and indexes for account lookup, teacher attendance lookup, and announcement listing.
- **Data integrity:** Use required fields, suitable data types, and database constraints to reduce invalid or duplicate records.

## 6. User Roles

### Visitor

- Can open public pages and register a teacher account.
- Cannot see protected teacher or administrator information.

### Teacher

- Can manage their own profile and attendance records.
- Can view announcements published for teachers.
- Cannot access administrator functions or another teacher's records.

### Administrator

- Can manage teacher accounts and announcements.
- Cannot manage attendance, students, or sections.
- Administrator access should be granted to a deliberately provisioned account, not through public teacher registration.

## 7. Features

1. **Teacher registration and login:** Creates teacher accounts and starts authenticated sessions.
2. **Teacher dashboard:** Provides a simple entry point to attendance features and announcements.
3. **Attendance records:** Supports creating, listing, editing, and deleting the signed-in teacher's records.
4. **Account management:** Lets an administrator review teacher accounts and perform approved account actions.
5. **Announcements:** Lets an administrator publish information for teachers to read.
6. **Responsive layout:** Uses Bootstrap 5 components and custom CSS for different screen sizes.
7. **Shared page components:** Reuses navigation, messages, and other common page elements.
8. **Database connection:** Uses one reusable PDO connection configuration for database operations.

## 8. System Flow

### Teacher registration and sign-in

1. A visitor opens the registration page.
2. The visitor submits the required teacher information.
3. The server validates the values and checks that the account can be created.
4. The server hashes the password and saves the teacher account in MySQL.
5. The teacher signs in with their credentials.
6. The server verifies the password hash and stores the authenticated user ID and role in the session.
7. The teacher is sent to the teacher dashboard.

### Teacher attendance

1. The signed-in teacher opens the attendance page.
2. The server reads the teacher ID from the authenticated session.
3. Attendance queries filter by that teacher ID.
4. When a record is changed or deleted, the server checks both the record ID and the session's teacher ID.
5. The server validates the submitted values and performs the database operation with a prepared statement.
6. The page shows a success message only after the operation succeeds.

### Administrator account and announcement management

1. An administrator signs in through the protected administrator area.
2. The server verifies the administrator role before allowing an administrator action.
3. The administrator manages teacher accounts or announcement content.
4. Published announcements become visible to signed-in teachers; unpublished announcements remain hidden.
5. Administrator pages do not provide attendance, student, or section management.

## 9. ERD Explanation

An ERD (Entity-Relationship Diagram) shows the main kinds of data and how they relate. The initial design uses three entities:

- **users:** Stores login and account information for both teachers and administrators. A `role` value distinguishes the account type. One shared account table keeps authentication data in one place.
- **attendance_records:** Stores attendance data and a `teacher_id` that identifies the teacher who owns each record. Each attendance record belongs to one teacher; a teacher can have multiple records.
- **announcements:** Stores announcement content, publication state, and the administrator account that created it. An announcement has one author; an administrator can create multiple announcements.

Relationship summary:

- `users` (teacher) 1-to-many `attendance_records`
- `users` (administrator) 1-to-many `announcements`

The role of the related user determines which relationship is valid. Database foreign keys should prevent attendance records or announcements from referring to missing accounts. Application authorization must still verify the role and record owner on every protected request.

## 10. Database Planning

### Planned tables

#### `users`

| Column | Purpose |
|---|---|
| `id` | Primary key identifying an account. |
| `name` | Display name of the teacher or administrator. |
| `email` | Login identifier; should be unique. |
| `password_hash` | Output of PHP password hashing; never store the original password. |
| `role` | Account type, such as `teacher` or `admin`. |
| `status` | Whether the account is active or disabled. |
| `created_at` | When the account was created. |
| `updated_at` | When the account was last updated. |

#### `attendance_records`

| Column | Purpose |
|---|---|
| `id` | Primary key identifying an attendance record. |
| `teacher_id` | Foreign key to `users.id`; identifies the owner. |
| `attendance_date` | Date the record describes. |
| `time_in` | Optional recorded arrival time. |
| `time_out` | Optional recorded departure time. |
| `status` | Attendance state, to be defined before implementation. |
| `notes` | Optional notes belonging to the record. |
| `created_at` | When the record was created. |
| `updated_at` | When the record was last updated. |

#### `announcements`

| Column | Purpose |
|---|---|
| `id` | Primary key identifying an announcement. |
| `admin_id` | Foreign key to `users.id`; identifies the administrator author. |
| `title` | Short announcement heading. |
| `body` | Announcement text. |
| `is_published` | Whether teachers can see the announcement. |
| `created_at` | When the announcement was created. |
| `updated_at` | When the announcement was last updated. |
| `published_at` | When it was published, if applicable. |

### Database rules and open implementation decisions

- Use InnoDB tables so foreign keys can enforce relationships.
- Use a unique constraint on `users.email`.
- Index `attendance_records.teacher_id` and `attendance_records.attendance_date` for teacher-specific listing and filtering.
- Index announcement publication fields used to list published announcements.
- Check submitted ownership in PHP queries as well as defining database relationships.
- The initial plan assumes one attendance record per teacher per date. Before implementing the database, confirm whether teachers need multiple attendance sessions on the same date; if they do, the uniqueness rule and record fields must reflect that.
- The exact attendance status choices and required teacher profile fields will be finalized when their implementation phase is reached.

## Phase Boundary

This document completes Phase 1 planning only. Phase 2 folder structure and all application code are not part of this phase.
