/**
 * ERP LOYAL MANAGEMENT SYSTEM
 * Bootstrap Configuration
 * 
 * NOTE: Axios is NOT used in this project.
 * All AJAX requests use native Fetch API via App.Api in app.js
 */

// ============================================
// NO AXIOS - Using Native Fetch API
// ============================================

// CSRF Token for Fetch API - will be used in app.js
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    // Store token for use in app.js
    window.csrfToken = token.content;
} else {
    console.warn('CSRF token not found. Make sure meta tag exists.');
}

// ============================================
// GLOBAL CONFIGURATION
// ============================================

// Base URL for API calls
window.baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';

console.log('ERP Loyal Bootstrap loaded. (No Axios - using Fetch API)');