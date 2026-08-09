---
name: Cinematic Noir
colors:
  surface: '#131313'
  surface-dim: '#131313'
  surface-bright: '#393939'
  surface-container-lowest: '#0e0e0e'
  surface-container-low: '#1c1b1b'
  surface-container: '#201f1f'
  surface-container-high: '#2a2a2a'
  surface-container-highest: '#353534'
  on-surface: '#e5e2e1'
  on-surface-variant: '#e9bcb6'
  inverse-surface: '#e5e2e1'
  inverse-on-surface: '#313030'
  outline: '#af8782'
  outline-variant: '#5e3f3b'
  surface-tint: '#ffb4aa'
  primary: '#ffb4aa'
  on-primary: '#690003'
  primary-container: '#e50914'
  on-primary-container: '#fff7f6'
  inverse-primary: '#c0000c'
  secondary: '#ffb3ad'
  on-secondary: '#68000a'
  secondary-container: '#a00216'
  on-secondary-container: '#ffa9a2'
  tertiary: '#a7c8ff'
  on-tertiary: '#003061'
  tertiary-container: '#0072d7'
  on-tertiary-container: '#f8f9ff'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#ffdad5'
  primary-fixed-dim: '#ffb4aa'
  on-primary-fixed: '#410001'
  on-primary-fixed-variant: '#930007'
  secondary-fixed: '#ffdad7'
  secondary-fixed-dim: '#ffb3ad'
  on-secondary-fixed: '#410004'
  on-secondary-fixed-variant: '#930012'
  tertiary-fixed: '#d5e3ff'
  tertiary-fixed-dim: '#a7c8ff'
  on-tertiary-fixed: '#001b3c'
  on-tertiary-fixed-variant: '#004689'
  background: '#141414'
  on-background: '#e5e2e1'
  surface-variant: '#353534'
typography:
  display-hero:
    fontFamily: Archivo Narrow
    fontSize: 72px
    fontWeight: '700'
    lineHeight: 80px
    letterSpacing: -0.02em
  display-hero-mobile:
    fontFamily: Archivo Narrow
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 44px
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Archivo Narrow
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-md:
    fontFamily: Archivo Narrow
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  metadata:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  container-max: 1920px
  edge-margin-desktop: 60px
  edge-margin-tablet: 32px
  edge-margin-mobile: 16px
  gutter: 8px
  section-gap: 48px
---

## Brand & Style

The design system is built upon a **Cinematic Dark Mode** aesthetic, designed to fade into the background and allow content—high-quality imagery and video—to take center stage. The brand personality is immersive, premium, and authoritative, evoking the feeling of a darkened theater.

The style leverages **Modern Minimalism** mixed with **Glassmorphism**. It utilizes deep black surfaces, high-contrast typography, and vibrant primary accents to guide user intent. Visual hierarchy is established through scale and motion rather than heavy decorative elements. The emotional response should be one of sophisticated entertainment and effortless discovery.

## Colors

The palette is intentionally restricted to maintain a high-end, cinematic feel. 

- **Primary Red:** Reserved exclusively for calls to action, progress indicators, and active states. It should vibrate against the dark background to draw immediate attention.
- **Backgrounds:** Use the true deep black (#141414) for the main canvas to ensure seamless blending with wide-screen cinematic content.
- **Surfaces:** Use subtle dark grays (#181818 to #2F2F2F) for cards and overlays to create depth without breaking the dark-room immersion.
- **Typography:** Pure white is used for headings to ensure maximum legibility, while muted grays are used for metadata and secondary descriptions to reduce visual noise.

## Typography

This design system uses a dual-font approach. **Archivo Narrow** provides a bold, authoritative voice for headings, reminiscent of cinematic billing blocks and movie posters. **Inter** handles all functional and body text, providing exceptional legibility at small sizes and maintaining a clean, systematic feel.

All headings should favor a tighter letter-spacing to appear more impactful. Hero typography should always be placed over a gradient scrim to ensure readability regardless of the background image.

## Layout & Spacing

The layout follows a **Fluid Grid** model with generous horizontal margins. 

- **Horizontal Ribbons:** Content is organized into rows (carousels) that bleed off the right edge of the screen, suggesting an infinite library.
- **The Hero Area:** The top 70-80% of the viewport is reserved for a primary feature, utilizing a vertical linear gradient (Black at bottom to Transparent at top) to blend the image into the UI.
- **Gutters:** Tight 8px spacing between thumbnails creates a "wall of content" effect, while larger 48px gaps between category rows prevent the interface from feeling cluttered.
- **Breakpoints:** On mobile, margins shrink significantly, and hero banners transition from landscape to a 2:3 portrait aspect ratio to better fill the vertical screen.

## Elevation & Depth

In a cinematic dark environment, depth is created through **Tonal Layers** and **Backdrop Blurs**:

- **Level 0 (Base):** The #141414 background.
- **Level 1 (Cards):** Surface grays with no shadows. High-quality imagery provides the visual weight.
- **Level 2 (Navigation):** A fixed top bar using a 20px backdrop blur and 70% opacity black. This keeps the focus on content as the user scrolls.
- **Level 3 (Hover States):** When a thumbnail is hovered, it scales up (1.1x) and gains a subtle ambient glow or a soft drop shadow to lift it above the grid.
- **Level 4 (Modals):** Overlays use a 90% opaque dark gray with a large (40px) diffused shadow to isolate the content from the background library.

## Shapes

The design system uses **Soft (Level 1)** roundedness. 

- **Thumbnails:** A slight 4px (0.25rem) radius softens the edges of cinematic posters without making them look "bubbly."
- **Buttons:** Follow a similar radius for a consistent, professional feel. 
- **Icons:** Use sharp or slightly rounded functional icons (2px stroke) to maintain the modern, technical aesthetic.
- **Avatars:** The only exception to the rule, utilizing a perfect circle or a sharp square depending on the user profile type.

## Components

### Buttons
- **Primary:** Netflix Red background, white text. Bold weight. High-contrast.
- **Secondary:** Translucent gray (rgba(255,255,255,0.2)) with a heavy backdrop blur. White text. Used for "More Info."
- **Icon Buttons:** Circular, translucent backgrounds used for "Play" or "Add to List" within card overlays.
- **Shine/Sweep effect (aplicar em TODOS os botões do HUB):** todo botão recebe um "brilho" que atravessa
  o elemento da esquerda para a direita quando o mouse passa por cima, seguindo a técnica abaixo:
  - **Pseudo-elemento (`::before` ou `::after`):** o brilho é um elemento invisível criado por código,
    sobreposto ao botão (sem usar imagem).
  - **Gradiente (`linear-gradient`):** o "flash" é um gradiente linear semi-transparente (tons de branco e
    transparente) inclinado em um ângulo de **~45 graus**.
  - **Animação de movimento (`transform: translateX`):** o gradiente é animado para percorrer rapidamente
    o botão, da esquerda para a direita, "cortando" o elemento.
  - **Gatilho (`:hover` ou `@keyframes`):** o brilho passa no **`:hover`** (combinado com o hover padrão
    do botão); **apenas no `:hover`** — sem repetição contínua automática (`@keyframes` infinito não é
    usado em nenhum botão; decisão do usuário em 08/08/2026). Respeitar sempre
    `prefers-reduced-motion`.
  - **Regras obrigatórias:** `overflow: hidden` no botão para o brilho não vazar; o efeito não pode reduzir
    o alvo de toque mínimo de **44x44px** nem o contraste do texto; em `prefers-reduced-motion: reduce`,
    desabilitar a animação (o botão mantém apenas o hover de cor/sombra).
  - **Implementação no projeto:** regra **global** no `resources/css/app.css` (efeito `.app-btn-shine`
    aplicado a `button`, `.app-btn`, `a[class*="app-btn"]`, `a[class*="bg-primary"]` e
    `a[class*="border-white/20"]` — cobre todos os botões primários, secundários, de tabela e âncoras
    estilizadas como botão), com `position: relative`, `overflow: hidden`, `isolation: isolate` e
    `pointer-events: none` no brilho; disparo **apenas no `:hover`** (passagem única) e desabilitado em
    `prefers-reduced-motion: reduce`. Implementado em 08/08/2026.

### Content Carousels
- Horizontal scrolling containers.
- Include "Peek" behavior: the next item in the row should be partially visible at the edge of the screen to encourage scrolling.
- Navigation arrows appear only on hover.

### Thumbnails (Cards)
- 16:9 aspect ratio for episodes/movies; 2:3 for trending posters.
- Hover state: Scales up, displays a brief video preview or expanded metadata (Rating, Duration, Genres).

### Input Fields
- Underlined or subtly boxed with a dark gray stroke. 
- Focus state: The border or underline transitions to Primary Red.

### Navigation Bar
- Minimalist links (Home, TV Shows, Movies, New & Popular).
- On scroll, the background transitions from transparent to a blurred dark gray to maintain legibility over moving content.

---

## Implementation note

This design system is a generic streaming-style reference. For the HUB project, always follow the functional scope of `docs/FSD.md`. Examples that imply out-of-scope features are illustrative only: the "Add to List"/"Play" icon buttons (favorites and media playback are not part of v1) and the generic navigation links ("TV Shows / Movies / New & Popular") must be adapted to the actual modules (Catálogo, Downloads, Meus relatos, Administração, etc.).