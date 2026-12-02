---
name: gotcha-dedicated-mode-route-collisions
description: "Tryb dedykowany: trasa centrali i sklepu o tym samym kształcie adresu (inna nazwa parametru) — wygrywa pierwsza zarejestrowana. Incydent 02.12 w Aracaffee: klient nie mógł aktywować konta."
metadata:
  node_type: memory
  type: project
  originSessionId: 9c501d96-4768-4b9f-85ee-e238ae5cd3f1
  modified: 2026-12-02T09:00:44.241Z
---

**Incydent 02.12.2026 (Aracaffee, zgłoszenie klienta):** link aktywacyjny klienta `/aktywacja/{customer}` obsługiwała trasa SPRZEDAWCY `/aktywacja/{token}` (centrala zarejestrowana wcześniej, ta sama domena w trybie dedykowanym). Klient dostawał formularz sprzedawcy, zapis odrzucany → „wymusza ponowne wpisanie hasła”, konto nieaktywne. Te same kolizje: `/nowe-haslo/{x}`, `/wypisz-sie/{x}` (+ `/przywroc`). Magellan miał identyczne.

**Poprawka:** trasy sprzedawcy dostały `$panelPrefix` (`/sprzedawca` w trybie dedykowanym, pusty w SaaS — Kramio bez zmian). Aracaffee `1168c64`, Magellan `ceed025`. Klientowi `LUKASZ.NIR@ICLOUD.COM` wysłany nowy link 02.12 09:59.

**Dlaczego test nie złapał:** `DedicatedModeTest::duplicateAddressesIn()` porównywał URI dosłownie — `{token}` ≠ `{customer}`. Teraz parametry ujednolicone do `{*}`, metody rozbite, HEAD pominięty; jedyny celowy wyjątek `GET polityka-prywatnosci`. Na starych trasach oblewa z 4 kolizjami.

**How to apply:** nowa trasa centrali w instalacji dedykowanej → `$panelPrefix`, jeśli kształtem może przypominać adres sklepu. Test kolizji musi być zielony. Kramio (SaaS) nie ma tego problemu, bo sklep żyje na subdomenie. Powiązane: [[plan-aracaffee-dedicated]], [[plan-magellan-bay-separate-project]].
