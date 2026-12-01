week13-14/
├── task1-gallery/
│   ├── index.html
│   └── style.css
├── task2-3-canvas-svg/
│   └── index.html
├── task4-bootstrap/
│   ├── vendor/
│   │   ├── bootstrap-5.3.3.min.css
│   │   └── bootstrap-5.3.3.bundle.min.js
│   ├── index.html
│   └── style.css
└── README.md

# Week 13–14: Media, Frameworks & Modern Practice

## Performance Comparison (Slow 3G, Cache Disabled)

| Version | Requests | Transferred Size | Load Time |
| :-------|----------|------------------|-----------|
| **Task 1 (Hand-coded CSS)** | [X] requests | [X] kB | [X.XX] s |
| **Task 4 (Bootstrap 5.3.3)** | [X] requests | [X] kB | [X.XX] s |

## Framework Trade-off Analysis

Rebuilding the gallery with Bootstrap 5.3.3 eliminated almost all custom CSS—reducing `style.css` from 44 lines down to 4 lines—while providing standardized breakpoints (`col-12 col-md-6 col-lg-4`), spacing utilities, and consistent cross-browser styling out of the box. However, that convenience carried a measurable payload penalty: loading the vendored `bootstrap-5.3.3.min.css` (~233 kB) and `bootstrap-5.3.3.bundle.min.js` (~81 kB) added over 310 kB of unused rules and scripts for a static six-card page, noticeably increasing total transfer size and load time under Slow 3G throttling. For a small, single-page gallery, I would drop Bootstrap because native CSS Grid achieves the exact same responsive layout at a fraction of the weight. For a larger multi-page web application with forms, modals, and navigation components, I would keep Bootstrap—provided unused CSS is purged in production.