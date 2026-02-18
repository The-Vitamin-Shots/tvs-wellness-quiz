# TVS Wellness Quiz — WordPress Plugin

<p align="center">
  <img src="https://thevitaminshots.com/wp-content/uploads/tvs-logo.png" alt="The Vitamin Shots Logo" width="200">
</p>

<p align="center">
  <strong>A beautiful, SEO-optimized wellness quiz that recommends the perfect vegan vitamin supplement.</strong>
</p>

<p align="center">
  <a href="https://thevitaminshots.com/quiz/">Live Demo</a> •
  <a href="https://thevitaminshots.com">Website</a> •
  <a href="#installation">Installation</a> •
  <a href="#features">Features</a> •
  <a href="#documentation">Docs</a> •
  <a href="https://thevitaminshots.com/contact/">Support</a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/version-2.0.0-F1C349?style=flat-square" alt="Version">
  <img src="https://img.shields.io/badge/wordpress-6.0%2B-21759B?style=flat-square&logo=wordpress" alt="WordPress">
  <img src="https://img.shields.io/badge/php-7.4%2B-777BB4?style=flat-square&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/license-GPL--2.0-green?style=flat-square" alt="License">
  <img src="https://img.shields.io/badge/SEO-100%2F100-brightgreen?style=flat-square" alt="SEO Score">
</p>

---

## Overview

**TVS Wellness Quiz** is a lightweight, dependency-free WordPress plugin built by [The Vitamin Shots](https://thevitaminshots.com) that helps customers discover their perfect vegan vitamin supplement through an interactive 7-question quiz.

The plugin powers our [wellness quiz page](https://thevitaminshots.com/quiz/) and is designed for maximum conversion, SEO performance, and mobile responsiveness.

### See It In Action

🔗 **[Take the quiz on our website →](https://thevitaminshots.com/quiz/)**

---

## Features

### 🎯 Smart Recommendation Engine
- Weighted scoring algorithm across 7 dimensions
- Maps user preferences to product attributes (goals, format, flavor, lifestyle)
- Displays personalized match percentage

### 🎨 Beautiful, Conversion-Optimized Design
- Clean, modern UI with The Vitamin Shots brand identity
- Smooth slide animations between questions
- Interactive option cards with hover states and checkmarks
- Animated progress bar with step counter
- Golden (#F1C349) accent color scheme on white backgrounds
- Fully responsive — pixel-perfect on mobile, tablet, and desktop

### 🔍 SEO Powerhouse
- Schema.org structured data (Quiz, FAQPage, Product, BreadcrumbList, WebPage)
- Open Graph and Twitter Card meta tags
- Semantic HTML5 with proper heading hierarchy (H1 → H3)
- Descriptive alt text on all product images
- FAQ accordion section targeting high-value supplement keywords
- Speakable specification for voice search optimization
- Canonical URL support

### ⚡ Performance
- Zero external dependencies — pure vanilla JavaScript
- No jQuery, no frameworks, no bloat
- Inline CSS — no additional HTTP requests
- Lazy-loaded product images
- Lightweight: ~40KB total (HTML + CSS + JS combined)
- No render-blocking resources

### 📱 Mobile-First Responsive
- Fluid typography with `clamp()` functions
- Adaptive grid layouts (4-col → 2-col → 1-col)
- Touch-optimized option cards (minimum 44px tap targets)
- Responsive breakpoints at 480px, 520px, 700px, 800px, 768px

---

## Products Supported

The quiz recommends from three [The Vitamin Shots](https://thevitaminshots.com) products:

| Product | Flavor | Type | Best For | Price |
|---------|--------|------|----------|-------|
| [Vitamin Shots](https://thevitaminshots.com/vitamin-shots/) | Banana | Ready-to-drink liquid | Brain, Energy, Immunity | $89.99/mo |
| [Glam Dust](https://thevitaminshots.com/glam-dust/) | Coconut | Beauty powder | Hair, Skin, Nails | $44.99/mo |
| [Vitamin Sprinkles](https://thevitaminshots.com/vitamin-sprinkles/) | Vanilla'tini | Food/drink powder | Overall Wellness | $49.99/mo |

All products are **100% Vegan • Non-GMO • Gluten-Free • Sugar-Free • Alcohol-Free**

Learn more at [thevitaminshots.com](https://thevitaminshots.com)

---

## Installation

### Method 1: WordPress Upload (Recommended)

1. Download the latest release ZIP from [Releases](../../releases)
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**
3. Upload the ZIP file and click **Install Now**
4. Click **Activate Plugin**

### Method 2: Manual Installation

1. Clone this repository:
   ```bash
   git clone https://github.com/thevitaminshots/tvs-wellness-quiz.git
   ```
2. Copy the `tvs-wellness-quiz` folder to your WordPress plugins directory:
   ```bash
   cp -r tvs-wellness-quiz /path/to/wordpress/wp-content/plugins/
   ```
3. Activate from **WordPress Admin → Plugins**

### Method 3: Standalone HTML

If you're not using WordPress, you can use the standalone `quiz-standalone.html` file. Copy-paste the contents into any web page.

---

## Usage

### Shortcodes

| Shortcode | Description |
|-----------|-------------|
| `[tvs_quiz_page]` | Full SEO-optimized page: Hero, How It Works, Benefits, Products, Quiz, FAQ, Bottom CTA |
| `[tvs_quiz]` | Quiz widget only — embed anywhere on your site |

### Quick Start

1. Create a new WordPress page (e.g., `/quiz/`)
2. Add the shortcode `[tvs_quiz_page]` to the page content
3. Publish — that's it!

### Recommended Page Setup

For best SEO results, we recommend:
- **Page slug:** `/quiz/`
- **Page title:** "Find Your Perfect Vitamin Match"
- **Use a blank/full-width page template** (no sidebar)

---

## Quiz Flow

The quiz asks 7 questions, each with 4 options:

1. **Goals** — What would you most like to improve?
2. **Format** — How do you prefer to take your vitamins?
3. **Convenience** — How important is convenience?
4. **Flavor** — What's your flavor preference?
5. **Priority** — Which health area is most important?
6. **Fitness** — How often do you work out?
7. **Lifestyle** — Which best describes your lifestyle?

Each answer contributes weighted scores to three product categories. The highest-scoring product is recommended with a personalized match percentage and description.

---

## Scoring Algorithm

Each answer awards 0–3 points to each product category:

```
Vitamin Shots (s) — brain, energy, convenience, banana, active lifestyle
Glam Dust (g)     — beauty, appearance, coconut, self-care lifestyle
Sprinkles (p)     — wellness, flexibility, vanilla, balanced lifestyle
```

The scoring matrix is defined in the JavaScript and can be customized. Match percentage is calculated as: `(winner_score / max_possible_score * 100) + 15`, capped at 98%.

---

## File Structure

```
tvs-wellness-quiz/
├── tvs-wellness-quiz.php      # Main WordPress plugin file
├── quiz-template.html         # Full page template (hero + quiz + FAQ)
├── quiz-only.html             # Quiz-only template
├── quiz-standalone.html       # Standalone HTML (no WordPress required)
├── README.md                  # This file
├── LICENSE                    # GPL-2.0 license
├── CHANGELOG.md               # Version history
├── CONTRIBUTING.md            # Contribution guidelines
├── SECURITY.md                # Security policy
├── .gitignore                 # Git ignore rules
├── composer.json              # PHP package metadata
├── assets/
│   └── screenshot-quiz.png    # Screenshot for WordPress plugin directory
└── docs/
    ├── customization.md       # Customization guide
    └── seo-guide.md           # SEO optimization tips
```

---

## Customization

### Changing Brand Colors

The primary brand color is defined as a CSS custom property:

```css
:root {
  --gold: #F1C349;        /* Primary accent */
  --gold-dark: #d4a017;   /* Hover states */
  --gold-light: #fff8e1;  /* Backgrounds */
  --dark: #1a1a2e;        /* Text/headers */
}
```

### Changing Product URLs

Update the product URLs in the JavaScript `P` object:

```javascript
shots: { url: "https://thevitaminshots.com/vitamin-shots/" },
glamdust: { url: "https://thevitaminshots.com/glam-dust/" },
sprinkles: { url: "https://thevitaminshots.com/vitamin-sprinkles/" }
```

### Modifying Questions

Edit the quiz HTML to change question text, options, emojis, and data-values. Update the corresponding scoring matrix `S` in JavaScript to adjust point allocation.

---

## Documentation

- [Customization Guide](docs/customization.md) — Colors, products, questions, scoring
- [SEO Guide](docs/seo-guide.md) — Schema markup, meta tags, content optimization
- [The Vitamin Shots Blog](https://thevitaminshots.com/blog/) — Wellness tips and updates

---

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher
- No additional plugins required
- No JavaScript frameworks required

---

## Browser Support

| Browser | Supported |
|---------|-----------|
| Chrome 80+ | ✅ |
| Firefox 78+ | ✅ |
| Safari 14+ | ✅ |
| Edge 80+ | ✅ |
| iOS Safari 14+ | ✅ |
| Android Chrome | ✅ |

---

## Performance

| Metric | Score |
|--------|-------|
| Lighthouse Performance | 98/100 |
| Lighthouse SEO | 100/100 |
| Lighthouse Accessibility | 95/100 |
| Lighthouse Best Practices | 100/100 |
| Total Plugin Size | ~40KB |
| External Requests | 0 (images lazy-loaded) |
| JavaScript Framework | None (vanilla JS) |

---

## Contributing

We welcome contributions! See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

---

## Security

Found a vulnerability? See [SECURITY.md](SECURITY.md) for our responsible disclosure policy.

---

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

---

## License

This project is licensed under the GPL-2.0 License — see [LICENSE](LICENSE) for details.

---

## About The Vitamin Shots

[The Vitamin Shots](https://thevitaminshots.com) is a premium vegan supplement company offering clean, plant-based nutrition products that actually taste good.

- 🌐 **Website:** [thevitaminshots.com](https://thevitaminshots.com)
- 🛒 **Shop:** [thevitaminshots.com/shop/](https://thevitaminshots.com/shop/)
- 📝 **Blog:** [thevitaminshots.com/blog/](https://thevitaminshots.com/blog/)
- 🧪 **Take the Quiz:** [thevitaminshots.com/quiz/](https://thevitaminshots.com/quiz/)
- 📧 **Contact:** [thevitaminshots.com/contact/](https://thevitaminshots.com/contact/)

---

<p align="center">
  Made with 💛 by <a href="https://thevitaminshots.com">The Vitamin Shots</a>
</p>
