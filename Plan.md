i# FPV Shop Architecture & Implementation Plan

This plan outlines the design and implementation of a high-performance FPV shop using Laravel 13, Tailwind CSS 4, and real-time capabilities via Laravel Reverb.

## Objective
Build a robust, scalable e-commerce platform specifically tailored for FPV drone enthusiasts, focusing on performance (Octane) and real-time user experience (Reverb).

## Architecture & Design Guidelines

### 1. Technology Stack
- **Framework**: Laravel 13 (utilizing PHP 8.4 features)
- **Database**: PostgreSQL (with optimized indexing for search and filters)
- **Frontend**: Blade Components + Tailwind CSS 4
- **Performance**: Laravel Octane (FrankenPHP)
- **Real-time**: Laravel Reverb for live inventory and order updates
- **Testing**: Pest PHP 4

### 2. Core Design Principles
- **Action Classes**: Use single-purpose Action classes (e.g., `ProcessCheckoutAction`, `UpdateInventoryAction`) for business logic to keep controllers lean.
- **Form Requests**: All validation must be handled in dedicated Form Request classes.
- **Policies**: Secure all actions (CRUD) using Laravel Policies.
- **Blade Components**: Encapsulate UI elements (Product Cards, Cart Items, Buttons) for reusability.
- **Eager Loading**: Prevent N+1 queries by defaulting to eager loading for common relationships (Product -> Category/Brand).

### 3. Data Model (Schema)
- `brands`: name, slug, logo
- `categories`: name, slug, parent_id (for nesting)
- `products`: name, slug, description, price, stock_quantity, brand_id, category_id, specifications (JSONB for KV, Amps, etc.)
- `orders`: user_id, status, total_price, tracking_number
- `order_items`: order_id, product_id, quantity, price_at_purchase
- `carts`: user_id (optional for guests), session_id
- `cart_items`: cart_id, product_id, quantity

## Implementation Plan

### Phase 1: Foundation & Models
1. **Migrations**: Create tables for Brands, Categories, Products, Orders, and Carts.
2. **Models**: Define relationships (BelongsTo, HasMany, etc.) and use `casts()` for JSONB specifications.
3. **Factories & Seeders**: Create realistic FPV parts data (Motors, FCs, ESCs) for development.

### Phase 2: Catalog & Discovery
1. **Product Catalog**: Implement browsing with filtering by Brand and Category.
2. **Search**: Implement a performant search using PostgreSQL full-text search or Eloquent scopes.
3. **Product Details**: Create a rich detail page showing specifications and live stock status.

### Phase 3: Commerce Flow
1. **Cart Management**: Implement a persistent cart using a dedicated `Cart` model and service.
2. **Checkout Logic**:
    - `ProcessCheckoutAction` to handle order creation and stock deduction.
    - Implement a generic payment interface to allow for future Stripe/PayPal integration.
3. **Order History**: User dashboard to view past orders and tracking info.

### Phase 4: Real-time & Performance
1. **Live Stock Updates**: Use Reverb to broadcast `ProductStockUpdated` events when stock changes.
2. **Order Status**: Push real-time updates to the user's dashboard when an order is shipped.
3. **Octane Optimization**: Fine-tune application for Octane/FrankenPHP deployment.

## Design Guidelines (Tailwind 4)
- Follow the "FPV aesthetic": High-contrast, tech-focused, clean lines.
- Use Tailwind 4's new features for improved performance and simpler configuration.
- Ensure 100% responsiveness for field-use (mobile devices).

## Verification & Testing
- **Unit Tests**: Test core logic in Action classes and Model relationships.
- **Feature Tests**: 
    - Test the full checkout flow (Add to cart -> Checkout -> Order created).
    - Test real-time event broadcasting using `Event::fake()`.
- **Performance Tests**: Ensure catalog pages load in <100ms under load (Octane).

## Migration & Rollback Strategy
- Standard Laravel migrations will be used.
- For high-traffic updates (stock), use database transactions and row-level locking (`lockForUpdate`).
