> **Inertia fork of the demo.** This branch is [filamentphp/demo](https://github.com/filamentphp/demo) `5.x` with the admin panel served by the Inertia React driver (`->react()`, `filament/inertia`) and no Livewire installed. The `app` panel (tenancy) is disabled in `bootstrap/providers.php`, since the Inertia driver does not support tenancy yet. Pages, relation managers and widgets extend the `Filament\Inertia\…` base classes (`Filament\Inertia\Resources\Pages\EditRecord`, `Filament\Inertia\Widgets\ChartWidget`, …). The upstream `/form` route (a local-only Livewire Builder harness) is removed. Filament packages come from a local checkout of the Inertia port (`/Users/wychoong/Project/filament/packages/*`) through a Composer path repository, so change that path to yours. The welcome page's `FeaturesOverview` widget is rendered by the demo's own components, `resources/js/filament/features-overview.tsx` (React) and `.vue` (Vue), built by `npm run build:components` and registered in `AdminPanelProvider`; switch the panel to `->vue()` to see the Vue one. The theme playground (`/playground/react` and `/playground/vue`, two more `->react()` / `->vue()` panels serving the same `ThemePlaygroundPage`) shows an employee's edit form and leave requests next to a customizer for the panel's colours, font and theming tokens, previewed live and kept in the session; it prints the PHP for the panel it builds. Components the front end does not support yet render a "not available in the React front end" placeholder.
>
> Setup: `composer install && composer setup && php artisan filament:assets && npm ci && npm run build`, then open the site (login is prefilled).

# Filament Demo

A full-featured demo app built with Filament. It covers a realistic spread of admin panel patterns across three modules, an e-commerce shop, a blog, and an HR suite, so you can see how Filament handles real-world use cases.

## Getting started

Clone and install:

```sh
git clone https://github.com/filamentphp/demo.git filament-demo && cd filament-demo
composer install
composer setup
```

Start the dev server:

```sh
php artisan serve
```

Then log in at the URL shown in the terminal:

- **Email:** admin@filamentphp.com
- **Password:** password

## What's in the box

### Shop

Products, orders, customers, brands, and categories: the kind of CRUD you'd find in any e-commerce admin. The shop module demonstrates:

- **Order wizard**: multi-step create form with inline customer creation
- **Repeaters**: line items on orders and expenses with reactive totals
- **Query builder filters**: advanced filtering with text, number, date, and boolean constraints
- **Column summarizers**: footer totals for prices and quantities
- **Table grouping**: group orders by status, customer, or date
- **Drag-and-drop reordering**: sortable brand list
- **Media uploads**: multiple product images via Spatie Media Library
- **Soft deletes**: restore and force-delete on orders and customers
- **Dashboard**: filterable stats, charts, and a latest orders widget

### Blog

Posts, authors, and categories with a focus on content management patterns:

- **Rich text editing**: WYSIWYG content editor with prose rendering on the view page
- **Sub-navigation**: tabbed navigation between View, Edit, and Comments on posts
- **Manage related records**: dedicated comments page without leaving the post context
- **Tags**: Spatie Tags integration on posts
- **Import and export actions**: CSV import on categories, export on authors
- **Column layouts**: split and stack layouts on the authors table
- **Simple resources**: authors and categories managed with modals, no separate pages

### HR

Employees, departments, projects, tasks, timesheets, leave requests, and expenses: a more complex module showing how Filament scales:

- **Tabbed forms**: Personal, Employment, and Documents tabs on employees
- **Builder blocks**: milestone, task group, and checkpoint blocks in the project plan
- **Conditional fields**: salary vs. hourly rate based on employment type
- **Inline editing**: change leave request status directly in the table
- **Status workflows**: expense approval, rejection, and reimbursement actions
- **Expense line items**: repeatable entries with table layout in the infolist
- **Key-value editor**: freeform metadata on employees
- **Checkbox lists**: multi-select skills grid
- **Dashboard**: headcount stats, leave overview, timesheet trends, and budget charts

## Patterns worth looking at

Here are some specific things to poke at if you're learning Filament:

| Pattern | Where to find it |
|---|---|
| Wizard form | Create a new order |
| Reactive calculations | Edit an expense's line items |
| Builder blocks | Edit a project's Plan tab |
| Action groups with custom actions | Any table row with "..." menu |
| Slide-over modals | Ship an order |
| Modal forms with actions | Send email to a customer |
| Infolist with repeatable entries | View an expense |
| Sub-navigation | View or edit any post |
| Conditional field visibility | Change employment type on an employee |
| Dashboard filters | Shop dashboard date range and customer type |
| Global search | Press Cmd+K anywhere |
| Keyboard shortcuts | Cmd+Shift+P to quick-publish a post |
| Navigation badges | Check sidebar counts on orders, leave requests, and expenses |
