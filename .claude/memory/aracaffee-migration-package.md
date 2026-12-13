---
name: aracaffee-migration-package
description: 02.12 paczka przeprowadzki Aracaffee na serwer klienta (sklep.aracaffee.com) w /home/host473413/_main — wariant „czysto dla klienta”; cron aracaffee.kwasniak.org USUNIĘTY
metadata:
  node_type: memory
  type: project
  originSessionId: 9c501d96-4768-4b9f-85ee-e238ae5cd3f1
  modified: 2026-12-03T10:44:45.699Z
---

02.12.2026 Rafał: sklep jedzie na serwer klienta (Hostido), **https://sklep.aracaffee.com**. Paczka w `/home/host473413/_main/`:
- `aracaffee-2026-12-02.zip` (42 MB): `aplikacja/` (z vendor i public/build), `baza/*.sql` (zrzut 18:29, 46 tabel; sessions/cache tylko struktura), `env/aracaffee-env-produkcja.txt`, `INSTRUKCJA-AI.md`, `HISTORIA-ARACAFFEE.md`, `CLAUDE.md` (nowy, tylko o Aracaffee). Obok ZIP-a kopia `INSTRUKCJA-AI.md`.
- **Wariant „czysto dla klienta” (decyzja Rafała):** BEZ `.git`, `.claude`, `docs/`, `FOUNDATION.md`, starego CLAUDE.md. Historia bez cen i bez nazw innych klientów. Na nowym serwerze ewentualny świeży `git init`.
- `.env` produkcyjny: ten sam APP_KEY, Discord zostaje, DeepSeek i skrzynka Magellana usunięte, SMTP `s155.cyber-folks.pl:587` konto `platforma@sklep.aracaffee.com` (hasło poda Rafał), `LOGIN_TWO_FACTOR=true`, `SEO_INDEXING=true`, `BACKUP_ENABLED=true` (BACKUP_PATH do uzupełnienia — bez niego backup głośno pada).
- Regulamin (strona 28) i polityka (32) mają adres roboczy → instrukcja krok 6 podmienia na `sklep.aracaffee.com` (oczekiwane 2+1 podmiany; decyzja Rafała).
- Próba generalna: ZIP rozpakowany + produkcyjny .env → suita 2162 zielonych.
- **Cron `aracaffee.kwasniak.org` USUNIĘTY 02.12** (prośba Rafała); kopia crontaba `/home/host473413/_main/crontab-kopia-2026-12-02-przed-usunieciem-aracaffee.txt`. Strona robocza dalej odpowiada po HTTP, ale nie wysyła maili z kolejki.
- P24: klient ma konto, klucze wygeneruje po starcie; IP nowego serwera do panelu P24.

**03.12: sklep DZIAŁA na sklep.aracaffee.com.** Kopia robocza przekierowuje WSZYSTKO 301 na ten sam adres w nowej domenie (reguła na górze `public/.htaccess` Aracaffee, warunek na host — bez commita). Podpisane linki (aktywacja, reset, wypis) po przekierowaniu dają 403 — podpis obejmuje domenę; to oczekiwane. Jedyna zmiana na kopii po zrzucie: `LUKASZ.NIR@ICLOUD.COM` aktywował konto 02.12 18:36 (7 min PO zrzucie) → na nowym serwerze nadal nieaktywny; klient może użyć „Nie pamiętasz hasła?” albo dostać nowy link z nowego serwera. **ZAŁATWIONE 03.12: Rafał wysłał link z nowego serwera + osobny mail do klienta.** Rafał „za jakiś czas” sam usunie domenę roboczą, skrzynkę, bazę `host473413_aracaffee` — przypomnieć o skasowaniu też `/home/host473413/_main` (ZIP z APP_KEY i danymi klientów) i katalogu `domains/aracaffee.kwasniak.org`. Zmiana `.htaccess` bez commita (Rafał nie prosił o CP).

**How to apply:** jeśli klient/ktoś coś zmieni na adresie roboczym po 02.12 18:29 (np. aktywacja `LUKASZ.NIR@ICLOUD.COM`) — tego nie ma w zrzucie; przed przełączeniem porównać albo zrobić świeży zrzut. ZIP zawiera sekrety i dane klientów — po przeniesieniu skasować. Powiązane: [[plan-aracaffee-dedicated]], [[gotcha-dedicated-mode-route-collisions]].
