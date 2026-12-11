# School Planner 1.3.4

**Release-Titel:** `1.3.4 – Löschen und lange Lehrerhinweise`
**Tag:** `v1.3.4` · **Target:** `main`

---

## Behoben

**HTTP 405 bei jedem DELETE**
In `appinfo/routes.php` stand jede Löschroute zweimal unter demselben `name`.
Nextcloud bildet daraus denselben internen Routennamen, und die zweite
Eintragung überschreibt die erste – übrig blieb nur die POST-Variante auf
`…/delete`. Unter `/api/…/{id}` war damit nur noch `PUT` bekannt, jedes `DELETE`
endete in einem 405.

Betroffen waren alle sechs Paare – Kurse, Links, Stunden, Elemente,
Schüler:innen und Gruppen – sowie `exportData`, wo die POST-Route die GET-Route
verdrängt hat. Die jeweils zweite Route trägt jetzt ein `postfix`.

In der Weboberfläche ist das nie aufgefallen, weil `src/api.js` durchgehend
`POST …/delete` verwendet. Externe Clients schicken dagegen `DELETE` – dort
scheiterte nicht nur das Löschen, sondern auch jedes Rückgängigmachen beim
Anlegen oder Kopieren.

**HTTP 500 bei langen Lehrerhinweisen**
`teacher_note` lag als `string(255)` in der Datenbank. Ein Hinweis mit rund 280
Zeichen wurde von der Datenbank abgelehnt, und daraus wurde ein 500. Die neue
Migration `Version000015` stellt `teacher_note` und `goal` auf `TEXT` um –
beides sind freie Textfelder ohne fachlichen Grund für eine Längengrenze.

**Klare Meldung statt Serverfehler**
Zu lange Eingaben in längenbegrenzten Feldern (Titel, Namen, Link-Bezeichnung)
beantworten die Endpunkte jetzt mit `400` und nennen Feld, tatsächliche Länge
und Maximum – statt eines 500, der für die aufrufende Seite nicht von einem
echten Serverfehler zu unterscheiden ist.

## Upgrade-Hinweise

- Die Migration ändert ausschließlich Spaltentypen. **Es gehen keine Daten
  verloren**, bestehende Hinweise und Ziele bleiben erhalten.
- Keine Änderung an der Bedienung in der Weboberfläche.
- Wer die Schnittstelle von außen nutzt: `DELETE /api/…/{id}` funktioniert
  wieder. Die Variante `POST /api/…/{id}/delete` bleibt unverändert bestehen.

**Kompatibilität:** Nextcloud 32–33
**Voller Changelog:** https://github.com/holger-dev/schoolplanner/compare/v1.3.3...v1.3.4
