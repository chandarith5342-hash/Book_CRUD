// script.js - client-side behavior for the Books CRUD app

// ---- 1. Form validation (used on add.php and edit.php) ----
// Runs before the form is submitted to the server. If something is
// wrong, it stops the submit and shows a message right under the
// field, instead of waiting for a full page reload.
function initBookFormValidation() {
    var form = document.getElementById('book-form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        var valid = true;

        var title = form.querySelector('[name="title"]');
        var author = form.querySelector('[name="author"]');
        var year = form.querySelector('[name="year"]');
        var price = form.querySelector('[name="price"]');

        clearFieldError(title);
        clearFieldError(author);
        clearFieldError(year);
        clearFieldError(price);

        if (title.value.trim().length < 1) {
            showFieldError(title, 'Title is required.');
            valid = false;
        }

        if (author.value.trim().length < 1) {
            showFieldError(author, 'Author is required.');
            valid = false;
        }

        if (year.value.trim().length > 0) {
            var yearNum = Number(year.value);
            var currentYear = new Date().getFullYear();
            if (!Number.isInteger(yearNum) || yearNum < 1000 || yearNum > currentYear) {
                showFieldError(year, 'Enter a valid year (1000-' + currentYear + ').');
                valid = false;
            }
        }

        if (price.value.trim().length > 0) {
            var priceNum = Number(price.value);
            if (isNaN(priceNum) || priceNum < 0) {
                showFieldError(price, 'Price must be a positive number.');
                valid = false;
            }
        }

        if (!valid) {
            e.preventDefault();
        }
    });
}

function showFieldError(input, message) {
    var span = document.createElement('span');
    span.className = 'field-error';
    span.textContent = message;
    input.insertAdjacentElement('afterend', span);
}

function clearFieldError(input) {
    var next = input.nextElementSibling;
    if (next && next.classList.contains('field-error')) {
        next.remove();
    }
}

// ---- 2. Live search filter (used on index.php) ----
// Filters the visible table rows as the user types, without a page
// reload. This is on top of the PHP search that runs on submit -
// so the page works fine with JS off too.
function initLiveFilter() {
    var input = document.getElementById('live-filter');
    var table = document.getElementById('books-table');
    if (!input || !table) return;

    input.addEventListener('input', function () {
        var term = input.value.trim().toLowerCase();
        var rows = table.querySelectorAll('tbody tr');

        rows.forEach(function (row) {
            var text = row.textContent.toLowerCase();
            row.style.display = text.indexOf(term) === -1 ? 'none' : '';
        });
    });
}

// ---- 3. Delete confirmation ----
// Confirms before following a delete link, so a stray click can't
// wipe out a record by accident.
function initDeleteConfirm() {
    var links = document.querySelectorAll('.delete-link');
    links.forEach(function (link) {
        link.addEventListener('click', function (e) {
            var title = link.getAttribute('data-title') || 'this book';
            if (!confirm('Delete "' + title + '"? This cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', function () {
    initBookFormValidation();
    initLiveFilter();
    initDeleteConfirm();
});
