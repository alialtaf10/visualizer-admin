# SASH-VISUALIZER PLATFORM: SYSTEM MODULES & OPERATIONAL GUIDE

## Introduction
The Sash-Visualizer Platform is a multi-tenant SaaS application designed for window and door manufacturers and installers. This document outlines the core architecture, pre-existing modules, and the newly implemented advanced business and technical modules.

---

## 1. CORE PLATFORM MODULES (Pre-existing)

### A. Multi-Tenant Architecture
*   **Functionality**: Provides strict data isolation between different manufacturers (Tenants). 
*   **Operational Effect**: Every user belongs to a Tenant. Tenant Admins can only see their own products, users, and designs. Global products can be shared by the Super Admin across all tenants.
*   **Tutorial**:
    1. Super Admin creates a Tenant from the Admin Panel.
    2. Tenant receives a unique sub-environment with independent branding and settings.
    3. All data entries (Products, Users) are automatically scoped to that Tenant ID.

### B. User Management & RBAC
*   **Functionality**: Role-Based Access Control defining permissions for Super Admin, Tenant Admin, and Sales Staff.
*   **Operational Effect**: Ensures security by limiting access to sensitive pricing data or system configurations to authorized personnel only.
*   **Tutorial**:
    1. Navigate to "Team Members" in the sidebar.
    2. Invite or Create users with specific roles (Tenant Admin for management, User for quoting).

---

## 2. PRODUCT & VISUALIZER MODULES (Enhanced)

### A. Product Catalog & Engineering Registry
*   **Functionality**: A centralized database of doors, windows, and components.
*   **Operational Effect**: Stores the visual assets (images) and technical specifications (JSON config) required by the 3D visualizer.
*   **Impact on Pricing**: Each product has a `Base Price` which serves as the starting point for all quote calculations.
*   **Tutorial**:
    1. Go to "Products" -> "Add Product".
    2. Upload images (No size or type restrictions).
    3. Define "Engineering Data" in JSON format (e.g., standard sizes, default colors).

### B. Hardware & Attachment Registry
*   **Functionality**: Manages accessories like handles, hinges, and locks.
*   **Operational Effect**: Allows the visualizer to "attach" items to a door or window design.
*   **Tutorial**:
    1. Navigate to "Hardware Registry".
    2. Upload component PNGs and define their "Visualizer Logic" (X/Y offsets for placement).

---

## 3. ADVANCED BUSINESS MODULES (Newly Created)

### A. Pricing Matrix Engine
*   **Functionality**: Supports complex height-by-width grid pricing databases.
*   **Operational Effect**: Instead of a single price, the system looks up the exact cost based on dimensions (e.g., a 1200x1200mm window vs 1200x1300mm).
*   **Impact on Pricing**: Direct calculation of unit manufacturing costs based on precise physical scale.
*   **Tutorial**:
    1. Go to "Pricing Matrices".
    2. Add rows for specific width/height thresholds and assign the corresponding cost.

### B. Material & Finish Surcharges
*   **Functionality**: Handles markups for dual-color foils, paints, and timber stains.
*   **Impact on Pricing**: Applies either a flat fee (£) or a percentage (%) markup to the base product price.
*   **Tutorial**:
    1. In the "Pricing" panel, navigate to "Material Surcharges".
    2. Define a finish (e.g., "Anthracite Foil") and set a 15% markup.

### C. Extras & Sundries (Add-on) Module
*   **Functionality**: Manages non-geometric installation items like lintels, scaffolding, and labor.
*   **Impact on Pricing**: Adds line-items to the final quote based on design triggers.
*   **Tutorial**:
    1. Go to "Extras & Sundries".
    2. Register an item (e.g., "Structural Lintel").
    3. Set "Trigger Logic" (e.g., if window width > 1800mm, automatically suggest this item).

### D. Photo-Overlay & Render Management (The "Makeover" Engine)
*   **Functionality**: Maps window designs onto actual site photographs of the customer's house.
*   **Operational Effect**: Stores coordinates, perspective skew data, and rendered output paths.
*   **Tutorial**:
    1. Upload a house photo to a Design Draft.
    2. Use the perspective data fields to align the configured product over the original aperture.

### E. Professional Document Engine
*   **Functionality**: Generates branded Customer Quotes, Survey Sheets, and Manufacturer Orders.
*   **Operational Effect**: Converts technical design data into polished, professional PDF documents.
*   **Tutorial**:
    1. From any "Design Draft", click "Generate Document".
    2. Choose the type (Retail Quote for customer, Order for factory).
    3. Download the generated PDF from the "Documents" history.

### F. CRM Integrations & Webhooks
*   **Functionality**: Connects the visualizer to external CRMs like Business Pilot or Adminbase.
*   **Operational Effect**: Automatically pushes won quotes into the manufacturer's production software.
*   **Tutorial**:
    1. Go to "CRM Integrations".
    2. Add a service (e.g., "Business Pilot") and provide your API Key and Webhook URL.
    3. Configure field mapping to match your CRM's data structure.
