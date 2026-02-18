# SEO Optimization Guide

The TVS Wellness Quiz is built for maximum search engine visibility. Here's what's included and how to optimize further.

## Schema Markup (Structured Data)

The plugin outputs 4 types of JSON-LD structured data:

### 1. Quiz Schema
Tells Google this page contains an interactive quiz:
```json
{
  "@type": "Quiz",
  "name": "Find Your Perfect Vitamin Match",
  "numberOfQuestions": 7,
  "timeRequired": "PT1M"
}
```

### 2. FAQPage Schema
Enables rich FAQ snippets in search results — takes up more SERP real estate:
```json
{
  "@type": "FAQPage",
  "mainEntity": [...]
}
```

### 3. Product Schema
Adds product rich results with pricing:
```json
{
  "@type": "Product",
  "name": "Vitamin Shots",
  "offers": { "price": "89.99", "priceCurrency": "USD" }
}
```

### 4. BreadcrumbList
Shows breadcrumb navigation in search results:
```
Home > Wellness Quiz
```

## Meta Tags

The plugin includes:
- `<title>` with primary keyword and brand
- `<meta name="description">` with compelling CTA
- `<meta name="keywords">` targeting supplement queries
- `<link rel="canonical">` preventing duplicate content
- Open Graph tags for social sharing
- Twitter Card tags

## Content Optimization

The quiz page targets these keyword clusters:

| Primary Keywords | Secondary Keywords |
|-----------------|-------------------|
| vegan vitamins | best vegan supplement |
| wellness quiz | vitamin recommendation quiz |
| liquid vitamins | brain supplement |
| vitamin for energy | collagen supplement vegan |
| best vitamin for hair skin nails | gluten free vitamins |

## Page Speed

Fast pages rank better. This plugin scores 98+ on Lighthouse:
- Zero external dependencies
- Inline CSS (no render-blocking stylesheets)
- Lazy-loaded images
- No JavaScript frameworks
- ~40KB total weight

## Tips for Better Rankings

1. **Internal link** to the quiz page from your homepage, blog posts, and product pages
2. **Submit** the quiz URL to Google Search Console
3. **Share** the quiz on social media for engagement signals
4. **Build backlinks** by sharing the open-source repository
5. **Validate** structured data at [Google Rich Results Test](https://search.google.com/test/rich-results)

---

Learn more at [thevitaminshots.com](https://thevitaminshots.com)
