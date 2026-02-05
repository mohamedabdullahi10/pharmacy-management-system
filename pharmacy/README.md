# PharmaSys Pro - Advanced Pharmacy Management System

A high-end, professional Pharmacy Management System built for final-year university projects. Optimized for presentation, security, and real-world scalability.

## 🚀 Key Features

- **Advanced UI/UX**: Premium dashboard design using Bootstrap 5 and Chart.js.
- **Secure Backend**: PHP OOP architecture with PDO Prepared Statements and password hashing.
- **Intelligent Inventory**: Automated FIFO (First-In-First-Out) batch management with expiry tracking.
- **High-Performance POS**: AJAX-powered billing terminal for instant sales processing.
- **Comprehensive Reporting**: Multi-layer financial analysis including revenue trends and profit calculation.
- **Enterprise Security**: Role-Based Access Control (RBAC) and detailed System Audit Logs.

## 📁 System Architecture (OOP)

- **`config/`**: Centralized database using Singleton Pattern.
- **`classes/`**: Core business logic (User, Medicine, Sale, Report, AuditLog).
- **`includes/`**: Modularized UI layout system.
- **`ajax/`**: Asynchronous endpoints for a smooth UX.

## 🛠 Setup Instructions

1. **Move files**: Copy the project to `C:\xampp\htdocs\pharmacy`.
2. **Database**:
   - Create `pharmacy_db` in MySQL.
   - Import `database/pharmacy_db.sql`.
3. **Run**: Access at `http://localhost/pharmacy`.

## 🔑 Demo Credentials

- **Admin Account**: `admin@pharmacy.com`
- **Password**: `password123`

## 👨‍🏫 Project Defense Highlights

- **Normalization**: Database is normalized to 3NF.
- **Security**: Protection against SQL Injection, XSS, and unauthorized session access.
- **Scalability**: Decoupled OOP logic allows easy addition of features like multi-branch support.

---
© 2026 Developed by Senior Engineering Team for Academic Excellence.
