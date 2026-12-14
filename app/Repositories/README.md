# Repository layer boundary

The application foundation intentionally has no domain repositories yet because no
business features or data are in scope for this phase. When a feature is added:

- Define an interface in `Contracts/` for the data operations that feature needs.
- Put temporary in-memory implementations in `Mock/`.
- Have services depend on the interface, never directly on mock arrays.
- Later replace the mock implementation with a PDO-backed implementation without
  moving data-access logic into controllers, services, or views.

No database connection, credentials, SQL, migration, or seed data belongs here yet.
