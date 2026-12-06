# Diagram Sistem BattleArena

Folder ini berisi salinan **SVG** dari seluruh diagram Mermaid pada
[`../diagram-mermaid.md`](../diagram-mermaid.md). Sumber kebenaran tetap berkas
Mermaid tersebut; SVG hanya bentuk siap-lihat agar diagram dapat dibuka tanpa
peramban atau editor yang mendukung Mermaid.

|  No | Berkas                                                               | Diagram                                               |
| --: | -------------------------------------------------------------------- | ----------------------------------------------------- |
|   1 | [`01-dfd-konteks.svg`](01-dfd-konteks.svg)                           | DFD diagram konteks                                   |
|   2 | [`02-dfd-level-0.svg`](02-dfd-level-0.svg)                           | DFD level 0                                           |
|   3 | [`03-erd.svg`](03-erd.svg)                                           | Entity Relationship Diagram (ERD)                     |
|   4 | [`04-uml-use-case.svg`](04-uml-use-case.svg)                         | UML use case diagram                                  |
|   5 | [`05-uml-class.svg`](05-uml-class.svg)                               | UML class diagram                                     |
|   6 | [`06-activity-pendaftaran.svg`](06-activity-pendaftaran.svg)         | Activity diagram pendaftaran tim                      |
|   7 | [`07-activity-kelola-turnamen.svg`](07-activity-kelola-turnamen.svg) | Activity diagram pengelolaan turnamen dan bracket     |
|   8 | [`08-activity-verifikasi.svg`](08-activity-verifikasi.svg)           | Activity diagram verifikasi, input skor, dan pemenang |

## Cara Merender Ulang

SVG dibuat pada 26 November 2026 dengan mengirim setiap blok Mermaid sebagai
teks biasa ke layanan render Kroki:

```bash
curl -X POST -H "Content-Type: text/plain" \
  --data-binary @diagram.mmd \
  https://kroki.io/mermaid/svg -o hasil.svg
```

Alternatif lokal: gunakan Mermaid CLI (`mmdc -i diagram.mmd -o hasil.svg`) atau
pratinjau Mermaid di VS Code. Jika isi `diagram-mermaid.md` berubah, render ulang
berkas SVG yang terkait agar tetap sinkron.

## Catatan

- Tidak ada berkas `.drawio` untuk proyek ini; seluruh diagram berasal dari
  Mermaid, bukan digambar ulang secara manual.
- Nama berkas mengikuti pola tahap 02: DFD, ERD, UML, lalu activity diagram.
- Diagram yang memuat teks berbahasa Indonesia memerlukan font yang mendukung
  karakter Latin; SVG memakai font sistem sehingga tampilan dapat sedikit
  berbeda antarmesin.
