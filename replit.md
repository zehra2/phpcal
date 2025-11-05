# Multi-Calculator Portal

## Overview
A comprehensive calculator portal website inspired by calculator.net, featuring 40+ specialized calculators built with PHP, HTML, and CSS.

## Recent Changes
- **2025-11-05**: Initial project setup and security hardening
  - Created project structure with modular architecture
  - Implemented PHP backend with reusable templates
  - Added 10 fully functional calculators in MVP
  - Designed responsive UI inspired by calculator.net
  - Implemented XSS protection with input sanitization
  - Added server-side validation and error handling
  - Removed all dead links from navigation and search

## Project Architecture
- **Backend**: PHP 8.2 (vanilla, no frameworks)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Structure**:
  - `/includes/` - Reusable header, footer, and navigation templates
  - `/calculators/` - Individual calculator pages
  - `/css/` - Stylesheets
  - `/js/` - JavaScript for search and interactivity
  - `index.php` - Homepage with featured calculators

## Features
- Navigation menu with calculator categories
- Search functionality across all calculators
- 21 working calculators across 8 categories:
  
  **Financial (4)**
  - CD Interest Calculator
  - RV Loan Calculator
  - Dave Ramsey Investment Calculator
  - Markup Calculator
  
  **Construction (5)**
  - Concrete Calculator
  - Cubic Yard Calculator
  - Board Foot Calculator
  - Stair Calculator
  - Asphalt Calculator
  
  **Technology (2)**
  - Bottleneck Calculator
  - Voltage Drop Calculator
  
  **Business (4)**
  - Freelance Rate Calculator
  - Overtime Calculator
  - Calculadora de Horas (Spanish)
  - Cálculo da Hora (Portuguese)
  
  **Gaming (3)**
  - Palworld Breeding Calculator
  - Blox Fruits Calculator
  - Terminus Calculator
  
  **Academic (1)**
  - Calculator Bacalaureat
  
  **Math (1)**
  - RREF Calculator
  
  **Other (1)**
  - Map Calculator

- Mobile-responsive design
- Clean, professional layout
- XSS protection on all forms
- Server-side validation

## Next Phase
- Add remaining 20+ calculators from calculator.net
- Implement calculation history
- Add favorites/bookmarking
- Advanced search with autocomplete
