# Validation · 1.0.0

2026-11-12

- PHP syntax: all files passed.
- Domain checks: auth parsing, lesson ownership/replacements, Moscow date boundaries, forms, payload, existing marks passed.
- Apache HTTP: CSRF, demo plan editing, freeze, queue, duplicate protection and missing auth passed.
- Browser: edited draft survives reload, recovery, 46 demo writes, mobile layout and unknown-result stop passed; no JavaScript errors.
- Security: app password, unauthorized route guard, encrypted sessions, login rate limit, logout, remote/HTTPS guards passed.
- Live adapter on isolated fake upstream: connection, schema, timeout after commit, no blind retry, durable recovery, cross-plan receipt, 401 renewal, explicit retry and file locking passed.
- No real teacher credentials were used. Real MESH writes were not performed.

## 1.0.1

- Schedule expansion flags unified for load, preflight, reconciliation and single-cell verification.
- Regression: a simulated response omits calendar/topic fields without with_course_calendar_info; preflight preserves them, and a legacy false block recovers without losing the grade.
- Browser navigation to api.php redirects to the interface; JSON GET still returns 405 with Allow: POST.
- An all-blocked preflight displays a failure to start and sends no grade POST.
