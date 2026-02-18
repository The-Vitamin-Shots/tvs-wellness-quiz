# Customization Guide

This guide explains how to customize the TVS Wellness Quiz for your needs.

## Brand Colors

The plugin uses CSS custom properties. Edit these in the `<style>` block:

```css
:root {
  --gold: #F1C349;          /* Primary accent color */
  --gold-dark: #d4a017;     /* Hover/active states */
  --gold-light: #fff8e1;    /* Light backgrounds */
  --gold-glow: rgba(241,195,73,.3); /* Glow effects */
  --dark: #1a1a2e;          /* Headings */
  --white: #ffffff;         /* Card backgrounds */
  --bg: #fafafa;            /* Section backgrounds */
}
```

## Product Configuration

Products are defined in the JavaScript `P` object. Each product has:

| Property | Description |
|----------|-------------|
| `name` | Display name |
| `tag` | Tagline shown under name |
| `img` | Product image URL |
| `alt` | Image alt text |
| `desc` | Personalized recommendation description |
| `feat` | Array of feature badges |
| `price` | Display price |
| `note` | Subscription note |
| `url` | Buy button link |

## Scoring Matrix

The scoring matrix `S` assigns points (0–3) for each answer:

```javascript
S = {
  1: {  // Question 1: Goals
    memory:      { s:3, g:0, p:0 },  // Shots: 3pts
    performance: { s:2, g:0, p:1 },
    wellbeing:   { s:0, g:0, p:3 },  // Sprinkles: 3pts
    beauty:      { s:0, g:3, p:0 },  // Glam Dust: 3pts
  },
  // ... etc
}
```

- `s` = Vitamin Shots score
- `g` = Glam Dust score
- `p` = Vitamin Sprinkles score

## Adding/Removing Questions

1. Add a new `<div class="tvs-qc" data-q="N">` block
2. Update the total `T` variable in JavaScript
3. Add corresponding scoring entry in the `S` object
4. Update progress bar calculations

## FAQ Section

FAQ items use an accordion pattern. Add new items:

```html
<div class="tvs-faq">
  <div class="tvs-faq-q" onclick="tvsToggleFaq(this)">
    Your Question?
    <span class="tvs-faq-arrow">▼</span>
  </div>
  <div class="tvs-faq-a">
    <p>Your answer here.</p>
  </div>
</div>
```

---

Need help? Visit [thevitaminshots.com/contact/](https://thevitaminshots.com/contact/)
