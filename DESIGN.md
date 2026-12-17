# DESIGN.md - Vue & Tailwind Design System

## 1. Visual Direction & Anti-Slop Rules
- **Style:** Clean, high-craft operational SaaS / enterprise interface. Crisp borders, high contrast, generous whitespace, and clear data hierarchy.
- **Strict Prohibitions:**
  - NO generic AI purple/indigo gradients (`from-indigo-500 to-purple-600`).
  - NO floating decorative blobs, stock-style illustrations, or unnecessary glassmorphism.
  - NO heavy drop shadows (`shadow-xl`, `shadow-2xl`); rely on subtle 1px borders (`border-slate-200`) and flat elevation.

## 2. Color Tokens (Tailwind CSS)
- **Canvas / Background:** `bg-slate-50` (page background), `bg-white` (cards, modals, tables).
- **Primary Brand Action:** `bg-slate-900 hover:bg-slate-800 text-white` (or project primary accent defined in `tailwind.config.js`).
- **Text Hierarchy:**
  - Primary heading/body: `text-slate-900`
  - Secondary / labels: `text-slate-600`
  - Muted / metadata: `text-slate-400`
- **Borders & Dividers:** `border-slate-200` (default), `border-slate-300` (hover/focus).
- **Semantic Status:**
  - Success: `bg-emerald-50 text-emerald-700 border-emerald-200`
  - Warning: `bg-amber-50 text-amber-700 border-amber-200`
  - Danger: `bg-rose-50 text-rose-700 border-rose-200`

## 3. Typography & Spacing
- **Font Family:** System sans / Inter (`font-sans`), tabular numerals (`tabular-nums`) for all financial figures, IDs, dates, and table metrics.
- **Card Padding:** `p-5` or `p-6` with `rounded-lg` (avoid overly rounded `rounded-2xl`/`rounded-3xl` on data cards).
- **Form Inputs:** Compact height (`h-9` or `h-10`), `rounded-md`, `border-slate-300`, clear focus ring (`focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900`).
- **Tables:** Sticky or clean `bg-slate-50` header (`text-xs font-semibold uppercase tracking-wider text-slate-500`), compact row padding (`py-3 px-4`), hover state `hover:bg-slate-50/80`.