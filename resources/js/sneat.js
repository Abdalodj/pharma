/**
 * Sneat Template - JavaScript Integration
 * Scripts principaux pour l'interface d'administration
 */

// Configuration Sneat
window.templateCustomizer = window.templateCustomizer || {};
window.config = {
  colors: {
    primary: '#696cff',
    secondary: '#8592a3',
    success: '#71dd37',
    info: '#03c3ec',
    warning: '#ffab00',
    danger: '#ff3e1d',
    dark: '#233446',
    black: '#000',
    white: '#fff',
    body: '#f4f5fb',
    headingColor: '#5a5676',
    axisColor: '#a1acb8',
    borderColor: '#eceef1'
  }
};

// Import des scripts Sneat essentiels (chargés via HTML dans layout)
// Ces scripts seront inclus directement dans le layout Blade
console.log('🎯 Sneat JavaScript config loaded');

// Configuration spécifique à la pharmacie
const PharmacyConfig = {
  alerts: {
    stockMinimum: 10,
    expirationDays: 30,
    criticalDays: 7
  },
  locale: 'fr-FR',
  currency: 'EUR',
  dateFormat: 'DD/MM/YYYY'
};

// Utilitaires pour la pharmacie
const PharmacyUtils = {
  formatPrice: function(price) {
    return new Intl.NumberFormat('fr-FR', {
      style: 'currency',
      currency: 'EUR'
    }).format(price);
  },
  
  formatDate: function(date) {
    return new Intl.DateTimeFormat('fr-FR').format(new Date(date));
  },
  
  getAlertClass: function(level) {
    const classes = {
      'critical': 'alert-danger',
      'warning': 'alert-warning',
      'info': 'alert-info',
      'success': 'alert-success'
    };
    return classes[level] || 'alert-secondary';
  },
  
  showToast: function(message, type = 'info') {
    // Utilise le système de toast de Sneat
    if (typeof window.Helpers !== 'undefined' && window.Helpers.showToast) {
      window.Helpers.showToast(message, type);
    } else {
      console.log(`${type.toUpperCase()}: ${message}`);
    }
  }
};

// Auto-initialisation quand le DOM est prêt
document.addEventListener('DOMContentLoaded', function() {
  console.log('🏥 Pharmacy Management System - Interface chargée');
  
  // Initialiser les tooltips Bootstrap si disponibles
  if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  }
  
  // Initialiser les popovers Bootstrap si disponibles
  if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
      return new bootstrap.Popover(popoverTriggerEl);
    });
  }
});

export { PharmacyConfig, PharmacyUtils };
