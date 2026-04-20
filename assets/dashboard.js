(function () {
  var brandLink = document.querySelector('.brand[href]');
  if (brandLink) {
    brandLink.addEventListener('click', function (event) {
      // Force full navigation to dashboard home on normal click.
      if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
      }

      event.preventDefault();
      window.location.assign('dashboard.php');
    });
  }

  var THEME_STORAGE_KEY = 'caterflow-dashboard-theme';
  var body = document.body;

  if (!body) {
    return;
  }

  function getThemeToggleButton() {
    return document.getElementById('themeToggleBtn');
  }

  function setTheme(theme) {
    var resolvedTheme = theme === 'dark' ? 'dark' : 'light';
    var isDark = resolvedTheme === 'dark';
    var button = getThemeToggleButton();

    body.classList.toggle('theme-dark', isDark);
    body.classList.toggle('theme-light', !isDark);
    body.setAttribute('data-theme', resolvedTheme);

    if (button) {
      button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      button.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');

      var label = button.querySelector('[data-theme-label]');
      if (label) {
        label.textContent = isDark ? 'Light mode' : 'Dark mode';
      }
    }
  }

  function getSavedTheme() {
    try {
      return localStorage.getItem(THEME_STORAGE_KEY);
    } catch (e) {
      return null;
    }
  }

  function saveTheme(theme) {
    try {
      localStorage.setItem(THEME_STORAGE_KEY, theme);
    } catch (e) {
      // Ignore storage failures.
    }
  }

  function getPreferredTheme() {
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      return 'dark';
    }

    return 'light';
  }

  var savedTheme = getSavedTheme();
  var initialTheme = savedTheme === 'dark' || savedTheme === 'light'
    ? savedTheme
    : getPreferredTheme();

  setTheme(initialTheme);

  var toggleButton = getThemeToggleButton();
  if (toggleButton) {
    toggleButton.addEventListener('click', function () {
      var nextTheme = body.classList.contains('theme-dark') ? 'light' : 'dark';
      setTheme(nextTheme);
      saveTheme(nextTheme);
    });
  }
})();

(function () {
  var input = document.getElementById('adminQuickSearch');
  var results = document.getElementById('adminSearchResults');
  if (!input || !results) {
    return;
  }

  var navLinks = Array.prototype.slice.call(document.querySelectorAll('.side-nav a'));
  var featureItems = navLinks.map(function (link) {
    var labelNode = link.querySelector('.nav-label');
    var label = labelNode ? labelNode.textContent.trim() : link.textContent.trim();

    return {
      label: label,
      href: link.getAttribute('href') || '',
      search: label.toLowerCase()
    };
  }).filter(function (item) {
    return item.href !== '';
  });

  function hideResults() {
    results.hidden = true;
    results.innerHTML = '';
    input.setAttribute('aria-expanded', 'false');
  }

  function showResults() {
    results.hidden = false;
    input.setAttribute('aria-expanded', 'true');
  }

  function renderMatches(matches, query) {
    if (!query) {
      hideResults();
      return;
    }

    if (!matches.length) {
      results.innerHTML = '<div class="admin-search-empty">No matching section. Try bookings, payments, customers, reports.</div>';
      showResults();
      return;
    }

    var html = matches.slice(0, 6).map(function (item) {
      return '<button type="button" class="admin-search-item" data-href="' + item.href.replace(/"/g, '&quot;') + '">' +
        '<span class="admin-search-title">' + item.label + '</span>' +
        '<span class="admin-search-meta">Open section</span>' +
      '</button>';
    }).join('');

    results.innerHTML = html;
    showResults();
  }

  function findMatches(query) {
    var normalized = query.toLowerCase().trim();
    if (!normalized) return [];

    return featureItems
      .map(function (item) {
        var index = item.search.indexOf(normalized);
        return { item: item, index: index };
      })
      .filter(function (entry) {
        return entry.index !== -1;
      })
      .sort(function (a, b) {
        if (a.index !== b.index) return a.index - b.index;
        return a.item.label.localeCompare(b.item.label);
      })
      .map(function (entry) {
        return entry.item;
      });
  }

  function openFirstMatch(query) {
    var matches = findMatches(query);
    if (!matches.length) {
      return false;
    }

    window.location.href = matches[0].href;
    return true;
  }

  input.addEventListener('input', function () {
    var query = input.value || '';
    renderMatches(findMatches(query), query.trim());
  });

  input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      if (openFirstMatch(input.value || '')) {
        return;
      }
    }

    if (event.key === 'Escape') {
      hideResults();
      input.blur();
    }
  });

  results.addEventListener('click', function (event) {
    var button = event.target.closest('.admin-search-item[data-href]');
    if (!button) return;

    var href = button.getAttribute('data-href');
    if (href) {
      window.location.href = href;
    }
  });

  document.addEventListener('click', function (event) {
    if (event.target === input || results.contains(event.target)) {
      return;
    }
    hideResults();
  });

  document.addEventListener('keydown', function (event) {
    if ((event.ctrlKey || event.metaKey) && String(event.key).toLowerCase() === 'k') {
      event.preventDefault();
      input.focus();
      input.select();
      if (input.value.trim() !== '') {
        renderMatches(findMatches(input.value), input.value.trim());
      }
    }
  });
})();

(function () {
  var sidebar = document.getElementById('sidebarNav');
  var toggle = document.getElementById('sidebarToggle');
  var overlay = document.getElementById('sidebarOverlay');

  if (!sidebar || !toggle || !overlay) {
    return;
  }

  function closeSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
  }

  toggle.addEventListener('click', function () {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
  });

  overlay.addEventListener('click', closeSidebar);

  sidebar.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
      closeSidebar();
    });
  });
})();

(function () {
  var toggle = document.getElementById('notificationToggleBtn');
  var panel = document.getElementById('notificationPanel');

  if (!toggle || !panel) {
    return;
  }

  function closePanel() {
    panel.hidden = true;
    toggle.setAttribute('aria-expanded', 'false');
  }

  function openPanel() {
    panel.hidden = false;
    toggle.setAttribute('aria-expanded', 'true');
  }

  toggle.addEventListener('click', function (event) {
    event.stopPropagation();

    if (panel.hidden) {
      openPanel();
    } else {
      closePanel();
    }
  });

  panel.addEventListener('click', function (event) {
    event.stopPropagation();
  });

  document.addEventListener('click', function () {
    closePanel();
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closePanel();
    }
  });
})();

(function () {
  var openButtons = document.querySelectorAll('[data-open-profile-settings]');
  var closeBtn = document.getElementById('closeProfileSettingsBtn');
  var backdrop = document.getElementById('profileSettingsBackdrop');
  var modal = document.getElementById('adminProfileSettingsModal');
  var form = document.getElementById('adminProfileSettingsForm');

  if (!form) {
    return;
  }

  var hasModal = !!(closeBtn && backdrop && modal);

  var fullNameInput = document.getElementById('adminProfileFullName');
  var usernameInput = document.getElementById('adminProfileUsername');
  var currentPasswordInput = document.getElementById('adminCurrentPassword');
  var newPasswordInput = document.getElementById('adminNewPassword');
  var confirmPasswordInput = document.getElementById('adminConfirmPassword');
  var imageInput = document.getElementById('adminProfileImage');
  var dropzone = document.getElementById('adminProfileDropzone');
  var previewWrap = document.getElementById('adminProfilePreview');
  var previewImage = document.getElementById('adminProfilePreviewImage');

  var fullNameError = document.getElementById('adminFullNameError');
  var usernameError = document.getElementById('adminUsernameError');
  var passwordError = document.getElementById('adminPasswordError');
  var imageError = document.getElementById('adminProfileImageError');

  var allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
  var maxImageBytes = 3 * 1024 * 1024;
  var tempPreviewUrl = null;

  function setError(node, message) {
    if (!node) return;
    if (!message) {
      node.textContent = '';
      node.hidden = true;
      return;
    }

    node.textContent = message;
    node.hidden = false;
  }

  function clearErrors() {
    setError(fullNameError, '');
    setError(usernameError, '');
    setError(passwordError, '');
    setError(imageError, '');
  }

  function openModal() {
    if (!hasModal) {
      return;
    }

    backdrop.hidden = false;
    document.body.classList.add('modal-open');
    window.setTimeout(function () {
      if (usernameInput) {
        usernameInput.focus();
        usernameInput.select();
      }
    }, 10);
  }

  function closeModal() {
    if (!hasModal) {
      return;
    }

    backdrop.hidden = true;
    document.body.classList.remove('modal-open');
  }

  function validateUsername() {
    if (!usernameInput) {
      return true;
    }

    var value = String(usernameInput.value || '').trim().toLowerCase();
    usernameInput.value = value;
    if (!/^[a-z0-9][a-z0-9._-]{2,29}$/.test(value)) {
      setError(usernameError, 'Username must be 3-30 chars and can use letters, numbers, dot, underscore, and hyphen.');
      return false;
    }

    setError(usernameError, '');
    return true;
  }

  function validateFullName() {
    if (!fullNameInput) {
      return true;
    }

    var value = String(fullNameInput.value || '').trim().replace(/\s+/g, ' ');
    fullNameInput.value = value;

    if (value.length < 2 || value.length > 120) {
      setError(fullNameError, 'Full name must be between 2 and 120 characters.');
      return false;
    }

    setError(fullNameError, '');
    return true;
  }

  function validatePasswordFields() {
    var currentPassword = String(currentPasswordInput && currentPasswordInput.value || '');
    var newPassword = String(newPasswordInput && newPasswordInput.value || '');
    var confirmPassword = String(confirmPasswordInput && confirmPasswordInput.value || '');

    var hasPasswordIntent = currentPassword !== '' || newPassword !== '' || confirmPassword !== '';
    if (!hasPasswordIntent) {
      setError(passwordError, '');
      return true;
    }

    if (currentPassword === '' || newPassword === '' || confirmPassword === '') {
      setError(passwordError, 'Fill in current, new, and confirm password to change your password.');
      return false;
    }

    if (newPassword.length < 8) {
      setError(passwordError, 'New password must be at least 8 characters.');
      return false;
    }

    if (!(/[A-Za-z]/.test(newPassword) && /\d/.test(newPassword))) {
      setError(passwordError, 'New password must include at least one letter and one number.');
      return false;
    }

    if (newPassword !== confirmPassword) {
      setError(passwordError, 'New password and confirmation do not match.');
      return false;
    }

    setError(passwordError, '');
    return true;
  }

  function applyPreviewFile(file) {
    if (!previewWrap || !previewImage) {
      return;
    }

    if (tempPreviewUrl) {
      URL.revokeObjectURL(tempPreviewUrl);
      tempPreviewUrl = null;
    }

    if (!file) {
      return;
    }

    tempPreviewUrl = URL.createObjectURL(file);
    previewImage.src = tempPreviewUrl;
    previewImage.hidden = false;
    previewWrap.classList.add('has-image');
  }

  function applyImageFallback() {
    if (!previewWrap || !previewImage) {
      return;
    }

    previewImage.hidden = true;
    previewWrap.classList.remove('has-image');
  }

  function validateImageFile(file) {
    if (!file) {
      setError(imageError, '');
      return true;
    }

    if (allowedImageTypes.indexOf(file.type) === -1) {
      setError(imageError, 'Only JPG, PNG, WEBP, or GIF images are allowed.');
      return false;
    }

    if (file.size > maxImageBytes) {
      setError(imageError, 'Image must be 3MB or smaller.');
      return false;
    }

    setError(imageError, '');
    return true;
  }

  function assignDroppedFile(file) {
    if (!imageInput || !file) {
      return;
    }

    if (window.DataTransfer) {
      var transfer = new DataTransfer();
      transfer.items.add(file);
      imageInput.files = transfer.files;
    }
  }

  if (hasModal && openButtons.length) {
    openButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        clearErrors();
        openModal();
      });
    });
  }

  if (hasModal) {
    closeBtn.addEventListener('click', function () {
      closeModal();
    });

    backdrop.addEventListener('click', function (event) {
      if (event.target === backdrop) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !backdrop.hidden) {
        closeModal();
      }
    });
  }

  if (fullNameInput) {
    fullNameInput.addEventListener('blur', validateFullName);
  }

  if (usernameInput) {
    usernameInput.addEventListener('blur', validateUsername);
  }

  [currentPasswordInput, newPasswordInput, confirmPasswordInput].forEach(function (field) {
    if (!field) {
      return;
    }

    field.addEventListener('input', function () {
      validatePasswordFields();
    });
  });

  if (imageInput) {
    imageInput.addEventListener('change', function () {
      var file = imageInput.files && imageInput.files[0] ? imageInput.files[0] : null;
      if (!validateImageFile(file)) {
        imageInput.value = '';
        return;
      }
      applyPreviewFile(file);
    });
  }

  if (previewImage) {
    previewImage.addEventListener('error', function () {
      applyImageFallback();
    });
  }

  if (dropzone) {
    ['dragenter', 'dragover'].forEach(function (evt) {
      dropzone.addEventListener(evt, function (event) {
        event.preventDefault();
        event.stopPropagation();
        dropzone.classList.add('dragover');
      });
    });

    ['dragleave', 'drop'].forEach(function (evt) {
      dropzone.addEventListener(evt, function (event) {
        event.preventDefault();
        event.stopPropagation();
        dropzone.classList.remove('dragover');
      });
    });

    dropzone.addEventListener('drop', function (event) {
      var file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0]
        ? event.dataTransfer.files[0]
        : null;
      if (!file) {
        return;
      }

      if (!validateImageFile(file)) {
        return;
      }

      assignDroppedFile(file);
      applyPreviewFile(file);
    });
  }

  form.addEventListener('submit', function (event) {
    clearErrors();

    var fullNameValid = validateFullName();
    var usernameValid = validateUsername();
    var passwordValid = validatePasswordFields();
    var imageFile = imageInput && imageInput.files && imageInput.files[0] ? imageInput.files[0] : null;
    var imageValid = validateImageFile(imageFile);

    if (!fullNameValid || !usernameValid || !passwordValid || !imageValid) {
      event.preventDefault();
      return;
    }
  });
})();

(function () {
  function scrollChatStreamsToBottom() {
    document.querySelectorAll('[data-chat-stream]').forEach(function (stream) {
      stream.scrollTop = stream.scrollHeight;
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', scrollChatStreamsToBottom);
  } else {
    scrollChatStreamsToBottom();
  }

  // Run once more after paint to ensure dynamic content height is reflected.
  window.setTimeout(scrollChatStreamsToBottom, 50);
})();

(function () {
  function isSamePageAnchor(href) {
    return href && href.charAt(0) === '#';
  }

  function isHttpLink(url) {
    return url.protocol === 'http:' || url.protocol === 'https:';
  }

  // Provide instant visual response on link clicks.
  document.addEventListener('click', function (event) {
    var link = event.target.closest('a[href]');
    if (!link) return;
    if (link.target === '_blank' || link.hasAttribute('download')) return;

    var href = link.getAttribute('href');
    if (!href || isSamePageAnchor(href)) return;

    try {
      var url = new URL(href, window.location.href);
      if (!isHttpLink(url)) return;
      if (url.origin !== window.location.origin) return;
    } catch (e) {
      return;
    }

    link.classList.add('is-busy');
    document.body.classList.add('ui-loading');
  }, { capture: true });

  // Prevent duplicate submits and show processing state.
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var submitter = event.submitter || null;

      if (event.defaultPrevented) {
        return;
      }

      if (form.dataset.submitting === '1') {
        event.preventDefault();
        return;
      }

      if (!(submitter && submitter.formNoValidate) && !form.checkValidity()) {
        return;
      }

      form.dataset.submitting = '1';
      document.body.classList.add('ui-loading');

      form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
        var loadingLabel = button.getAttribute('data-loading-label') || form.getAttribute('data-loading-label') || 'Processing...';

        if (button.tagName === 'BUTTON') {
          button.dataset.originalText = button.textContent;
          button.textContent = loadingLabel;
        } else if (button.tagName === 'INPUT') {
          button.dataset.originalText = button.value;
          button.value = loadingLabel;
        }

        button.disabled = true;
        button.classList.add('is-busy');
      });
    });
  });
})();

(function () {
  var searchInput = document.getElementById('bookingTableSearch');
  var statusFilter = document.getElementById('bookingStatusFilter');

  if (!searchInput || !statusFilter) {
    return;
  }

  var table = searchInput.closest('.booking-management-compact');
  if (!table) {
    return;
  }

  var statusTabs = Array.prototype.slice.call(table.querySelectorAll('[data-booking-status-tab]'));

  var rows = table.querySelectorAll('tr[data-booking-row="1"]');
  if (!rows.length) {
    return;
  }

  var tbody = table.querySelector('.booking-management-table tbody');
  if (!tbody) {
    return;
  }

  var emptyRow = document.createElement('tr');
  emptyRow.className = 'booking-empty-row';
  emptyRow.hidden = true;
  emptyRow.innerHTML = '<td colspan="7"><span class="muted">No bookings match the current search/filter.</span></td>';
  tbody.appendChild(emptyRow);

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function applyFilters() {
    var query = normalize(searchInput.value);
    var selectedStatus = normalize(statusFilter.value);
    var isAllStatus = selectedStatus === '' || selectedStatus === 'all' || selectedStatus === 'all status' || selectedStatus === 'all-status';
    var visibleCount = 0;

    rows.forEach(function (row) {
      var rowStatus = normalize(row.getAttribute('data-booking-status'));
      var rowSearch = normalize(row.getAttribute('data-booking-search'));
      var matchesStatus = isAllStatus || rowStatus === selectedStatus;
      var matchesQuery = query === '' || rowSearch.indexOf(query) !== -1;
      var isVisible = matchesStatus && matchesQuery;

      row.hidden = !isVisible;
      if (isVisible) {
        visibleCount++;
      }
    });

    emptyRow.hidden = visibleCount !== 0;

    if (statusTabs.length) {
      statusTabs.forEach(function (tab) {
        var tabStatus = normalize(tab.getAttribute('data-booking-status-tab'));
        var isActive = (isAllStatus && tabStatus === '') || (!isAllStatus && tabStatus === selectedStatus);
        tab.classList.toggle('is-active', isActive);
        tab.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });
    }
  }

  if (statusTabs.length) {
    statusTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        statusFilter.value = tab.getAttribute('data-booking-status-tab') || '';
        applyFilters();
      });
    });
  }

  searchInput.addEventListener('input', applyFilters);
  statusFilter.addEventListener('change', applyFilters);
  applyFilters();
})();

(function () {
  var searchInput = document.getElementById('paymentTableSearch');
  var statusFilter = document.getElementById('paymentStatusFilter');
  var typeFilter = document.getElementById('paymentTypeFilter');

  if (!searchInput || !statusFilter || !typeFilter) {
    return;
  }

  var table = searchInput.closest('.payment-records-section');
  if (!table) {
    return;
  }

  var rows = table.querySelectorAll('tr[data-payment-row="1"]');
  if (!rows.length) {
    return;
  }

  var tbody = table.querySelector('.payment-management-table tbody');
  if (!tbody) {
    return;
  }

  var emptyRow = document.createElement('tr');
  emptyRow.className = 'payment-empty-row';
  emptyRow.hidden = true;
  emptyRow.innerHTML = '<td colspan="8"><span class="muted">No payment records match the current search/filter.</span></td>';
  tbody.appendChild(emptyRow);

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function matchesFilter(selectedValue, rowValue) {
    var normalizedSelected = normalize(selectedValue);
    if (normalizedSelected === '' || normalizedSelected === 'all') {
      return true;
    }

    return normalize(rowValue).indexOf(normalizedSelected) !== -1;
  }

  function applyFilters() {
    var query = normalize(searchInput.value);
    var selectedStatus = statusFilter.value;
    var selectedType = typeFilter.value;
    var visibleCount = 0;

    rows.forEach(function (row) {
      var rowStatus = row.getAttribute('data-payment-status') || '';
      var rowType = row.getAttribute('data-payment-type') || '';
      var rowSearch = normalize(row.getAttribute('data-payment-search'));
      var matchesStatus = matchesFilter(selectedStatus, rowStatus);
      var matchesType = matchesFilter(selectedType, rowType);
      var matchesQuery = query === '' || rowSearch.indexOf(query) !== -1;
      var isVisible = matchesStatus && matchesType && matchesQuery;

      row.hidden = !isVisible;
      if (isVisible) {
        visibleCount++;
      }
    });

    emptyRow.hidden = visibleCount !== 0;
  }

  searchInput.addEventListener('input', applyFilters);
  statusFilter.addEventListener('change', applyFilters);
  typeFilter.addEventListener('change', applyFilters);
  applyFilters();
})();

(function () {
  var searchInput = document.getElementById('staffAssignmentSearch');
  var staffFilter = document.getElementById('staffAssignmentStaffFilter');

  if (!searchInput || !staffFilter) {
    return;
  }

  var section = searchInput.closest('.staff-assignment-list');
  if (!section) {
    return;
  }

  var rows = section.querySelectorAll('tr[data-assignment-row="1"]');
  if (!rows.length) {
    return;
  }

  var tbody = section.querySelector('.staff-assignment-table tbody');
  if (!tbody) {
    return;
  }

  var emptyRow = document.createElement('tr');
  emptyRow.className = 'staff-assignment-empty-row';
  emptyRow.hidden = true;
  emptyRow.innerHTML = '<td colspan="5"><span class="muted">No assignments match the current search/filter.</span></td>';
  tbody.appendChild(emptyRow);

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function applyFilters() {
    var query = normalize(searchInput.value);
    var selectedStaff = normalize(staffFilter.value);
    var isAllStaff = selectedStaff === '' || selectedStaff === 'all';
    var visibleCount = 0;

    rows.forEach(function (row) {
      var rowStaff = normalize(row.getAttribute('data-assignment-staff'));
      var rowSearch = normalize(row.getAttribute('data-assignment-search'));
      var matchesStaff = isAllStaff || rowStaff === selectedStaff;
      var matchesQuery = query === '' || rowSearch.indexOf(query) !== -1;
      var isVisible = matchesStaff && matchesQuery;

      row.hidden = !isVisible;
      if (isVisible) {
        visibleCount++;
      }
    });

    emptyRow.hidden = visibleCount !== 0;
  }

  searchInput.addEventListener('input', applyFilters);
  staffFilter.addEventListener('change', applyFilters);
  applyFilters();
})();

(function () {
  var searchInput = document.getElementById('auditLogSearchInput');
  var roleFilter = document.getElementById('auditLogRoleFilter');

  if (!searchInput || !roleFilter) {
    return;
  }

  var section = searchInput.closest('.audit-logs-section');
  if (!section) {
    return;
  }

  var rows = section.querySelectorAll('tr[data-audit-row="1"]');
  if (!rows.length) {
    return;
  }

  var tbody = section.querySelector('.audit-logs-table tbody');
  if (!tbody) {
    return;
  }

  var emptyRow = document.createElement('tr');
  emptyRow.className = 'audit-logs-empty-row';
  emptyRow.hidden = true;
  emptyRow.innerHTML = '<td colspan="6"><span class="muted">No audit log records match the current search/filter.</span></td>';
  tbody.appendChild(emptyRow);

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function applyFilters() {
    var query = normalize(searchInput.value);
    var selectedRole = normalize(roleFilter.value);
    var isAllRoles = selectedRole === '' || selectedRole === 'all';
    var visibleCount = 0;

    rows.forEach(function (row) {
      var rowRole = normalize(row.getAttribute('data-audit-role'));
      var rowSearch = normalize(row.getAttribute('data-audit-search'));
      var matchesRole = isAllRoles || rowRole === selectedRole;
      var matchesQuery = query === '' || rowSearch.indexOf(query) !== -1;
      var isVisible = matchesRole && matchesQuery;

      row.hidden = !isVisible;
      if (isVisible) {
        visibleCount++;
      }
    });

    emptyRow.hidden = visibleCount !== 0;
  }

  searchInput.addEventListener('input', applyFilters);
  roleFilter.addEventListener('change', applyFilters);
  applyFilters();
})();

(function () {
  var dashboard = document.querySelector('[data-overview-dashboard="1"]');
  if (!dashboard) {
    return;
  }

  var searchInput = document.getElementById('overviewReminderSearchInput');
  var typeFilter = document.getElementById('overviewReminderTypeFilter');
  var statusFilter = document.getElementById('overviewReminderStatusFilter');
  var sortFilter = document.getElementById('overviewReminderSortFilter');
  var tableBody = document.getElementById('overviewReminderTableBody');
  var emptyState = document.getElementById('overviewReminderEmptyState');
  var detailPanel = document.getElementById('overviewReminderDetail');
  var detailTitle = document.getElementById('overviewReminderDetailTitle');
  var detailMessage = document.getElementById('overviewReminderDetailMessage');
  var detailType = document.getElementById('overviewReminderDetailType');
  var detailBooking = document.getElementById('overviewReminderDetailBooking');
  var detailTime = document.getElementById('overviewReminderDetailTime');

  if (!searchInput || !typeFilter || !statusFilter || !sortFilter || !tableBody || !emptyState) {
    return;
  }

  var rows = Array.prototype.slice.call(tableBody.querySelectorAll('[data-overview-reminder-row="1"]'));
  if (!rows.length) {
    return;
  }

  var activeRow = null;

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function parseTimestamp(value) {
    var parsed = parseInt(String(value || '0'), 10);
    return isFinite(parsed) ? parsed : 0;
  }

  function setActiveRow(row) {
    if (!row) {
      return;
    }

    if (activeRow) {
      activeRow.classList.remove('is-selected');
    }

    activeRow = row;
    activeRow.classList.add('is-selected');

    if (!detailPanel || !detailTitle || !detailMessage || !detailType || !detailBooking || !detailTime) {
      return;
    }

    detailTitle.textContent = row.getAttribute('data-title') || 'Reminder';
    detailMessage.textContent = row.getAttribute('data-message') || '';
    detailType.textContent = row.getAttribute('data-type-label') || 'System';
    detailBooking.textContent = row.getAttribute('data-booking') || 'General reminder';
    detailTime.textContent = row.getAttribute('data-time') || '';
    detailPanel.hidden = false;
  }

  function clearActiveRow() {
    if (activeRow) {
      activeRow.classList.remove('is-selected');
      activeRow = null;
    }

    if (detailPanel) {
      detailPanel.hidden = true;
    }
  }

  function applyReminderView() {
    var query = normalize(searchInput.value);
    var selectedType = normalize(typeFilter.value || 'all');
    var selectedStatus = normalize(statusFilter.value || 'all');
    var selectedSort = normalize(sortFilter.value || 'newest');

    var visibleRows = rows.filter(function (row) {
      var rowSearch = normalize(row.getAttribute('data-search'));
      var rowType = normalize(row.getAttribute('data-type'));
      var rowStatus = normalize(row.getAttribute('data-status'));

      var matchesSearch = query === '' || rowSearch.indexOf(query) !== -1;
      var matchesType = selectedType === 'all' || rowType === selectedType;
      var matchesStatus = selectedStatus === 'all' || rowStatus === selectedStatus;

      return matchesSearch && matchesType && matchesStatus;
    });

    visibleRows.sort(function (left, right) {
      var leftTimestamp = parseTimestamp(left.getAttribute('data-created-ts'));
      var rightTimestamp = parseTimestamp(right.getAttribute('data-created-ts'));

      if (selectedSort === 'oldest') {
        return leftTimestamp - rightTimestamp;
      }

      if (selectedSort === 'type-asc') {
        var leftType = normalize(left.getAttribute('data-type-label'));
        var rightType = normalize(right.getAttribute('data-type-label'));
        var typeCompare = leftType.localeCompare(rightType);
        if (typeCompare !== 0) {
          return typeCompare;
        }
      }

      return rightTimestamp - leftTimestamp;
    });

    rows.forEach(function (row) {
      row.hidden = true;
      row.classList.remove('is-selected');
    });

    visibleRows.forEach(function (row) {
      row.hidden = false;
      tableBody.appendChild(row);
    });

    emptyState.hidden = visibleRows.length !== 0;

    if (!activeRow || activeRow.hidden) {
      activeRow = null;
      if (visibleRows.length > 0) {
        setActiveRow(visibleRows[0]);
      } else {
        clearActiveRow();
      }
      return;
    }

    setActiveRow(activeRow);
  }

  function isActionElement(target) {
    return !!target.closest('button, a, input, select, textarea, label, form');
  }

  tableBody.addEventListener('click', function (event) {
    var row = event.target.closest('[data-overview-reminder-row="1"]');
    if (!row || isActionElement(event.target)) {
      return;
    }

    setActiveRow(row);
  });

  tableBody.addEventListener('keydown', function (event) {
    if (event.key !== 'Enter' && event.key !== ' ') {
      return;
    }

    var row = event.target.closest('[data-overview-reminder-row="1"]');
    if (!row) {
      return;
    }

    event.preventDefault();
    setActiveRow(row);
  });

  [searchInput, typeFilter, statusFilter, sortFilter].forEach(function (control) {
    var eventName = control === searchInput ? 'input' : 'change';
    control.addEventListener(eventName, applyReminderView);
  });

  applyReminderView();
})();

(function () {
  var dashboard = document.querySelector('[data-reporting-dashboard="1"]');
  if (!dashboard) {
    return;
  }

  var datasetNode = document.getElementById('reportingDataset');
  if (!datasetNode) {
    return;
  }

  var dateFromInput = document.getElementById('report2DateFrom');
  var dateToInput = document.getElementById('report2DateTo');
  var customerFilter = document.getElementById('report2CustomerFilter');
  var revenueTypeFilter = document.getElementById('report2RevenueTypeFilter');
  var exportCsvBtn = document.getElementById('report2ExportCsvBtn');
  var exportPdfBtn = document.getElementById('report2ExportPdfBtn');

  var bookingsValue = document.getElementById('report2KpiBookingsValue');
  var latestRevenueValue = document.getElementById('report2KpiLatestRevenueValue');
  var trackedRevenueValue = document.getElementById('report2KpiTrackedRevenueValue');
  var topCustomerValue = document.getElementById('report2KpiTopCustomerValue');

  var bookingsTrend = document.getElementById('report2KpiBookingsTrend');
  var latestRevenueTrend = document.getElementById('report2KpiLatestRevenueTrend');
  var trackedRevenueTrend = document.getElementById('report2KpiTrackedRevenueTrend');
  var topCustomerTrend = document.getElementById('report2KpiTopCustomerTrend');

  var linePath = document.getElementById('report2RevenueLinePath');
  var areaPath = document.getElementById('report2RevenueAreaPath');
  var pointGroup = document.getElementById('report2RevenuePoints');
  var lineLabels = document.getElementById('report2RevenueLineLabels');
  var weekBars = document.getElementById('report2WeekBars');
  var donutSvg = document.getElementById('report2DonutSvg');
  var donutCenterText = document.getElementById('report2DonutCenterText');
  var donutLegend = document.getElementById('report2DonutLegend');

  var customerTableBody = document.getElementById('report2CustomerTableBody');
  var customerEmptyState = document.getElementById('report2CustomerEmptyState');

  if (!dateFromInput || !dateToInput || !customerFilter || !revenueTypeFilter || !bookingsValue || !latestRevenueValue || !trackedRevenueValue || !topCustomerValue || !bookingsTrend || !latestRevenueTrend || !trackedRevenueTrend || !topCustomerTrend || !linePath || !areaPath || !pointGroup || !lineLabels || !weekBars || !donutSvg || !donutCenterText || !donutLegend || !customerTableBody || !customerEmptyState || !exportCsvBtn || !exportPdfBtn) {
    return;
  }

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function escapeHtml(value) {
    return String(value || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function parseDate(value, endOfDay) {
    var normalized = String(value || '').trim();
    if (normalized === '') {
      return null;
    }

    var withTime = normalized.indexOf(' ') !== -1
      ? normalized.replace(' ', 'T')
      : normalized + 'T00:00:00';

    var date = new Date(withTime);
    if (!isFinite(date.getTime())) {
      return null;
    }

    if (endOfDay) {
      date.setHours(23, 59, 59, 999);
    }

    return date;
  }

  function monthKey(date) {
    if (!date || !isFinite(date.getTime())) {
      return '';
    }

    var month = String(date.getMonth() + 1);
    if (month.length === 1) {
      month = '0' + month;
    }

    return String(date.getFullYear()) + '-' + month;
  }

  function previousMonthKey(key) {
    var parts = String(key || '').split('-');
    if (parts.length !== 2) {
      return monthKey(new Date(Date.now() - 31 * 24 * 60 * 60 * 1000));
    }

    var year = parseInt(parts[0], 10);
    var month = parseInt(parts[1], 10);
    if (!isFinite(year) || !isFinite(month)) {
      return monthKey(new Date(Date.now() - 31 * 24 * 60 * 60 * 1000));
    }

    var date = new Date(year, month - 2, 1);
    return monthKey(date);
  }

  function formatMoney(value) {
    var amount = isFinite(value) ? value : 0;
    return '$' + amount.toLocaleString(undefined, {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  }

  function applyTrend(node, currentValue, previousValue, suffix) {
    var className = 'trend-flat';
    var text = 'No change ' + suffix;

    if (currentValue <= 0 && previousValue <= 0) {
      className = 'trend-flat';
      text = 'No change ' + suffix;
    } else if (previousValue <= 0) {
      className = 'trend-up';
      text = '+100.0% ' + suffix;
    } else {
      var delta = ((currentValue - previousValue) / previousValue) * 100;
      if (delta > 0.05) {
        className = 'trend-up';
        text = '+' + delta.toFixed(1) + '% ' + suffix;
      } else if (delta < -0.05) {
        className = 'trend-down';
        text = delta.toFixed(1) + '% ' + suffix;
      } else {
        className = 'trend-flat';
        text = 'No change ' + suffix;
      }
    }

    node.classList.remove('trend-up', 'trend-down', 'trend-flat');
    node.classList.add(className);
    node.textContent = text;
  }

  var parsedData = { bookings: [], payments: [] };
  try {
    parsedData = JSON.parse(datasetNode.textContent || '{}');
  } catch (error) {
    parsedData = { bookings: [], payments: [] };
  }

  var bookings = Array.isArray(parsedData.bookings) ? parsedData.bookings.map(function (item) {
    var date = parseDate(item.date, false);
    return {
      date: date,
      timestamp: date ? date.getTime() : 0,
      monthKey: date ? monthKey(date) : '',
      customer: String(item.customer || 'Customer').trim() || 'Customer',
      amount: parseFloat(String(item.amount || '0')) || 0,
      status: normalize(item.status),
    };
  }).filter(function (item) {
    return item.timestamp > 0;
  }) : [];

  var payments = Array.isArray(parsedData.payments) ? parsedData.payments.map(function (item) {
    var date = parseDate(item.date, false);
    return {
      date: date,
      timestamp: date ? date.getTime() : 0,
      monthKey: date ? monthKey(date) : '',
      customer: String(item.customer || 'Customer').trim() || 'Customer',
      amount: parseFloat(String(item.amount || '0')) || 0,
      status: normalize(item.status),
      paymentType: normalize(item.payment_type || 'deposit'),
    };
  }).filter(function (item) {
    return item.timestamp > 0;
  }) : [];

  var lastComputed = null;

  function getFilteredData() {
    var fromDate = parseDate(dateFromInput.value, false);
    var toDate = parseDate(dateToInput.value, true);
    var selectedCustomer = normalize(customerFilter.value);
    var selectedRevenueType = normalize(revenueTypeFilter.value);

    var fromTs = fromDate ? fromDate.getTime() : null;
    var toTs = toDate ? toDate.getTime() : null;

    var filteredBookings = bookings.filter(function (item) {
      if (fromTs !== null && item.timestamp < fromTs) {
        return false;
      }

      if (toTs !== null && item.timestamp > toTs) {
        return false;
      }

      if (selectedCustomer !== 'all' && normalize(item.customer) !== selectedCustomer) {
        return false;
      }

      return true;
    });

    var filteredPayments = payments.filter(function (item) {
      if (item.status !== 'paid') {
        return false;
      }

      if (fromTs !== null && item.timestamp < fromTs) {
        return false;
      }

      if (toTs !== null && item.timestamp > toTs) {
        return false;
      }

      if (selectedCustomer !== 'all' && normalize(item.customer) !== selectedCustomer) {
        return false;
      }

      if (selectedRevenueType !== 'all' && item.paymentType !== selectedRevenueType) {
        return false;
      }

      return true;
    });

    return {
      bookings: filteredBookings,
      payments: filteredPayments,
    };
  }

  function buildMonthSeries(filteredPayments) {
    var latestDate = filteredPayments.length
      ? new Date(Math.max.apply(null, filteredPayments.map(function (item) { return item.timestamp; })))
      : new Date();

    var months = [];
    for (var i = 5; i >= 0; i--) {
      var date = new Date(latestDate.getFullYear(), latestDate.getMonth() - i, 1);
      var key = monthKey(date);
      months.push({ key: key, label: date.toLocaleString(undefined, { month: 'short' }), value: 0 });
    }

    var monthIndex = {};
    months.forEach(function (item, index) {
      monthIndex[item.key] = index;
    });

    filteredPayments.forEach(function (payment) {
      if (monthIndex.hasOwnProperty(payment.monthKey)) {
        months[monthIndex[payment.monthKey]].value += payment.amount;
      }
    });

    return months;
  }

  function renderLineChart(monthSeries) {
    var width = 640;
    var height = 240;
    var paddingLeft = 20;
    var paddingRight = 20;
    var paddingTop = 16;
    var paddingBottom = 28;
    var chartWidth = width - paddingLeft - paddingRight;
    var chartHeight = height - paddingTop - paddingBottom;
    var maxValue = Math.max.apply(null, monthSeries.map(function (item) { return item.value; }).concat([1]));

    var points = monthSeries.map(function (item, index) {
      var ratio = maxValue > 0 ? (item.value / maxValue) : 0;
      var x = paddingLeft + (chartWidth * index / Math.max(monthSeries.length - 1, 1));
      var y = paddingTop + ((1 - ratio) * chartHeight);
      return {
        x: x,
        y: y,
        label: item.label,
        value: item.value,
      };
    });

    var lineD = '';
    points.forEach(function (point, index) {
      lineD += (index === 0 ? 'M' : 'L') + point.x.toFixed(2) + ' ' + point.y.toFixed(2) + ' ';
    });

    var areaD = '';
    if (points.length > 0) {
      areaD = 'M' + points[0].x.toFixed(2) + ' ' + (height - paddingBottom).toFixed(2) + ' ';
      points.forEach(function (point) {
        areaD += 'L' + point.x.toFixed(2) + ' ' + point.y.toFixed(2) + ' ';
      });
      areaD += 'L' + points[points.length - 1].x.toFixed(2) + ' ' + (height - paddingBottom).toFixed(2) + ' Z';
    }

    linePath.setAttribute('d', lineD.trim());
    areaPath.setAttribute('d', areaD.trim());

    pointGroup.innerHTML = points.map(function (point) {
      return '<circle class="report2-line-point" cx="' + point.x.toFixed(2) + '" cy="' + point.y.toFixed(2) + '" r="4">' +
        '<title>' + escapeHtml(point.label + ': ' + formatMoney(point.value)) + '</title>' +
      '</circle>';
    }).join('');

    lineLabels.innerHTML = monthSeries.map(function (item) {
      return '<span>' + escapeHtml(item.label) + '</span>';
    }).join('');
  }

  function renderWeekBars(filteredBookings) {
    var dayLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    var counts = [0, 0, 0, 0, 0, 0, 0];

    filteredBookings.forEach(function (item) {
      var day = item.date.getDay();
      counts[day] += 1;
    });

    var maxCount = Math.max.apply(null, counts.concat([1]));

    weekBars.innerHTML = dayLabels.map(function (label, index) {
      var value = counts[index];
      var barHeight = Math.round((value / maxCount) * 100);
      if (barHeight > 0 && barHeight < 10) {
        barHeight = 10;
      }

      return '<div class="report2-week-bar-item">' +
        '<div class="report2-week-bar-track" title="' + escapeHtml(label + ': ' + value + ' bookings') + '">' +
          '<span class="report2-week-bar" style="--bar-height: ' + barHeight + '%"></span>' +
        '</div>' +
        '<span class="report2-week-label">' + escapeHtml(label) + '</span>' +
        '<span class="report2-week-value">' + value + '</span>' +
      '</div>';
    }).join('');
  }

  function renderDonut(filteredPayments) {
    var totals = {
      deposit: 0,
      partial: 0,
      full: 0,
    };

    filteredPayments.forEach(function (item) {
      if (!totals.hasOwnProperty(item.paymentType)) {
        return;
      }

      totals[item.paymentType] += item.amount;
    });

    var entries = [
      { key: 'deposit', label: 'Deposit', color: '#4b74f0', value: totals.deposit },
      { key: 'partial', label: 'Partial', color: '#27a06e', value: totals.partial },
      { key: 'full', label: 'Full', color: '#f2a94b', value: totals.full },
    ];

    var total = entries.reduce(function (sum, entry) {
      return sum + entry.value;
    }, 0);

    var radius = 60;
    var circumference = 2 * Math.PI * radius;
    var offset = 0;

    var circles = '<circle class="report2-donut-track" cx="90" cy="90" r="60"></circle>';

    if (total > 0) {
      entries.forEach(function (entry) {
        if (entry.value <= 0) {
          return;
        }

        var dash = (entry.value / total) * circumference;
        circles += '<circle class="report2-donut-segment" cx="90" cy="90" r="60" stroke="' + entry.color + '" stroke-dasharray="' + dash.toFixed(3) + ' ' + (circumference - dash).toFixed(3) + '" stroke-dashoffset="' + (-offset).toFixed(3) + '"></circle>';
        offset += dash;
      });
    }

    donutSvg.innerHTML = circles;
    donutCenterText.textContent = formatMoney(total);

    if (total <= 0) {
      donutLegend.innerHTML = '<div class="report2-donut-legend-item"><span>No paid revenue in the selected filter.</span></div>';
      return;
    }

    donutLegend.innerHTML = entries.map(function (entry) {
      var percent = total > 0 ? ((entry.value / total) * 100) : 0;
      return '<div class="report2-donut-legend-item">' +
        '<span class="report2-donut-legend-left"><span class="report2-donut-dot" style="background:' + entry.color + '"></span>' + escapeHtml(entry.label) + '</span>' +
        '<span>' + formatMoney(entry.value) + ' (' + percent.toFixed(1) + '%)</span>' +
      '</div>';
    }).join('');
  }

  function renderCustomerTable(filteredBookings, filteredPayments) {
    var customerMap = {};

    filteredBookings.forEach(function (item) {
      if (!customerMap[item.customer]) {
        customerMap[item.customer] = { customer: item.customer, bookings: 0, revenue: 0 };
      }
      customerMap[item.customer].bookings += 1;
    });

    filteredPayments.forEach(function (item) {
      if (!customerMap[item.customer]) {
        customerMap[item.customer] = { customer: item.customer, bookings: 0, revenue: 0 };
      }
      customerMap[item.customer].revenue += item.amount;
    });

    var rows = Object.keys(customerMap).map(function (customerName) {
      return customerMap[customerName];
    }).sort(function (left, right) {
      if (right.bookings !== left.bookings) {
        return right.bookings - left.bookings;
      }
      return right.revenue - left.revenue;
    });

    customerEmptyState.hidden = rows.length !== 0;

    if (!rows.length) {
      customerTableBody.innerHTML = '';
      return rows;
    }

    var totalBookings = filteredBookings.length;
    customerTableBody.innerHTML = rows.slice(0, 8).map(function (row) {
      var share = totalBookings > 0 ? (row.bookings / totalBookings) * 100 : 0;
      return '<tr>' +
        '<td>' + escapeHtml(row.customer) + '</td>' +
        '<td>' + row.bookings + '</td>' +
        '<td>' + formatMoney(row.revenue) + '</td>' +
        '<td>' + share.toFixed(1) + '%</td>' +
      '</tr>';
    }).join('');

    return rows;
  }

  function exportCsv(data) {
    function csvEscape(value) {
      var text = String(value == null ? '' : value);
      if (text.indexOf(',') !== -1 || text.indexOf('"') !== -1 || text.indexOf('\n') !== -1) {
        return '"' + text.replace(/"/g, '""') + '"';
      }
      return text;
    }

    var lines = [];
    lines.push(['Metric', 'Value']);
    lines.push(['Total Bookings', data.kpis.totalBookings]);
    lines.push(['Latest Month Revenue', data.kpis.latestMonthRevenue.toFixed(2)]);
    lines.push(['Tracked Revenue', data.kpis.trackedRevenue.toFixed(2)]);
    lines.push(['Top Customer', data.kpis.topCustomer]);
    lines.push([]);
    lines.push(['Customer', 'Bookings', 'Revenue', 'Share']);

    data.customerRows.forEach(function (row) {
      lines.push([
        row.customer,
        row.bookings,
        row.revenue.toFixed(2),
        data.kpis.totalBookings > 0 ? ((row.bookings / data.kpis.totalBookings) * 100).toFixed(1) + '%' : '0.0%'
      ]);
    });

    var csv = lines.map(function (line) {
      return line.map(csvEscape).join(',');
    }).join('\r\n');

    var blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    var url = URL.createObjectURL(blob);
    var link = document.createElement('a');
    link.href = url;
    link.download = 'reporting-dashboard-export.csv';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  }

  function renderReportingDashboard() {
    var filtered = getFilteredData();
    var filteredBookings = filtered.bookings;
    var filteredPayments = filtered.payments;

    var monthSeries = buildMonthSeries(filteredPayments);
    var latestMonth = monthSeries.length ? monthSeries[monthSeries.length - 1].key : monthKey(new Date());
    var previousMonth = previousMonthKey(latestMonth);

    var monthTotals = {};
    monthSeries.forEach(function (item) {
      monthTotals[item.key] = item.value;
    });

    var totalBookings = filteredBookings.length;
    var latestMonthRevenue = monthTotals[latestMonth] || 0;
    var previousMonthRevenue = monthTotals[previousMonth] || 0;

    var trackedRevenue = filteredPayments.reduce(function (sum, item) {
      return sum + item.amount;
    }, 0);

    var bookingMonthTotals = {};
    filteredBookings.forEach(function (item) {
      if (!bookingMonthTotals[item.monthKey]) {
        bookingMonthTotals[item.monthKey] = 0;
      }
      bookingMonthTotals[item.monthKey] += 1;
    });

    var bookingsCurrent = bookingMonthTotals[latestMonth] || 0;
    var bookingsPrevious = bookingMonthTotals[previousMonth] || 0;

    var customers = renderCustomerTable(filteredBookings, filteredPayments);
    var topCustomer = customers.length ? customers[0].customer : 'N/A';

    var topCustomerCurrent = 0;
    var topCustomerPrevious = 0;
    if (topCustomer !== 'N/A') {
      filteredBookings.forEach(function (item) {
        if (item.customer !== topCustomer) {
          return;
        }

        if (item.monthKey === latestMonth) {
          topCustomerCurrent += 1;
        } else if (item.monthKey === previousMonth) {
          topCustomerPrevious += 1;
        }
      });
    }

    var latestTimestamp = filteredPayments.length
      ? Math.max.apply(null, filteredPayments.map(function (item) { return item.timestamp; }))
      : Date.now();
    var ninetyDays = 90 * 24 * 60 * 60 * 1000;
    var recentStart = latestTimestamp - ninetyDays;
    var previousStart = latestTimestamp - (2 * ninetyDays);

    var trackedRecent = 0;
    var trackedPrevious = 0;

    filteredPayments.forEach(function (item) {
      if (item.timestamp >= recentStart) {
        trackedRecent += item.amount;
      } else if (item.timestamp >= previousStart && item.timestamp < recentStart) {
        trackedPrevious += item.amount;
      }
    });

    bookingsValue.textContent = totalBookings.toLocaleString();
    latestRevenueValue.textContent = formatMoney(latestMonthRevenue);
    trackedRevenueValue.textContent = formatMoney(trackedRevenue);
    topCustomerValue.textContent = topCustomer;

    applyTrend(bookingsTrend, bookingsCurrent, bookingsPrevious, 'this month');
    applyTrend(latestRevenueTrend, latestMonthRevenue, previousMonthRevenue, 'this month');
    applyTrend(trackedRevenueTrend, trackedRecent, trackedPrevious, 'last 90 days');
    applyTrend(topCustomerTrend, topCustomerCurrent, topCustomerPrevious, 'for top customer');

    renderLineChart(monthSeries);
    renderWeekBars(filteredBookings);
    renderDonut(filteredPayments);

    lastComputed = {
      kpis: {
        totalBookings: totalBookings,
        latestMonthRevenue: latestMonthRevenue,
        trackedRevenue: trackedRevenue,
        topCustomer: topCustomer,
      },
      customerRows: customers,
    };
  }

  [dateFromInput, dateToInput, customerFilter, revenueTypeFilter].forEach(function (control) {
    control.addEventListener('change', renderReportingDashboard);
  });

  exportCsvBtn.addEventListener('click', function () {
    if (!lastComputed) {
      return;
    }
    exportCsv(lastComputed);
  });

  exportPdfBtn.addEventListener('click', function () {
    window.print();
  });

  renderReportingDashboard();
})();

(function () {
  var dashboard = document.querySelector('[data-feedback-dashboard="1"]');
  if (!dashboard) {
    return;
  }

  var searchInput = document.getElementById('feedbackSearchInput');
  var ratingFilter = document.getElementById('feedbackRatingFilter');
  var sortSelect = document.getElementById('feedbackSortSelect');
  var dateFromInput = document.getElementById('feedbackDateFrom');
  var dateToInput = document.getElementById('feedbackDateTo');
  var groupList = document.getElementById('feedbackGroupList');
  var emptyState = document.getElementById('feedbackDashboardEmptyState');
  var pagination = document.getElementById('feedbackPagination');
  var prevBtn = document.getElementById('feedbackPrevPageBtn');
  var nextBtn = document.getElementById('feedbackNextPageBtn');
  var pageInfo = document.getElementById('feedbackPageInfo');

  if (!searchInput || !ratingFilter || !sortSelect || !dateFromInput || !dateToInput || !groupList || !emptyState || !pagination || !prevBtn || !nextBtn || !pageInfo) {
    return;
  }

  var pageSize = 8;
  var currentPage = 1;
  var totalPages = 1;

  var groupNodes = Array.prototype.slice.call(groupList.querySelectorAll('[data-feedback-group="1"]'));
  if (!groupNodes.length) {
    pagination.hidden = true;
    emptyState.hidden = false;
    pageInfo.textContent = 'Showing 0-0 of 0 entries';
    return;
  }

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function parseTimestamp(value) {
    var timestamp = Date.parse(String(value || ''));
    return isFinite(timestamp) ? timestamp : 0;
  }

  function parseDateInput(value, isEndOfDay) {
    var normalized = String(value || '').trim();
    if (normalized === '') {
      return null;
    }

    var date = new Date(normalized + 'T00:00:00');
    if (!isFinite(date.getTime())) {
      return null;
    }

    if (isEndOfDay) {
      date.setHours(23, 59, 59, 999);
    }

    return date.getTime();
  }

  function formatRating(value) {
    var parsed = parseFloat(String(value || '0'));
    if (!isFinite(parsed)) {
      return '0.0/5';
    }
    return parsed.toFixed(1) + '/5';
  }

  var groups = groupNodes.map(function (node) {
    var toggle = node.querySelector('[data-feedback-group-toggle="1"]');
    var body = node.querySelector('[data-feedback-group-body="1"]');
    var countNode = node.querySelector('[data-feedback-group-count="1"]');
    var ratingNode = node.querySelector('[data-feedback-group-rating="1"]');

    var entries = Array.prototype.slice.call(node.querySelectorAll('[data-feedback-entry="1"]')).map(function (entryNode) {
      return {
        element: entryNode,
        rating: parseInt(String(entryNode.getAttribute('data-rating') || '0'), 10) || 0,
        createdAt: parseTimestamp(entryNode.getAttribute('data-created-at')),
        search: normalize(entryNode.getAttribute('data-search')),
      };
    });

    var group = {
      element: node,
      toggle: toggle,
      body: body,
      countNode: countNode,
      ratingNode: ratingNode,
      customerName: normalize(node.getAttribute('data-customer-name')),
      entries: entries,
      filteredEntries: [],
      collapsed: false,
      visibleCount: entries.length,
      visibleAverage: 0,
      visibleLatest: 0,
    };

    if (toggle && body) {
      toggle.addEventListener('click', function () {
        group.collapsed = !group.collapsed;
        body.hidden = group.collapsed;
        toggle.setAttribute('aria-expanded', group.collapsed ? 'false' : 'true');
        node.classList.toggle('is-collapsed', group.collapsed);
      });
    }

    return group;
  });

  function compareEntries(left, right, selectedSort) {
    if (selectedSort === 'date-asc') {
      if (left.entry.createdAt !== right.entry.createdAt) {
        return left.entry.createdAt - right.entry.createdAt;
      }
      return left.entry.rating - right.entry.rating;
    }

    if (selectedSort === 'rating-desc') {
      if (right.entry.rating !== left.entry.rating) {
        return right.entry.rating - left.entry.rating;
      }
      return right.entry.createdAt - left.entry.createdAt;
    }

    if (selectedSort === 'rating-asc') {
      if (left.entry.rating !== right.entry.rating) {
        return left.entry.rating - right.entry.rating;
      }
      return right.entry.createdAt - left.entry.createdAt;
    }

    if (right.entry.createdAt !== left.entry.createdAt) {
      return right.entry.createdAt - left.entry.createdAt;
    }

    return right.entry.rating - left.entry.rating;
  }

  function applyFeedbackView() {
    var query = normalize(searchInput.value);
    var selectedRatingRaw = normalize(ratingFilter.value || 'all');
    var selectedRating = selectedRatingRaw === 'all' ? 0 : (parseInt(selectedRatingRaw, 10) || 0);
    var selectedSort = normalize(sortSelect.value || 'date-desc');
    var fromTimestamp = parseDateInput(dateFromInput.value, false);
    var toTimestamp = parseDateInput(dateToInput.value, true);

    var visibleEntries = [];

    groups.forEach(function (group) {
      var groupVisibleEntries = [];
      var visibleRatingsSum = 0;
      var latestCreated = 0;

      group.entries.forEach(function (entry) {
        var matchesSearch = query === ''
          || group.customerName.indexOf(query) !== -1
          || entry.search.indexOf(query) !== -1;
        var matchesRating = selectedRating === 0 || entry.rating === selectedRating;
        var matchesFrom = fromTimestamp === null || entry.createdAt >= fromTimestamp;
        var matchesTo = toTimestamp === null || entry.createdAt <= toTimestamp;
        var isVisible = matchesSearch && matchesRating && matchesFrom && matchesTo;

        entry.element.hidden = !isVisible;
        if (!isVisible) {
          return;
        }

        groupVisibleEntries.push(entry);
        entry.element.hidden = true;
        visibleRatingsSum += entry.rating;
        if (entry.createdAt > latestCreated) {
          latestCreated = entry.createdAt;
        }
      });

      group.visibleCount = groupVisibleEntries.length;
      group.visibleLatest = latestCreated;
      group.visibleAverage = group.visibleCount > 0 ? (visibleRatingsSum / group.visibleCount) : 0;
      group.filteredEntries = groupVisibleEntries;
      group.element.hidden = true;

      if (group.countNode) {
        group.countNode.textContent = String(group.visibleCount);
      }

      if (group.ratingNode) {
        group.ratingNode.textContent = formatRating(group.visibleAverage);
      }

      group.filteredEntries.forEach(function (entry) {
        visibleEntries.push({
          group: group,
          entry: entry,
        });
      });
    });

    visibleEntries.sort(function (left, right) {
      return compareEntries(left, right, selectedSort);
    });

    totalPages = Math.max(1, Math.ceil(visibleEntries.length / pageSize));
    if (currentPage > totalPages) {
      currentPage = totalPages;
    }

    var startIndex = (currentPage - 1) * pageSize;
    var endIndex = startIndex + pageSize;
    var pageEntries = visibleEntries.slice(startIndex, endIndex);
    var groupsInPage = [];

    pageEntries.forEach(function (item) {
      var group = item.group;
      if (groupsInPage.indexOf(group) === -1) {
        groupsInPage.push(group);
      }

      item.entry.element.hidden = false;
    });

    groupsInPage.forEach(function (group) {
      groupList.appendChild(group.element);
      group.element.hidden = false;
      if (group.body) {
        group.body.hidden = group.collapsed;
      }
    });

    emptyState.hidden = visibleEntries.length !== 0;
    pagination.hidden = visibleEntries.length === 0;

    var showingFrom = visibleEntries.length === 0 ? 0 : (startIndex + 1);
    var showingTo = visibleEntries.length === 0 ? 0 : Math.min(endIndex, visibleEntries.length);
    pageInfo.textContent = 'Showing ' + showingFrom + '-' + showingTo + ' of ' + visibleEntries.length + ' entries';
    prevBtn.disabled = currentPage <= 1;
    nextBtn.disabled = currentPage >= totalPages;
  }

  [searchInput, ratingFilter, sortSelect, dateFromInput, dateToInput].forEach(function (control) {
    var eventName = control === searchInput ? 'input' : 'change';
    control.addEventListener(eventName, function () {
      currentPage = 1;
      applyFeedbackView();
    });
  });

  prevBtn.addEventListener('click', function () {
    if (currentPage <= 1) {
      return;
    }
    currentPage -= 1;
    applyFeedbackView();
  });

  nextBtn.addEventListener('click', function () {
    if (currentPage >= totalPages) {
      return;
    }

    currentPage += 1;
    applyFeedbackView();
  });

  applyFeedbackView();
})();

(function () {
  var dashboard = document.querySelector('[data-staff-issues-dashboard="1"]');
  if (!dashboard) {
    return;
  }

  var searchInput = document.getElementById('staffIssuesSearchInput');
  var statusFilter = document.getElementById('staffIssuesStatusFilter');
  var dateSort = document.getElementById('staffIssuesDateSort');
  var tableBody = document.getElementById('staffIssuesTableBody');
  var emptyRow = document.getElementById('staffIssuesEmptyRow');

  var modalBackdrop = document.getElementById('staffIssueModalBackdrop');
  var closeBtn = document.getElementById('staffIssueModalCloseBtn');
  var cancelBtn = document.getElementById('staffIssueModalCancelBtn');
  var resolveForm = document.getElementById('staffIssueResolveForm');
  var resolveIssueIdInput = document.getElementById('staffIssueResolveIssueId');

  var modalBooking = document.getElementById('staffIssueModalBooking');
  var modalStatus = document.getElementById('staffIssueModalStatus');
  var modalStaff = document.getElementById('staffIssueModalStaff');
  var modalCustomer = document.getElementById('staffIssueModalCustomer');
  var modalCreated = document.getElementById('staffIssueModalCreated');
  var modalResolvedAt = document.getElementById('staffIssueModalResolvedAt');
  var modalResolvedBy = document.getElementById('staffIssueModalResolvedBy');
  var modalDetails = document.getElementById('staffIssueModalDetails');
  var modalTitle = document.getElementById('staffIssueModalTitle');

  if (!searchInput || !statusFilter || !dateSort || !tableBody || !emptyRow || !modalBackdrop || !closeBtn || !cancelBtn || !resolveForm || !resolveIssueIdInput || !modalBooking || !modalStatus || !modalStaff || !modalCustomer || !modalCreated || !modalResolvedAt || !modalResolvedBy || !modalDetails || !modalTitle) {
    return;
  }

  var rows = Array.prototype.slice.call(tableBody.querySelectorAll('[data-staff-issue-row="1"]'));

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function parseDate(value) {
    var timestamp = Date.parse(String(value || ''));
    return isFinite(timestamp) ? timestamp : 0;
  }

  function getStatusLabel(status) {
    return status === 'resolved' ? 'Resolved' : 'Open';
  }

  function closeModal() {
    modalBackdrop.hidden = true;
    document.body.classList.remove('modal-open');
  }

  function openModalWithRow(row, preferredAction) {
    var status = normalize(row.getAttribute('data-status')) === 'resolved' ? 'resolved' : 'open';
    var issueId = String(row.getAttribute('data-issue-id') || '0');

    modalTitle.textContent = preferredAction === 'resolve' && status === 'open'
      ? 'Resolve Staff Issue'
      : 'Staff Issue Details';
    modalBooking.textContent = '#' + String(row.getAttribute('data-booking-id') || '0');
    modalStatus.textContent = getStatusLabel(status);
    modalStatus.className = 'staff-issue-status status-' + status;
    modalStaff.textContent = String(row.getAttribute('data-staff-name') || '-');
    modalCustomer.textContent = String(row.getAttribute('data-customer-name') || '-');
    modalCreated.textContent = String(row.getAttribute('data-created-readable') || '-');
    modalResolvedAt.textContent = String(row.getAttribute('data-resolved-readable') || '-');
    modalResolvedBy.textContent = String(row.getAttribute('data-resolved-by') || '-');
    modalDetails.textContent = String(row.getAttribute('data-issue-details') || '-');

    if (status === 'open') {
      resolveIssueIdInput.value = issueId;
      resolveForm.hidden = false;
    } else {
      resolveIssueIdInput.value = '0';
      resolveForm.hidden = true;
    }

    modalBackdrop.hidden = false;
    document.body.classList.add('modal-open');
  }

  function applyFilters() {
    var query = normalize(searchInput.value);
    var selectedStatus = normalize(statusFilter.value || 'all');
    var selectedSort = normalize(dateSort.value || 'newest');

    var visibleRows = rows.filter(function (row) {
      var rowSearch = normalize(row.getAttribute('data-search'));
      var rowStatus = normalize(row.getAttribute('data-status'));

      var searchMatches = query === '' || rowSearch.indexOf(query) !== -1;
      var statusMatches = selectedStatus === 'all' || rowStatus === selectedStatus;

      return searchMatches && statusMatches;
    });

    visibleRows.sort(function (a, b) {
      var aDate = parseDate(a.getAttribute('data-created-at'));
      var bDate = parseDate(b.getAttribute('data-created-at'));

      if (selectedSort === 'oldest') {
        return aDate - bDate;
      }

      return bDate - aDate;
    });

    rows.forEach(function (row) {
      row.hidden = true;
    });

    visibleRows.forEach(function (row) {
      row.hidden = false;
      tableBody.appendChild(row);
    });

    emptyRow.hidden = visibleRows.length !== 0;
    if (!emptyRow.hidden) {
      tableBody.appendChild(emptyRow);
    }
  }

  searchInput.addEventListener('input', applyFilters);
  statusFilter.addEventListener('change', applyFilters);
  dateSort.addEventListener('change', applyFilters);

  tableBody.addEventListener('click', function (event) {
    var button = event.target.closest('[data-open-staff-issue-modal]');
    if (!button) {
      return;
    }

    var row = button.closest('[data-staff-issue-row="1"]');
    if (!row) {
      return;
    }

    var action = normalize(button.getAttribute('data-open-staff-issue-modal'));
    openModalWithRow(row, action);
  });

  closeBtn.addEventListener('click', closeModal);
  cancelBtn.addEventListener('click', closeModal);

  modalBackdrop.addEventListener('click', function (event) {
    if (event.target === modalBackdrop) {
      closeModal();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !modalBackdrop.hidden) {
      closeModal();
    }
  });

  applyFilters();
})();

(function () {
  var reviewForms = document.querySelectorAll('.custom-package-review-form');
  if (!reviewForms.length) {
    return;
  }

  function setDecision(form, decision) {
    var decisionInput = form.querySelector('[data-review-decision-input]');
    var reasonInput = form.querySelector('[data-reject-reason-input]');
    var approvedPriceInput = form.querySelector('[data-approved-price-input]');
    var value = decision === 'rejected' ? 'rejected' : 'approved';

    if (decisionInput) {
      decisionInput.value = value;
    }

    if (reasonInput) {
      reasonInput.required = value === 'rejected';
      if (value !== 'rejected') {
        reasonInput.setCustomValidity('');
      }
    }

    if (approvedPriceInput) {
      approvedPriceInput.required = value === 'approved';
      if (value !== 'approved') {
        approvedPriceInput.setCustomValidity('');
      }
    }
  }

  reviewForms.forEach(function (form) {
    setDecision(form, 'approved');

    function resetSubmittingState() {
      delete form.dataset.submitting;
      form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
        if (button.tagName === 'BUTTON' && button.dataset.originalText) {
          button.textContent = button.dataset.originalText;
        } else if (button.tagName === 'INPUT' && button.dataset.originalText) {
          button.value = button.dataset.originalText;
        }
        button.disabled = false;
        button.classList.remove('is-busy');
      });
      document.body.classList.remove('ui-loading');
    }

    form.querySelectorAll('[data-review-decision]').forEach(function (button) {
      button.addEventListener('click', function () {
        setDecision(form, String(button.getAttribute('data-review-decision') || 'approved'));
      });
    });

    form.addEventListener('submit', function (event) {
      var submitter = event.submitter;
      if (submitter && submitter.hasAttribute('data-review-decision')) {
        setDecision(form, String(submitter.getAttribute('data-review-decision') || 'approved'));
      }

      var decisionInput = form.querySelector('[data-review-decision-input]');
      var reasonInput = form.querySelector('[data-reject-reason-input]');
      var approvedPriceInput = form.querySelector('[data-approved-price-input]');
      var decision = decisionInput ? String(decisionInput.value || '').toLowerCase().trim() : 'approved';

      if (approvedPriceInput) {
        if (decision === 'approved') {
          var approvedPrice = parseFloat(String(approvedPriceInput.value || '').trim());
          if (!isFinite(approvedPrice) || approvedPrice <= 0) {
            event.preventDefault();
            resetSubmittingState();
            approvedPriceInput.setCustomValidity('Please provide an approved price greater than 0.');
            approvedPriceInput.reportValidity();
            return;
          }
        }

        approvedPriceInput.setCustomValidity('');
      }

      if (!reasonInput) {
        return;
      }

      if (decision === 'rejected') {
        var reason = String(reasonInput.value || '').trim();
        if (reason.length < 5) {
          event.preventDefault();
          resetSubmittingState();
          reasonInput.setCustomValidity('Please provide at least 5 characters for rejection reason.');
          reasonInput.reportValidity();
          return;
        }
      }

      reasonInput.setCustomValidity('');
    });
  });
})();

(function () {
  var form = document.querySelector('form[data-custom-package-form="1"]');
  if (!form) {
    return;
  }

  var locationInput = form.querySelector('[data-custom-location-input]');
  var locateBtn = form.querySelector('[data-custom-location-btn]');
  var statusNode = form.querySelector('[data-custom-location-status]');
  var latitudeInput = form.querySelector('[data-custom-location-lat]');
  var longitudeInput = form.querySelector('[data-custom-location-lng]');
  var accuracyInput = form.querySelector('[data-custom-location-accuracy]');

  if (!locationInput || !locateBtn || !statusNode || !latitudeInput || !longitudeInput || !accuracyInput) {
    return;
  }

  var defaultButtonText = locateBtn.textContent || 'Use Current Location';

  function setStatus(message, tone) {
    statusNode.textContent = String(message || '');
    statusNode.classList.remove('is-success', 'is-error');

    if (tone === 'success') {
      statusNode.classList.add('is-success');
    } else if (tone === 'error') {
      statusNode.classList.add('is-error');
    }
  }

  function setButtonBusy(isBusy) {
    locateBtn.disabled = !!isBusy;
    locateBtn.classList.toggle('is-locating', !!isBusy);
    locateBtn.textContent = isBusy ? 'Locating...' : defaultButtonText;
  }

  function setCoordinateFields(latitude, longitude, accuracy) {
    latitudeInput.value = latitude != null ? String(latitude) : '';
    longitudeInput.value = longitude != null ? String(longitude) : '';
    accuracyInput.value = accuracy != null ? String(accuracy) : '';
  }

  function formatCoordinate(value) {
    return Number(value).toFixed(6);
  }

  function normalizeAddress(value) {
    return String(value || '').replace(/\s+/g, ' ').trim();
  }

  async function reverseGeocode(latitude, longitude) {
    var url = 'https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(String(latitude)) + '&lon=' + encodeURIComponent(String(longitude)) + '&zoom=18&addressdetails=1';
    var response = await fetch(url, {
      method: 'GET',
      headers: {
        'Accept': 'application/json'
      }
    });

    if (!response.ok) {
      throw new Error('Reverse geocoding unavailable');
    }

    var payload = await response.json();
    var address = normalizeAddress(payload && payload.display_name ? payload.display_name : '');
    return address;
  }

  function handleGeolocationError(error) {
    var code = error && typeof error.code === 'number' ? error.code : 0;
    if (code === 1) {
      setStatus('Location permission was denied. Enable it and try again.', 'error');
      return;
    }

    if (code === 2) {
      setStatus('Location is currently unavailable. Please check your signal and retry.', 'error');
      return;
    }

    if (code === 3) {
      setStatus('Location request timed out. Please try again.', 'error');
      return;
    }

    setStatus('Unable to get your location right now.', 'error');
  }

  locateBtn.addEventListener('click', function () {
    if (!navigator.geolocation) {
      setStatus('Geolocation is not supported on this browser/device.', 'error');
      return;
    }

    if (!window.isSecureContext) {
      setStatus('Location works only on secure origins (HTTPS or localhost).', 'error');
      return;
    }

    setButtonBusy(true);
    setStatus('Requesting precise location...', '');

    navigator.geolocation.getCurrentPosition(function (position) {
      var latitude = position && position.coords ? position.coords.latitude : null;
      var longitude = position && position.coords ? position.coords.longitude : null;
      var accuracy = position && position.coords ? position.coords.accuracy : null;

      if (!isFinite(latitude) || !isFinite(longitude)) {
        setButtonBusy(false);
        setStatus('Coordinates could not be resolved. Try again.', 'error');
        return;
      }

      setCoordinateFields(
        formatCoordinate(latitude),
        formatCoordinate(longitude),
        isFinite(accuracy) ? String(Math.max(1, Math.round(accuracy))) : ''
      );

      setStatus('Resolving address...', '');

      reverseGeocode(latitude, longitude).then(function (address) {
        if (address !== '') {
          locationInput.value = address;
        } else {
          locationInput.value = formatCoordinate(latitude) + ', ' + formatCoordinate(longitude);
        }

        var accuracyText = isFinite(accuracy) ? (' Accuracy +/- ' + Math.max(1, Math.round(accuracy)) + 'm.') : '';
        setStatus('Location captured successfully.' + accuracyText, 'success');
      }).catch(function () {
        locationInput.value = formatCoordinate(latitude) + ', ' + formatCoordinate(longitude);
        setStatus('Coordinates captured. Address lookup unavailable right now.', 'success');
      }).finally(function () {
        setButtonBusy(false);
      });
    }, function (error) {
      setButtonBusy(false);
      handleGeolocationError(error);
    }, {
      enableHighAccuracy: true,
      timeout: 15000,
      maximumAge: 0
    });
  });
})();

(function () {
  var backdrop = document.getElementById('inventoryEditBackdrop');
  var form = document.getElementById('inventoryEditForm');
  var closeBtn = document.getElementById('inventoryEditCloseBtn');
  var cancelBtn = document.getElementById('inventoryEditCancelBtn');

  function setFieldValue(id, value) {
    var field = document.getElementById(id);
    if (!field) {
      return;
    }
    field.value = value;
  }

  function openModal(button) {
    if (!backdrop || !form || !button) {
      return;
    }

    setFieldValue('inventoryEditItemId', String(button.getAttribute('data-item-id') || '0'));
    setFieldValue('inventoryEditItemName', String(button.getAttribute('data-item-name') || ''));
    setFieldValue('inventoryEditCategory', String(button.getAttribute('data-category') || ''));
    setFieldValue('inventoryEditQuantity', String(button.getAttribute('data-quantity') || '0'));
    setFieldValue('inventoryEditUnit', String(button.getAttribute('data-unit') || 'pcs'));
    setFieldValue('inventoryEditThreshold', String(button.getAttribute('data-threshold') || '0'));

    backdrop.hidden = false;
    document.body.classList.add('modal-open');

    window.setTimeout(function () {
      var firstInput = document.getElementById('inventoryEditItemName');
      if (firstInput) {
        firstInput.focus();
        firstInput.select();
      }
    }, 10);
  }

  function closeModal() {
    if (!backdrop) {
      return;
    }
    backdrop.hidden = true;
    document.body.classList.remove('modal-open');
  }

  if (backdrop && form) {
    document.addEventListener('click', function (event) {
      var button = event.target.closest('[data-open-inventory-edit="1"]');
      if (!button) {
        return;
      }

      openModal(button);
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', closeModal);
    }

    if (cancelBtn) {
      cancelBtn.addEventListener('click', closeModal);
    }

    backdrop.addEventListener('click', function (event) {
      if (event.target === backdrop) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !backdrop.hidden) {
        closeModal();
      }
    });
  }

  var searchInput = document.getElementById('inventorySearchInput');
  var statusFilter = document.getElementById('inventoryStatusFilter');
  var sortSelect = document.getElementById('inventorySortSelect');
  var tbody = document.getElementById('inventoryListBody');
  var emptyRow = document.getElementById('inventoryListEmptyRow');
  var rows = Array.prototype.slice.call(document.querySelectorAll('tr[data-inventory-row="1"]'));

  if (!searchInput || !statusFilter || !sortSelect || !tbody || !rows.length) {
    return;
  }

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function normalizeStatus(value) {
    var normalized = normalize(value).replace(/[_\s]+/g, '-');
    if (normalized === 'instock' || normalized === 'in-stock' || normalized === 'in--stock') {
      return 'in-stock';
    }
    if (normalized === 'low-stock') {
      return 'low';
    }
    if (normalized === '') {
      return 'all';
    }
    return normalized;
  }

  function readNumeric(row, attrName) {
    var parsed = parseFloat(String(row.getAttribute(attrName) || '0'));
    return isFinite(parsed) ? parsed : 0;
  }

  function compareByName(a, b) {
    var nameA = normalize(a.getAttribute('data-item-name'));
    var nameB = normalize(b.getAttribute('data-item-name'));
    return nameA.localeCompare(nameB);
  }

  function applyTableView() {
    var query = normalize(searchInput.value);
    var selectedStatus = normalizeStatus(statusFilter.value || 'all');
    var selectedSort = normalize(sortSelect.value || 'name-asc');

    if (['name-asc', 'stock-desc', 'stock-asc', 'threshold-asc', 'threshold-desc'].indexOf(selectedSort) === -1) {
      selectedSort = 'name-asc';
    }

    var visibleRows = rows.filter(function (row) {
      var rowName = normalize(row.getAttribute('data-item-name'));
      var rowCategory = normalize(row.getAttribute('data-category'));
      var rowUnit = normalize(row.getAttribute('data-unit'));
      var rowStatus = normalizeStatus(row.getAttribute('data-status'));
      var rowStatusLabel = rowStatus === 'low' ? 'low stock' : 'in stock';
      var rowMatchesQuery = query === ''
        || rowName.indexOf(query) !== -1
        || rowCategory.indexOf(query) !== -1
        || rowUnit.indexOf(query) !== -1
        || rowStatusLabel.indexOf(query) !== -1;
      var rowMatchesStatus = selectedStatus === 'all' || rowStatus === selectedStatus;
      return rowMatchesQuery && rowMatchesStatus;
    });

    visibleRows.sort(function (a, b) {
      if (selectedSort === 'stock-desc') {
        var stockDesc = readNumeric(b, 'data-stock') - readNumeric(a, 'data-stock');
        return stockDesc !== 0 ? stockDesc : compareByName(a, b);
      }

      if (selectedSort === 'stock-asc') {
        var stockAsc = readNumeric(a, 'data-stock') - readNumeric(b, 'data-stock');
        return stockAsc !== 0 ? stockAsc : compareByName(a, b);
      }

      if (selectedSort === 'threshold-asc') {
        var thresholdAsc = readNumeric(a, 'data-threshold') - readNumeric(b, 'data-threshold');
        return thresholdAsc !== 0 ? thresholdAsc : compareByName(a, b);
      }

      if (selectedSort === 'threshold-desc') {
        var thresholdDesc = readNumeric(b, 'data-threshold') - readNumeric(a, 'data-threshold');
        return thresholdDesc !== 0 ? thresholdDesc : compareByName(a, b);
      }

      return compareByName(a, b);
    });

    rows.forEach(function (row) {
      row.hidden = true;
    });

    visibleRows.forEach(function (row) {
      row.hidden = false;
      tbody.appendChild(row);
    });

    if (emptyRow) {
      emptyRow.hidden = visibleRows.length !== 0;
      tbody.appendChild(emptyRow);
    }
  }

  searchInput.addEventListener('input', applyTableView);
  statusFilter.addEventListener('change', applyTableView);
  sortSelect.addEventListener('change', applyTableView);
  applyTableView();
})();

(function () {
  var searchInput = document.getElementById('inquiryThreadSearch');
  var statusFilter = document.getElementById('inquiryThreadStatusFilter');
  var threadList = document.getElementById('inquiryThreadList');

  if (!searchInput || !statusFilter || !threadList) {
    return;
  }

  var threadCards = Array.prototype.slice.call(threadList.querySelectorAll('[data-inquiry-thread="1"]'));
  var emptyState = document.getElementById('inquiryThreadsEmptyState');

  if (!threadCards.length) {
    return;
  }

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function applyThreadFilters() {
    var query = normalize(searchInput.value);
    var selectedStatus = normalize(statusFilter.value || 'all');
    var visibleCount = 0;

    threadCards.forEach(function (card) {
      var status = normalize(card.getAttribute('data-thread-status'));
      var searchText = normalize(card.getAttribute('data-thread-search'));
      var statusMatch = selectedStatus === 'all' || status === selectedStatus;
      var queryMatch = query === '' || searchText.indexOf(query) !== -1;
      var show = statusMatch && queryMatch;

      card.hidden = !show;
      if (show) {
        visibleCount++;
      }
    });

    if (emptyState) {
      emptyState.hidden = visibleCount !== 0;
    }
  }

  searchInput.addEventListener('input', applyThreadFilters);
  statusFilter.addEventListener('change', applyThreadFilters);
  applyThreadFilters();
})();

(function () {
  var searchInput = document.getElementById('customerInquirySearch');
  var statusFilter = document.getElementById('customerInquiryStatusFilter');

  if (!searchInput || !statusFilter) {
    return;
  }

  var historyStream = document.getElementById('customerInquiryHistoryStream');
  if (!historyStream) {
    return;
  }

  var entries = Array.prototype.slice.call(historyStream.querySelectorAll('[data-customer-inquiry-entry="1"]'));
  var emptyState = document.getElementById('customerInquiryHistoryEmpty');

  if (!entries.length) {
    return;
  }

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function applyInquiryFilters() {
    var query = normalize(searchInput.value);
    var selectedStatus = normalize(statusFilter.value || 'all');
    var visibleCount = 0;

    entries.forEach(function (entry) {
      var entryStatus = normalize(entry.getAttribute('data-customer-inquiry-status'));
      var entrySearch = normalize(entry.getAttribute('data-customer-inquiry-search'));
      var matchesStatus = selectedStatus === 'all' || entryStatus === selectedStatus;
      var matchesQuery = query === '' || entrySearch.indexOf(query) !== -1;
      var visible = matchesStatus && matchesQuery;

      entry.hidden = !visible;
      if (visible) {
        visibleCount++;
      }
    });

    if (emptyState) {
      emptyState.hidden = visibleCount !== 0;
    }
  }

  searchInput.addEventListener('input', applyInquiryFilters);
  statusFilter.addEventListener('change', applyInquiryFilters);
  applyInquiryFilters();
})();

(function () {
  var backdrop = document.getElementById('customerConfirmBackdrop');
  var messageNode = document.getElementById('customerConfirmMessage');
  var proceedButton = document.getElementById('customerConfirmProceedBtn');
  var cancelButton = document.getElementById('customerConfirmCancelBtn');
  var dismissButton = document.getElementById('customerConfirmDismissBtn');

  if (!backdrop || !messageNode || !proceedButton || !cancelButton || !dismissButton) {
    return;
  }

  var pendingForm = null;
  var pendingSubmitter = null;
  var bypassOnce = false;

  function closeConfirm() {
    backdrop.hidden = true;
    document.body.classList.remove('modal-open');
    pendingForm = null;
    pendingSubmitter = null;
  }

  function openConfirm(message, form, submitter) {
    pendingForm = form;
    pendingSubmitter = submitter || null;
    messageNode.textContent = message;
    backdrop.hidden = false;
    document.body.classList.add('modal-open');

    window.setTimeout(function () {
      proceedButton.focus();
    }, 10);
  }

  function getConfirmMessage(form, submitter) {
    var message = '';

    if (submitter && submitter.hasAttribute('data-confirm-message')) {
      message = String(submitter.getAttribute('data-confirm-message') || '').trim();
    }

    if (!message && form.hasAttribute('data-confirm-message')) {
      message = String(form.getAttribute('data-confirm-message') || '').trim();
    }

    return message;
  }

  function hasSelectedCustomerIds(form) {
    var hiddenInput = form.querySelector('[data-customer-bulk-ids]');
    return !!(hiddenInput && String(hiddenInput.value || '').trim() !== '');
  }

  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!(form instanceof HTMLFormElement)) {
      return;
    }

    if (bypassOnce && pendingForm === form) {
      bypassOnce = false;
      pendingForm = null;
      pendingSubmitter = null;
      return;
    }

    if (form.querySelector('[data-customer-bulk-ids]') && !hasSelectedCustomerIds(form)) {
      event.preventDefault();
      window.alert('Select at least one customer first.');
      return;
    }

    var submitter = event.submitter || null;
    var message = getConfirmMessage(form, submitter);

    if (!message) {
      return;
    }

    event.preventDefault();
    openConfirm(message, form, submitter);
  }, true);

  function confirmPendingSubmission() {
    if (!pendingForm) {
      closeConfirm();
      return;
    }

    var form = pendingForm;
    var submitter = pendingSubmitter;

    bypassOnce = true;
    backdrop.hidden = true;
    document.body.classList.remove('modal-open');

    window.setTimeout(function () {
      if (typeof form.requestSubmit === 'function') {
        if (submitter) {
          try {
            form.requestSubmit(submitter);
            return;
          } catch (e) {
            // Fall through to a plain submission when the submitter cannot be reused.
          }
        }

        form.requestSubmit();
      } else {
        form.submit();
      }
    }, 0);
  }

  proceedButton.addEventListener('click', confirmPendingSubmission);
  cancelButton.addEventListener('click', closeConfirm);
  dismissButton.addEventListener('click', closeConfirm);

  backdrop.addEventListener('click', function (event) {
    if (event.target === backdrop) {
      closeConfirm();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !backdrop.hidden) {
      closeConfirm();
    }
  });
})();

(function () {
  var chatLists = Array.prototype.slice.call(document.querySelectorAll('[data-chat-app="1"].wa-chat-layout'));

  if (!chatLists.length) {
    return;
  }

  function getInitials(label) {
    var words = String(label || '').trim().split(/\s+/).filter(Boolean);
    if (!words.length) {
      return 'CH';
    }

    var first = words[0].charAt(0) || '';
    var second = words.length > 1 ? words[1].charAt(0) : (words[0].charAt(1) || '');
    var initials = (first + second).toUpperCase();
    return initials || 'CH';
  }

  function textFrom(node, selector) {
    if (!node) {
      return '';
    }

    var target = node.querySelector(selector);
    return target ? String(target.textContent || '').trim() : '';
  }

  function getLastMessagePreview(card) {
    var bodies = card.querySelectorAll('.chat-bubble p');
    if (!bodies.length) {
      return 'No messages yet';
    }

    var message = String(bodies[bodies.length - 1].textContent || '').trim();
    if (message.length <= 56) {
      return message;
    }

    return message.slice(0, 56).trim() + '...';
  }

  chatLists.forEach(function (list) {
    var cards = Array.prototype.slice.call(list.children).filter(function (node) {
      return !!(node.classList && node.classList.contains('chat-thread-card'));
    });
    if (cards.length === 1) {
      cards[0].hidden = false;
      cards[0].classList.add('is-active-thread');
      return;
    }

    if (cards.length < 2) {
      return;
    }

    var shell = document.createElement('div');
    shell.className = 'wa-chat-shell';

    var sidebar = document.createElement('aside');
    sidebar.className = 'wa-chat-sidebar';

    var sidebarHead = document.createElement('div');
    sidebarHead.className = 'wa-chat-sidebar-head';
    sidebarHead.innerHTML = '<strong>Messages</strong><span>' + cards.length + ' thread(s)</span>';

    var conversationList = document.createElement('div');
    conversationList.className = 'wa-chat-conversation-list';

    var stage = document.createElement('div');
    stage.className = 'wa-chat-stage';

    var parent = list.parentNode;
    if (!parent) {
      return;
    }

    parent.insertBefore(shell, list);
    shell.appendChild(sidebar);
    shell.appendChild(stage);
    sidebar.appendChild(sidebarHead);
    sidebar.appendChild(conversationList);
    stage.appendChild(list);

    var navButtons = [];

    function setActiveThread(index) {
      cards.forEach(function (card, cardIndex) {
        var isActive = cardIndex === index;
        card.hidden = !isActive;
        card.classList.toggle('is-active-thread', isActive);

        if (isActive) {
          var stream = card.querySelector('[data-chat-stream]');
          if (stream) {
            stream.scrollTop = stream.scrollHeight;
          }
        }
      });

      navButtons.forEach(function (button, buttonIndex) {
        button.classList.toggle('is-active', buttonIndex === index);
      });
    }

    cards.forEach(function (card, index) {
      var title = textFrom(card, '.chat-thread-head strong') || ('Conversation ' + (index + 1));
      var meta = textFrom(card, '.chat-thread-head .muted');
      var preview = getLastMessagePreview(card);
      var latestTime = textFrom(card, '.chat-bubble:last-child .chat-bubble-head span:last-child');

      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'wa-chat-conversation-item';
      button.setAttribute('aria-label', 'Open ' + title);

      var avatar = document.createElement('span');
      avatar.className = 'wa-chat-conversation-avatar';
      avatar.textContent = getInitials(title);

      var copy = document.createElement('span');
      copy.className = 'wa-chat-conversation-copy';

      var titleNode = document.createElement('span');
      titleNode.className = 'wa-chat-conversation-title';
      titleNode.textContent = title;

      var previewNode = document.createElement('span');
      previewNode.className = 'wa-chat-conversation-preview';
      previewNode.textContent = preview;
      if (meta) {
        previewNode.setAttribute('title', meta);
      }

      var timeNode = document.createElement('span');
      timeNode.className = 'wa-chat-conversation-time';
      timeNode.textContent = latestTime;

      copy.appendChild(titleNode);
      copy.appendChild(previewNode);
      button.appendChild(avatar);
      button.appendChild(copy);
      button.appendChild(timeNode);

      button.addEventListener('click', function () {
        setActiveThread(index);
      });

      navButtons.push(button);
      conversationList.appendChild(button);
    });

    setActiveThread(0);
  });
})();

(function () {
  var apps = Array.prototype.slice.call(document.querySelectorAll('[data-staff-messenger-app="1"]'));

  if (!apps.length) {
    return;
  }

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  apps.forEach(function (app) {
    var searchInput = app.querySelector('[data-staff-messenger-search]');
    var list = app.querySelector('[data-staff-messenger-list]');
    var items = Array.prototype.slice.call(app.querySelectorAll('.staff-messenger-item[data-staff-thread-target]'));
    var panels = Array.prototype.slice.call(app.querySelectorAll('[data-staff-thread-panel="1"]'));

    if (!list || !items.length || !panels.length) {
      return;
    }

    var activeThreadId = '';
    var emptyState = document.createElement('p');
    emptyState.className = 'staff-messenger-empty';
    emptyState.textContent = 'No customer matches your search.';
    emptyState.hidden = true;
    list.appendChild(emptyState);

    function getPanelById(panelId) {
      for (var i = 0; i < panels.length; i++) {
        if (String(panels[i].id || '') === String(panelId || '')) {
          return panels[i];
        }
      }

      return null;
    }

    function getFirstVisibleItem() {
      for (var i = 0; i < items.length; i++) {
        if (!items[i].hidden) {
          return items[i];
        }
      }

      return null;
    }

    function scrollPanelToBottom(panel) {
      if (!panel) {
        return;
      }

      var stream = panel.querySelector('[data-chat-stream]');
      if (stream) {
        stream.scrollTop = stream.scrollHeight;
      }
    }

    function setActiveConversation(panelId) {
      activeThreadId = String(panelId || '');

      items.forEach(function (item) {
        var isActive = String(item.getAttribute('data-staff-thread-target') || '') === activeThreadId;
        item.classList.toggle('is-active', isActive);
      });

      panels.forEach(function (panel) {
        var isActive = String(panel.id || '') === activeThreadId;
        panel.hidden = !isActive;
        panel.classList.toggle('is-active-thread', isActive);
      });

      scrollPanelToBottom(getPanelById(activeThreadId));
    }

    function applySearchFilter() {
      var query = normalize(searchInput ? searchInput.value : '');
      var visibleCount = 0;

      items.forEach(function (item) {
        var searchText = normalize(item.getAttribute('data-staff-search'));
        var matches = query === '' || searchText.indexOf(query) !== -1;
        item.hidden = !matches;
        if (matches) {
          visibleCount++;
        }
      });

      emptyState.hidden = visibleCount !== 0;

      if (visibleCount === 0) {
        panels.forEach(function (panel) {
          panel.hidden = true;
          panel.classList.remove('is-active-thread');
        });
        activeThreadId = '';
        return;
      }

      var activeItem = items.find(function (item) {
        return String(item.getAttribute('data-staff-thread-target') || '') === activeThreadId;
      });

      if (!activeItem || activeItem.hidden) {
        var firstVisible = getFirstVisibleItem();
        if (firstVisible) {
          setActiveConversation(String(firstVisible.getAttribute('data-staff-thread-target') || ''));
        }
      }
    }

    items.forEach(function (item) {
      item.addEventListener('click', function () {
        setActiveConversation(String(item.getAttribute('data-staff-thread-target') || ''));
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applySearchFilter);
    }

    applySearchFilter();
    if (!activeThreadId) {
      var firstVisibleItem = getFirstVisibleItem();
      if (firstVisibleItem) {
        setActiveConversation(String(firstVisibleItem.getAttribute('data-staff-thread-target') || ''));
      }
    }

    panels.forEach(function (panel) {
      var bubbles = Array.prototype.slice.call(panel.querySelectorAll('.chat-bubble[data-message-role]'));

      bubbles.forEach(function (bubble, index) {
        var statusNode = bubble.querySelector('[data-message-status]');
        if (!statusNode) {
          return;
        }

        var role = normalize(bubble.getAttribute('data-message-role'));
        var status = 'Sent';
        for (var i = index + 1; i < bubbles.length; i++) {
          var laterRole = normalize(bubbles[i].getAttribute('data-message-role'));
          if (laterRole !== role) {
            status = 'Seen';
            break;
          }
        }

        statusNode.textContent = status;
      });
    });

    var typingTimers = new WeakMap();

    function showTyping(panel) {
      if (!panel) {
        return;
      }

      var indicator = panel.querySelector('[data-staff-typing-indicator]');
      if (!indicator) {
        return;
      }

      indicator.hidden = false;
      if (typingTimers.has(panel)) {
        window.clearTimeout(typingTimers.get(panel));
      }

      var timeoutId = window.setTimeout(function () {
        indicator.hidden = true;
      }, 1100);
      typingTimers.set(panel, timeoutId);
    }

    function hideTyping(panel) {
      if (!panel) {
        return;
      }

      if (typingTimers.has(panel)) {
        window.clearTimeout(typingTimers.get(panel));
      }

      var indicator = panel.querySelector('[data-staff-typing-indicator]');
      if (indicator) {
        indicator.hidden = true;
      }
    }

    var composers = Array.prototype.slice.call(app.querySelectorAll('[data-staff-composer="1"]'));

    composers.forEach(function (composer) {
      var panel = composer.closest('[data-staff-thread-panel="1"]');
      var messageInput = composer.querySelector('[data-staff-message-input]');
      var attachInput = composer.querySelector('[data-staff-attach-input]');
      var attachName = composer.querySelector('[data-staff-attach-name]');

      if (attachInput && attachName) {
        attachInput.addEventListener('change', function () {
          var selectedFile = attachInput.files && attachInput.files[0] ? attachInput.files[0] : null;
          attachName.textContent = selectedFile ? selectedFile.name : 'No attachment';
        });
      }

      if (messageInput && panel) {
        messageInput.addEventListener('input', function () {
          showTyping(panel);
        });

        messageInput.addEventListener('blur', function () {
          hideTyping(panel);
        });
      }

      composer.addEventListener('submit', function (event) {
        var file = attachInput && attachInput.files && attachInput.files[0] ? attachInput.files[0] : null;
        var currentValue = messageInput ? String(messageInput.value || '') : '';
        var trimmedValue = currentValue.trim();

        if (!file && trimmedValue === '') {
          event.preventDefault();
          window.alert('Type a message or attach a file before sending.');
          return;
        }

        hideTyping(panel);
      });
    });
  });
})();

(function () {
  var searchInput = document.getElementById('customerManagementSearch');
  var statusFilter = document.getElementById('customerStatusFilter');
  var createdFilter = document.getElementById('customerCreatedFilter');
  var sortSelect = document.getElementById('customerSortSelect');
  var tableBody = document.getElementById('customerManagementTableBody');
  var selectAll = document.getElementById('customerSelectAll');
  var selectedCount = document.getElementById('customerSelectionCount');
  var emptyState = document.getElementById('customerManagementEmpty');
  var bulkStatusForm = document.getElementById('customerBulkStatusForm');
  var bulkDeleteForm = document.getElementById('customerBulkDeleteForm');
  var createButton = document.querySelector('[data-open-customer-modal="create"]');
  var editorBackdrop = document.getElementById('customerEditorBackdrop');
  var editorForm = document.getElementById('customerEditorForm');
  var editorTitle = document.getElementById('customerEditorTitle');
  var editorSubtitle = document.getElementById('customerEditorSubtitle');
  var editorAction = document.getElementById('customerEditorAction');
  var editorCustomerId = document.getElementById('customerEditorCustomerId');
  var fullNameInput = document.getElementById('customerEditorFullName');
  var loginInput = document.getElementById('customerEditorLogin');
  var passwordInput = document.getElementById('customerEditorPassword');
  var activeInput = document.getElementById('customerEditorActive');
  var submitButton = document.getElementById('customerEditorSubmitBtn');
  var hintNode = document.getElementById('customerEditorHint');
  var closeButton = document.getElementById('closeCustomerEditorBtn');
  var cancelButton = document.getElementById('cancelCustomerEditorBtn');
  var idTargets = Array.prototype.slice.call(document.querySelectorAll('[data-customer-bulk-ids]'));

  if (!searchInput || !statusFilter || !createdFilter || !sortSelect || !tableBody || !selectAll || !selectedCount || !bulkStatusForm || !bulkDeleteForm || !editorBackdrop || !editorForm || !editorAction || !editorCustomerId || !fullNameInput || !loginInput || !passwordInput || !activeInput || !submitButton || !hintNode || !closeButton || !cancelButton || !idTargets.length) {
    return;
  }

  var rows = Array.prototype.slice.call(tableBody.querySelectorAll('[data-customer-row="1"]'));

  function normalize(value) {
    return String(value || '').toLowerCase().trim();
  }

  function parseDate(value) {
    var timestamp = Date.parse(String(value || ''));
    return isFinite(timestamp) ? timestamp : 0;
  }

  function getCheckbox(row) {
    return row.querySelector('.customer-row-checkbox');
  }

  function visibleRows() {
    return rows.filter(function (row) {
      return !row.hidden;
    });
  }

  function selectedIds() {
    return rows
      .map(getCheckbox)
      .filter(function (checkbox) {
        return checkbox && checkbox.checked;
      })
      .map(function (checkbox) {
        return String(checkbox.value || '').trim();
      })
      .filter(function (value) {
        return value !== '';
      });
  }

  function syncBulkIds() {
    var ids = selectedIds().join(',');
    idTargets.forEach(function (target) {
      target.value = ids;
    });
  }

  function refreshSelectionState() {
    var selected = selectedIds();
    var visible = visibleRows();
    var visibleChecked = visible.filter(function (row) {
      var checkbox = getCheckbox(row);
      return checkbox && checkbox.checked;
    }).length;

    selectedCount.textContent = selected.length + ' selected';

    if (!visible.length) {
      selectAll.checked = false;
      selectAll.indeterminate = false;
    } else {
      selectAll.checked = visibleChecked > 0 && visibleChecked === visible.length;
      selectAll.indeterminate = visibleChecked > 0 && visibleChecked < visible.length;
    }

    syncBulkIds();
  }

  function rowMatchesFilters(row) {
    var query = normalize(searchInput.value);
    var selectedStatus = normalize(statusFilter.value || 'all');
    var selectedAge = normalize(createdFilter.value || 'all');
    var rowSearch = normalize(row.getAttribute('data-customer-search'));
    var rowStatus = normalize(row.getAttribute('data-customer-status'));
    var createdAt = parseDate(row.getAttribute('data-customer-created-at'));
    var rowAgeMatches = true;

    if (selectedAge !== 'all') {
      var ageDays = parseInt(selectedAge, 10);
      if (isFinite(ageDays) && ageDays > 0) {
        var cutoff = Date.now() - (ageDays * 24 * 60 * 60 * 1000);
        rowAgeMatches = createdAt >= cutoff;
      }
    }

    return (query === '' || rowSearch.indexOf(query) !== -1) &&
      (selectedStatus === 'all' || rowStatus === selectedStatus) &&
      rowAgeMatches;
  }

  function sortRows(list) {
    var selectedSort = normalize(sortSelect.value || 'created-desc');

    return list.sort(function (a, b) {
      var aName = normalize(a.getAttribute('data-customer-name'));
      var bName = normalize(b.getAttribute('data-customer-name'));
      var aCreated = parseDate(a.getAttribute('data-customer-created-at'));
      var bCreated = parseDate(b.getAttribute('data-customer-created-at'));

      if (selectedSort === 'created-asc') {
        if (aCreated !== bCreated) {
          return aCreated - bCreated;
        }
      } else if (selectedSort === 'name-asc') {
        if (aName !== bName) {
          return aName.localeCompare(bName);
        }
      } else if (selectedSort === 'name-desc') {
        if (aName !== bName) {
          return bName.localeCompare(aName);
        }
      } else {
        if (aCreated !== bCreated) {
          return bCreated - aCreated;
        }
      }

      return aName.localeCompare(bName);
    });
  }

  function applyFilters() {
    var visible = rows.filter(rowMatchesFilters);

    rows.forEach(function (row) {
      row.hidden = true;
    });

    sortRows(visible).forEach(function (row) {
      row.hidden = false;
      tableBody.appendChild(row);
    });

    if (emptyState) {
      emptyState.hidden = visible.length !== 0;
    }

    refreshSelectionState();
  }

  function openEditor(mode, data) {
    var isEdit = mode === 'edit';
    var customerId = isEdit ? String(data.id || '0') : '0';
    var customerName = isEdit ? String(data.name || '') : '';
    var customerLogin = isEdit ? String(data.email || '') : '';
    var isActive = isEdit ? String(data.status || '1') === '1' : true;

    editorAction.value = isEdit ? 'customer_update' : 'customer_create';
    editorCustomerId.value = customerId;
    editorTitle.textContent = isEdit ? 'Edit Customer' : 'Add Customer';
    editorSubtitle.textContent = isEdit
      ? 'Update the account profile, login, and active status.'
      : 'Create a new customer account and set a temporary login password.';
    submitButton.textContent = isEdit ? 'Save Changes' : 'Create Customer';
    fullNameInput.value = customerName;
    loginInput.value = customerLogin;
    passwordInput.value = '';
    passwordInput.required = !isEdit;
    passwordInput.placeholder = isEdit ? 'Leave blank to keep current password' : 'Set a login password';
    activeInput.checked = isActive;
    hintNode.textContent = isEdit
      ? 'Leave the password blank if you do not want to change it.'
      : 'The password is required when creating a new account.';

    editorBackdrop.hidden = false;
    document.body.classList.add('modal-open');

    window.setTimeout(function () {
      fullNameInput.focus();
      fullNameInput.select();
    }, 10);
  }

  function closeEditor() {
    editorBackdrop.hidden = true;
    document.body.classList.remove('modal-open');
  }

  function getRowData(row) {
    return {
      id: row.getAttribute('data-customer-id') || '',
      name: row.getAttribute('data-customer-name') || '',
      email: row.getAttribute('data-customer-email') || '',
      status: row.getAttribute('data-customer-status') || '1'
    };
  }

  searchInput.addEventListener('input', applyFilters);
  statusFilter.addEventListener('change', applyFilters);
  createdFilter.addEventListener('change', applyFilters);
  sortSelect.addEventListener('change', applyFilters);

  selectAll.addEventListener('change', function () {
    var checked = !!selectAll.checked;
    visibleRows().forEach(function (row) {
      var checkbox = getCheckbox(row);
      if (checkbox) {
        checkbox.checked = checked;
      }
    });
    refreshSelectionState();
  });

  rows.forEach(function (row) {
    var checkbox = getCheckbox(row);
    if (!checkbox) {
      return;
    }
    checkbox.addEventListener('change', refreshSelectionState);
  });

  bulkStatusForm.addEventListener('submit', function () {
    if (selectedIds().length > 0) {
      syncBulkIds();
    }
  }, true);

  bulkDeleteForm.addEventListener('submit', function () {
    if (selectedIds().length > 0) {
      syncBulkIds();
    }
  }, true);

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-open-customer-modal]');
    if (!button) {
      return;
    }

    var mode = String(button.getAttribute('data-open-customer-modal') || 'create').toLowerCase();
    if (mode === 'edit') {
      openEditor('edit', getRowData(button));
      return;
    }

    openEditor('create', {});
  });

  closeButton.addEventListener('click', closeEditor);
  cancelButton.addEventListener('click', closeEditor);

  editorBackdrop.addEventListener('click', function (event) {
    if (event.target === editorBackdrop) {
      closeEditor();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !editorBackdrop.hidden) {
      closeEditor();
    }
  });

  editorForm.addEventListener('submit', function () {
    fullNameInput.value = String(fullNameInput.value || '').trim().replace(/\s+/g, ' ');
    loginInput.value = String(loginInput.value || '').trim().toLowerCase();
  });

  applyFilters();
})();

