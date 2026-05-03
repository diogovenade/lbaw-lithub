# LitHub

LitHub is a Laravel web application for browsing, reviewing, and buying books. It was developed for the [Database and Web Applications Laboratory](https://sigarra.up.pt/feup/en/UCURR_GERAL.FICHA_UC_VIEW?pv_ocorrencia_id=541888) course project by group `lbaw24046`.

The application includes public catalogue browsing, full-text search, user accounts, wishlists, shopping carts, checkout with PayPal integration, order management, notifications, and an administration area for managing users, books, authors, categories, and orders.

## Main Features

- Authentication with registration, login, logout, profile editing, account deletion, and password recovery.
- Book catalogue with detailed book pages, cover images, authors, publishers, categories, discounts, languages, and binding information.
- Search for books and authors, including admin search flows for books, authors, users, and orders.
- User wishlist and cart workflows.
- Checkout flow with PayPal payment support.
- Reviews with create, update, and delete permissions.
- Order history and active order management.
- Notifications for user and administration actions.
- Admin dashboard for managing users, books, authors, categories, and orders.

## Run

Run the published Docker image:

```bash
docker run -d --name lbaw24046 -p 8001:80 gitlab.up.pt:5050/lbaw/lbaw2425/lbaw24046
```

Then open:

```text
http://localhost:8001
```

Stop and remove the container with:

```bash
docker stop lbaw24046
docker rm lbaw24046
```

## Project Structure

```text
app/Http/Controllers   Request handling and application workflows
app/Models             Eloquent models for users, books, orders, authors, and related data
app/Policies           Authorization rules
database/database.sql  Database schema, triggers, functions, indexes, and seed data
public/css             Application stylesheets
public/js              Browser-side JavaScript for dynamic interactions
resources/views        Blade templates
routes/web.php         Web routes
a7_openapi.yaml        Web resources OpenAPI specification
```

## Documentation

- `a7_openapi.yaml`: Web resources specification.
- `Validation/`: HTML, CSS, accessibility, and usability validation reports.
- `presentation/lbaw2446.mp4`: Project presentation video.
- `README_lbaw.md`: Base Laravel/LBAW development framework notes.

## Team

- Diogo Venade, up202207805@up.pt
- Gonçalo Remelhe, up202205318@up.pt
- Pedro Oliveira, up202206498@up.pt
- Vitor Bizarro, up202007888@up.pt