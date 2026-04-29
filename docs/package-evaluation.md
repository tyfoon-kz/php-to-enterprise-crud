# Package Evaluation: league/csv

Use case: CSV import/export is plausible for NSI data exchange. `league/csv` is small, framework-agnostic, PSR-friendly, and avoids hand-written CSV parsing edge cases.

Decision: acceptable as a candidate, but install only when CSV import becomes a real feature. For this lesson, the important evidence is version constraint, maintenance check, license check, and `composer audit`.

Filament is not installed in this branch because admin UI belongs to Module 15.
