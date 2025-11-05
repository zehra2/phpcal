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
- 10 working calculators (MVP):
  - Map Calculator
  - Bottleneck Calculator
  - Concrete Calculator
  - Palworld Breeding Calculator
  - Cubic Yard Calculator
  - Board Foot Calculator
  - CD Interest Calculator
  - RV Loan Calculator
  - Stair Calculator
  - Freelance Rate Calculator
- Mobile-responsive design
- Clean, professional layout

## Next Phase
- Add remaining 30+ calculators
- Implement calculation history
- Add favorites/bookmarking
- Advanced search with autocomplete
