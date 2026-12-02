# DOKUMENTU REKEZITU PRODUTU (PRD) / PRODUCT REQUIREMENT DOCUMENT
## SISTEMA INFORMASAUN BAZE DE DADUS REKURSUS UMANUS (DB_MI)
### MINISTÉRIO DO INTERIOR - REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE (RDTL)

---

> **Versaun Dokumentu:** 1.0.0  
> **Data:** Novembru 2026  
> **Status:** Final & Aprovadu  
> **Lian Ofisiál Sistema:** Tetun (Tetum) & Português Tékniku  
> **Plataforma:** Web Application (Laravel 12, PHP 8.2, MySQL / SQLite, Bootstrap 5, Chart.js)

---

## 1. INTRODUSAUN & VIZAUN JERÁL (VISI & GAMBARAN UMUM)

### 1.1 Kontestu & Istória (Latar Belakang)
Ministério do Interior (MI) Governu Repúblika Demokrátika de Timor-Leste durante ne'e uza baze de dadus desktop **Microsoft Access (`MI_2.accdb`)** hodi jere dadus rekursus umanus (Direcção Nacional de Recursos Humanos - DNRH). Sistema Access ne'e kobre dadus funsionáriu, rejistu kolokasaun servisu, kontratu no funsaun, promosaun jerál, eskalaun salariál tuir tabela saláriu funsaun públika, formasaun no kursus, dadus família, lista karta kondusaun, no arkivu eletróniku.

Maski nune'e, sistema Microsoft Access iha limitasaun boot hanesan:
1. Dificuldade atu fahe dadus iha rede lokál (multi-user limitadu tebes no fasil atu corrupt).
2. La iha kontrolu seguransa nivel usuáriu ne'ebé rigorozu (role-based access control).
3. La iha painél interativu (dashboard estatístiku) ba tomada de desizaun.
4. Dificuldade atu esporta relatóriu automatizadu ba formasaun PDF no Excel husi navegador web.

Tanba ne'e, presiza halo transformasaun (migrasaun no re-enginyaria) husi Microsoft Access ba **Sistema Web Modernu ho Framework Laravel** no **Baze de Dadus MySQL**.

### 1.2 Objetivu Prinsipál (Tujuan Utama)
1. **Migrasaun Dadus Kompletu:** Transforma tabela no estrutura hotu husi MS Access (`MI_2.accdb`) ba MySQL ho integridade referensiál (Foreign Keys) no tipu dadus padraun.
2. **Plataforma Web Responsiva:** Dezenvolve aplikasaun web uza Laravel 12 ho arkitetura MVC (Model-View-Controller) ne'ebé responsivu iha desktop, tablet, no telemóvel.
3. **Autentikasaun ho 3 Nível Acessu (Role-Based Access Control):**
   - **Super Admin:** Acessu totál (jestor sistema, jestaun utilizador, CRUD hotu, backup dadus).
   - **Admin:** Jere dadus funsionáriu, kolokasaun, funsaun, avaliasaun, formasaun, no arkivu eletróniku.
   - **User (Utilizador):** Konsulta dadus (read-only), buka dadus, no esporta relatóriu.
4. **Painél Prinsipál Interativu (Dashboard):** Apresenta métrika estatístika, gráfiku distribusaun jéneru, kategoria funsionáriu (Permanente vs Kontratu), no grau saláriu.
5. **Módulu Relatóriu & Esportasaun:** Fasilita vizualizasaun no esportasaun relatóriu ba **PDF** (ho timbre ofisiál RDTL) no **Excel (.csv / .xls)**.
6. **Lian Tetum tuir Padraun MS Access:** Interface utilizador (UI), menu, formuláriu, mensajen, no relatóriu hotu uza lian ofisiál Tetun tuir dadus orijinál iha MS Access.

---

## 2. UTILIZADOR NO PAPÉL SIRA (USER ROLES & PERMISSIONS)

Sistema ne'e defini perfil utilizador tolu (3) tuir rekezitu:

| N° | Papél / Role | Lian Tetun | Deskrisaun & Direitu Acessu | Kredensiál Padraun |
|---|---|---|---|---|
| 1 | **Super Admin** | Super Administrador | Direitu tomak ba sistema: Kria, Edita, Apaga (Funsionáriu, Utilizador, Konfigurasaun, Backup, Audit Log). | `superadmin@mi.gov.tl` / `admin123` |
| 2 | **Admin** | Administrador DNRH | Jere dadus operasionál: Rejistu no halo atualizasaun ba dadus funsionáriu, kolokasaun, kontratu, promosaun, arkivu eletróniku, no halo relatóriu. | `admin@mi.gov.tl` / `admin123` |
| 3 | **User** | Utilizador Konsulta | Konsulta de'it (Read-Only): Buka dadus funsionáriu, haree perfil biográfiku, no esporta relatóriu ba PDF no Excel. La bele edita ka apaga dadus. | `user@mi.gov.tl` / `user123` |

---

## 3. MIGRASAUN TABELA ACCESS BA MYSQL

Tabela sira husi MS Access estruturadu iha MySQL hanesan:
- `funcionarios` (husi `CENTRO_DATA`)
- `colocacoes` (husi `TABELA_COLOCACAO`)
- `funcoes` (husi `TABELA_FUNCAO`)
- `escaloes_avaliacoes` (husi `TABELA SCALAO`)
- `promocoes_gerais` (husi `TABELA_PROMOSAUN_GERAL`)
- `cursos_formacoes` (husi `1CURSOS`)
- `bolsas_estudo` (husi `1BOLSU DE ESTUDO`)
- `cartas_conducao` (husi `1CARTA CONDUCAO`)
- `dados_familias` (husi `1DADUS FAMILIA`)
- `contactos_emergencia` (husi `1EMERCENCIA1`)
- `habilitacoes_literarias` (husi `1HABILITSAUN LITERARIAS 2`)
- `historicos_disciplinares` (husi `1HISTORIA INDIVIDUAL NEGATIF`)
- `nomeacoes` (husi `1NOMEAÇÃO`)
- `arquivos_eletronicos` (husi `ARQUIVO ELECTRONIC`)
- `informacoes_legais` (husi `TABELA_INFORMASAUN`)
- `users` (husi `USER`, `TUser`, `TUser1`)
- `municipios`, `postos`, `sucos`, `aldeias` (husi `ALDEIA`, `SUCO`, `POSTO`, `MUNICIPIO`, `FATIN`)
- `tabela_salarios_escaloes` (husi `VENCIMETO HO ESCALOES`)

---

## 4. RELATÓRIU & ESPORTASAUN (PDF NO EXCEL)
Sistema fornese esportasaun automatizadu:
1. **Esporta ba Excel (.xls / .csv):** Ficheiru formatadu ho UTF-8 BOM, kompativel kedas ho Microsoft Excel hodi la estraga letradu Tetun.
2. **Esporta ba PDF:** Layout limpu no formatadu tuir folha A4 ho Timbre Ofisiál Ministério do Interior RDTL, prontu atu print ka download.
