# Week 13 · Lesson 2 — Vendored Bootstrap & Alpine.js Evaluation

## Network Measurements (Slow 3G, Cache Disabled)

- **Original Week 10 Student List:** `[X KB]` transferred | `[Y.Ys]` load time
- **Vendored Week 13 Student List:** `[A KB]` transferred | `[B.Bs]` load time

## Was Bootstrap Worth It?

On Slow 3G with cache disabled, the original Week 10 page transferred `[X KB]` and finished in `[Y.Ys]`, whereas the vendored Week 13 page transferred `[A KB]` and loaded in `[B.Bs]`.

Vendoring Bootstrap and Alpine increased initial payload and transfer time over a throttled connection while adding local files to maintain. However, Bootstrap gave me a reliable `col-12 col-md-6 col-lg-4` card grid, accessible `alert alert-danger` components, and consistent `--bs-primary` theming with minimal custom CSS, while Alpine added instant client-side filtering via `x-model` and safe `x-text` rendering without full page reloads.

For my capstone, `[I would keep / I would drop]` Bootstrap because `[insert your concrete reason based on your numbers and project complexity]`.