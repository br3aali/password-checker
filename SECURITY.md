# Security Policy

## Supported Versions

Only the latest version on the `main` branch receives security updates and fixes.

| Version | Supported |
| ------- | --------- |
| `main` (v2 — improved & hardened) | :white_check_mark: |
| v1 (initial educational baseline) | :x: |

## Reporting a Vulnerability

Please **do not** open a public GitHub issue for security vulnerabilities.

If you discover a security vulnerability in this project, please report it privately by emailing **albraaali1603@gmail.com** (or using GitHub's **Security Advisories** if enabled on the repository) with:

- A clear description of the vulnerability and its potential impact.
- Steps to reproduce the issue (or a minimal proof-of-concept).
- The affected file(s) and line number(s), if known.

You can expect an initial acknowledgment within **48 hours**, and we will work to validate and patch confirmed issues promptly.

## Security Practices in This Project

- Passwords are submitted via HTTP `POST` rather than `GET` query parameters.
- All rendered output is HTML-escaped using `htmlspecialchars()` (`ENT_QUOTES | ENT_HTML5`, `UTF-8`) to prevent Reflected XSS.
- Password generation uses PHP's cryptographically secure `random_int()` function.
- CI/CD workflow dependencies in `.github/workflows/tests.yml` are pinned to full commit SHA hashes.
- Code quality and security are continuously checked via **SonarQube Cloud** and **PHPUnit** on **GitHub Actions**.

---

## السياسة الأمنية (ملخص بالعربية)

- يُدعم آخر إصدار على فرع `main` فقط بالتحديثات الأمنية.
- يُرجى عدم فتح Issue عام عند اكتشاف ثغرة أمنية، وإرسال التفاصيل بشكل خاص إلى البريد الإلكتروني: `albraaali1603@gmail.com` ليتم الرد خلال 48 ساعة ومعالجة المشكلة.
