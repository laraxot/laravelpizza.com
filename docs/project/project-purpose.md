# 🍕 Laravel Pizza - Scopo del Progetto

**Tema**: Meetup
**Tipo**: Dual-Purpose Platform

---

## 🎯 Scopo Principale

**Laravel Pizza** è una **piattaforma dual-purpose** che combina:

1. **Pizzeria con Delivery** (Sito Pubblico)
2. **Community di Sviluppatori Laravel** (Area Membri)

Non è solo una pizzeria. Non è solo una community. È **entrambe le cose insieme**.

---

## 🍕 Faccia 1: Pizzeria con Delivery

### Target
- **Pubblico generale** che vuole ordinare pizza a domicilio
- Clienti locali nella città della pizzeria
- Focus su ordini, menu, consegna

### Funzionalità
- **Menu Pizze**: Catalogo con prezzi (Margherita €8, Diavola €10, ecc.)
- **Carrello**: Sistema e-commerce per ordinare
- **Delivery**: Consegna veloce in 30 minuti
- **Pagamenti**: Sistema di pagamento online
- **Tracking Ordini**: Monitoraggio consegna in tempo reale

### Design
- **Tema Chiaro**: Background bianco, colori caldi (rosso pizza)
- **Stile**: Accogliente, familiare, italiano
- **Navigazione**: Home, Menu, Chi Siamo, Contatti, Carrello
- **CTA**: "Ordina Ora", "Sfoglia il Menù"

### Riferimento
- Screenshot: `01a.png`
- URL: Home page principale
- File HTML: `index.html` (versione delivery)

---

## 👨‍💻 Faccia 2: Community di Sviluppatori Laravel

### Target
- **Sviluppatori Laravel, Filament, Livewire**
- Developer community appassionati di coding e pizza
- Focus su networking, eventi, condivisione conoscenza

### Funzionalità
- **Eventi Meetup**: Calendar di eventi con registrazione
- **Community Chat**: Chat real-time tra membri
- **Dashboard Personale**: Stats personali (eventi partecipati, messaggi, pizza mangiate)
- **Profilo Utente**: Bio, interessi, badge
- **Networking**: Connessioni con altri developer

### Design
- **Tema Scuro**: Background slate-900, stile moderno tech
- **Stile**: Developer-friendly, professionale, community-focused
- **Navigazione**: Events, Community Chat, Dashboard, Profile, Logout
- **CTA**: "Join the Community", "Browse Events"

### Riferimento
- Screenshot: `01b.png` (header), dashboard.png, profile.png
- URL: `/events.html`, `/dashboard.html`, `/profile.html`
- Area: Membri autenticati

---

## 🎭 Il Doppio Gioco

### Come Funziona l'Integrazione

```
┌─────────────────────────────────────────┐
│     SITO PUBBLICO (Non autenticato)     │
│                                         │
│  • Home (delivery theme)                │
│  • Menu Pizze                           │
│  • Ordina Pizza                         │
│  • Chi Siamo                            │
│  • Contatti                             │
│                                         │
│  [Login] ─────────────────┐             │
└───────────────────────────┼─────────────┘
                            │
                            ▼
┌─────────────────────────────────────────┐
│      AREA MEMBRI (Autenticato)          │
│                                         │
│  • Dashboard (stats personali)          │
│  • Events (meetup Laravel)              │
│  • Community Chat                       │
│  • Profile                              │
│  • [BONUS] Ordini Pizza con Sconto      │
│                                         │
└─────────────────────────────────────────┘
```

### Value Proposition Unica

1. **Per Clienti Normali**:
   - Ordinano pizza online
   - Consegna veloce
   - Ingredienti freschi

2. **Per Developer**:
   - Ordinano pizza online
   - **+ Partecipano a meetup**
   - **+ Networking con altri dev**
   - **+ Sconti speciali membri community**
   - **+ Pizza gratis agli eventi!**

3. **Per la Pizzeria**:
   - Vendita pizza normale
   - **+ Base di clienti fedeli** (la community)
   - **+ Marketing organico** (meetup = pubblicità)
   - **+ Brand riconoscibile** nella dev community

---

## 🏗️ Architettura Tecnica

### Due Modalità di Rendering

#### Modalità 1: Sito Pubblico (Delivery)
```
index.html (delivery version)
  ↓
- bg-white (tema chiaro)
- Navigation: Home, Menu, Chi Siamo, Contatti, Cart
- Hero: "La Pizza Artigianale che ami, a casa tua"
- Features: Consegna Veloce, Ingredienti Freschi, Ricette Tradizionali
- Section: Le Nostre Pizze (Margherita, Diavola, Quattro Formaggi)
- Footer: Info delivery, orari, contatti
```

#### Modalità 2: Area Membri (Community)
```
dashboard.html / events.html
  ↓
- bg-slate-900 (tema scuro)
- Navigation: Events, Community Chat, Dashboard, Profile, Logout
- Stats: Eventi, Membri, Messaggi, Pizza Slices
- Upcoming Events: Laravel meetups
- Quick Actions: Browse Events, Community Chat, Edit Profile
- Footer: Community links, code of conduct, resources
```

### Condivisione Componenti

Alcuni componenti sono **condivisi**:
- **Login/Register**: Usato da entrambe le modalità
- **Footer**: Versione duale (delivery + community links)
- **Navigation**: Componente con props per switching modalità
- **CSS/Tailwind**: Stesso tema con varianti chiaro/scuro

---

## 📊 User Journey

### Scenario A: Cliente Occasionale
1. Arriva su laravelpizza.com
2. Vede sito delivery (tema chiaro)
3. Ordina pizza
4. Riceve consegna
5. **Fine** (non sa nemmeno che esiste la community)

### Scenario B: Developer Curioso
1. Arriva su laravelpizza.com
2. Vede sito delivery (tema chiaro)
3. Nota link "Events" o "Community" nel footer
4. Clicca e scopre i meetup Laravel
5. Fa login/registrazione
6. Accede a dashboard (tema scuro)
7. Si registra a un evento
8. **Ordina pizza per il meetup** (con sconto membri!)
9. Partecipa all'evento
10. Diventa membro attivo della community

### Scenario C: Developer Già Membro
1. Va direttamente su laravelpizza.com/login
2. Login
3. Dashboard con stats personali
4. Controlla prossimi eventi
5. Chatta con altri membri
6. **Ordina pizza (sconto automatico come membro)**
7. Partecipa a meetup

---

## 🎨 Design System Duale

### Colori

#### Delivery Theme (Pubblico)
- **Primary**: Red (#dc2626) - rosso pizza
- **Background**: White (#ffffff)
- **Text**: Gray-900 (#111827)
- **Accents**: Yellow (pizza cheese), Green (fresh ingredients)

#### Community Theme (Membri)
- **Primary**: Red (#dc2626) - stesso rosso, brand consistency
- **Background**: Slate-900 (#0f172a) - dark theme developer
- **Text**: White (#ffffff)
- **Accents**: Slate-700, Slate-800 (cards, borders)

### Typography
- **Font**: Inter (stesso per entrambi)
- **Delivery**: Font sizes più grandi, più friendly
- **Community**: Font sizes standard, più professionale

---

## 🚀 Perché Questo Approccio è Geniale

1. **Doppia Revenue Stream**:
   - Vendita pizza normale (B2C)
   - Vendita pizza + servizi eventi (B2B community)

2. **Marketing Organico**:
   - I meetup sono pubblicità gratuita
   - Developer parlano del brand online
   - "Hai provato Laravel Pizza? È anche una community!"

3. **Customer Retention**:
   - Membri community = clienti fedeli
   - Ordinano regolarmente pizza per meetup
   - Brand loyalty attraverso networking

4. **Differenziazione**:
   - Non è "solo un'altra pizzeria"
   - Unico concept nel settore
   - Memorabile e condivisibile

5. **Tech Stack as Marketing**:
   - Costruito con Laravel/Filament/Livewire
   - Stessa tech stack che usa la community
   - "Practice what you preach"

---

## 📱 Esempi Pratici

### Home Page - Due Versioni

**Per Utente Non Autenticato**:
```
[Logo] Laravel Pizza
[Nav] Home | Menu | Chi Siamo | Contatti | [Cart(2)]

[Hero]
La Pizza Artigianale
che ami, a casa tua
[CTA: Sfoglia il Menù] [CTA: Contattaci]

[Features]
⚡ Consegna Veloce | ✓ Ingredienti Freschi | ❤️ Ricette Tradizionali

[Pizze]
🍕 Margherita €8  |  🌶️ Diavola €10  |  🧀 Quattro Formaggi €11
```

**Per Utente Autenticato (Developer)**:
```
[Logo] Laravel Pizza Meetups
[Nav] Events | Community Chat | Dashboard | [User: marco xot ▼] | Logout

[Dashboard]
Welcome back, marco xot!

📅 Events Attended: 12
👥 Community Members: 248
💬 Messages Sent: 156
🍕 Pizza Slices: 47

[Your Upcoming Events]
- Laravel 11 Release Pizza Party (Dec 15, 2024)
- Filament Admin Panel Workshop (Dec 22, 2024)

[Quick Actions]
🍕 Browse Events  |  💬 Community Chat  |  👤 Edit Profile
```

---

## 🎯 Target Finale

### Obiettivo a 6 Mesi
- **1000+ ordini/mese** (clienti normali + membri)
- **200+ membri community** developer attivi
- **4 eventi/mese** Laravel meetups
- **Partnership** con Laravel Italia, Filament Italia

### Obiettivo a 1 Anno
- **Espansione** in altre città italiane
- **Franchise model**: Altre pizzerie possono adottare il concept
- **Laravel Pizza Network**: Community nazionale
- **Sponsorizzazioni**: Laravel/Filament sponsor ufficiali degli eventi

---

## 💡 Insights Chiave per Developer

Se stai lavorando su questo progetto, ricorda:

1. **Non sono due progetti separati** - è UNO con due facce
2. **Il design duale è intenzionale** - chiaro per delivery, scuro per community
3. **La pizza è il collante** - unisce business e community
4. **Tech stack = marketing** - Laravel attrarrà developer
5. **Community = clienti fedeli** - investment a lungo termine

---

## 📚 File di Riferimento

- `index.html` - Home delivery (tema chiaro)
- `events.html` - Eventi meetup (tema scuro)
- `dashboard.html` - Dashboard membri (tema scuro)
- `profile.html` - Profilo utente (tema scuro)
- `login.html` - Login (condiviso)
- `register.html` - Registrazione (condiviso)
- `menu.html` - Menu pizze (delivery)
- `cart.html` - Carrello (delivery)

- Screenshot: `01a.png` (delivery)
- Screenshot: `01b.png` (community header)
- Screenshot: dashboard e profile (community area)

---

## 🎪 Il Nome "Laravel Pizza"

È un **doppio senso perfetto**:

1. **Per non-developer**: "Laravel Pizza" suona come un nome esotico/trendy per una pizzeria
2. **Per developer**: "Laravel Pizza" = Community di Laravel developer che mangiano pizza

Stesso brand, due interpretazioni diverse. Geniale! 🧠

---

**Conclusione**: Laravel Pizza non è "una pizzeria che fa meetup" né "una community che ordina pizza". È una **piattaforma integrata** dove delivery business e developer community si potenziano a vicenda.

🍕 + 👨‍💻 = 💰💰💰

## Contenuto integrato da `docs/project-purpose.md`

# Project Purpose: Laravel Pizza Meetups

## Overview
**Laravel Pizza Meetups** is a community-driven web platform dedicated to connecting developers within the Laravel ecosystem (including Filament and Livewire). The project aims to facilitate the organization of local meetups, knowledge sharing, and professional networking, all centered around the shared love for code and pizza.

## Core Objectives
1.  **Community Building**: Create a central hub for Laravel developers to connect, chat, and collaborate.
2.  **Event Management**: Provide a robust system for organizing and discovering local meetups and events.
3.  **Knowledge Sharing**: Foster an environment for learning through workshops, talks, and community discussions.

## Technical Scope & Implementation

### Architecture
-   **Framework**: Laravel (PHP)
-   **Frontend**: Laravel Folio pages with Volt/Livewire components, styled with Tailwind CSS and Alpine.js for client-side enhancements.
-   **Build Tool**: Vite
-   **Modularity**: The project uses `nwidart/laravel-modules` to organize features into distinct modules (e.g., `Meetup`, `User`, `Activity`).

### Front Office Architecture (Folio + Volt)
-   **Laravel Folio**: File-based routing system (NO controllers/routes in web.php/api.php)
    -   Pages automatically created from Blade files in `/resources/views/pages/`
    -   Example: `/resources/views/pages/events/index.blade.php` → `/events`
-   **Laravel Volt**: Declarative components with PHP logic and Blade templates in single files
    -   Reduces boilerplate code
    -   Enables reactive UIs without traditional controllers
-   **File Structure**:
    -   `/Themes/Meetup/resources/views/pages/` - Public-facing pages managed by Folio
    -   `/Themes/Meetup/resources/views/components/` - Reusable Volt/Livewire components
    -   `/Themes/Meetup/resources/views/layouts/` - Page layouts

### Critical Implementation Rule
-   **Front Office**: Use ONLY Folio + Volt + Livewire (NO controllers)
-   **Back Office**: Use traditional controllers and routes (Filament admin)
-   **NEVER** write routes in web.php/api.php for front office functionality
-   **NEVER** create controllers for front office pages (use Folio + Volt instead)

### Current Development State (Meetup Theme)
The `Meetup` theme is currently in the prototyping phase, located at `laravel/Themes/Meetup/resources/html`.

#### Key Components
-   **Navigation**: A responsive, reusable header component implemented via JavaScript injection (`js/navigation.js`). It includes:
    -   Logo and branding
    -   Navigation links (Home, Events, Chat)
    -   Language selection dropdown
    -   Authentication links (Login/Register)
    -   Mobile menu toggle
-   **Footer**: A standardized footer component implemented via JavaScript injection (`js/footer.js`), containing:
    -   Project branding and mission statement
    -   Quick links to resources and community pages
    -   Social media links
-   **Pages**:
    -   `index.html`: Landing page with event highlights and community features.
    -   `events.html`: Listing of upcoming meetups and events.
    -   `login.html` / `register.html`: User authentication pages.
    -   `chat.html`: Community chat interface (placeholder).

### Design System
-   **Styling**: Tailwind CSS is used for utility-first styling, ensuring a modern and responsive design.
-   **Interactivity**: Alpine.js handles client-side interactions like dropdowns and mobile menus.
-   **Assets**: Standardized assets (logos, icons) are managed within the theme's resource directories.

## Future Roadmap
-   **Backend Integration**: Transition the static HTML prototypes into dynamic Folio pages powered by Livewire/Volt components.
-   **User Profiles**: Implement full user profile management and dashboard features using Volt components.
-   **Event Booking**: Add functionality for users to RSVP and book tickets for events with Volt-powered forms.
-   **Real-time Chat**: Integrate real-time chat functionality using Laravel Reverb or similar technologies with Volt components.
-   **Folio Route Structure**: Implement comprehensive file-based routing for all public pages.
-   **Volt Component Library**: Build reusable Volt components following the pizza metaphor design system.

## Folio + Volt Implementation Strategy

### Route Structure
The theme will implement Laravel Folio routing with the following structure:
- `/` - Homepage (index.blade.php)
- `/events` - Event listing (events/index.blade.php)
- `/events/{event}` - Event detail (events/[event].blade.php)
- `/profile/{user}` - User profile (profile/[user].blade.php)
- `/dashboard` - User dashboard (dashboard.blade.php)
- `/chat` - Community chat (chat.blade.php)

### Volt Component Guidelines
- All interactive elements will use Laravel Volt components
- Components will follow the pizza metaphor design system
- State management will be handled within Volt components
- Form validation will use Volt's built-in validation features
