/* Petyar — small progressive-enhancement script (no dependencies) */
(function () {
    'use strict';

    document.addEventListener('click', function (event) {
        var toggle = event.target.closest('[data-nav-toggle]');
        if (toggle) {
            event.preventDefault();
            document.body.classList.toggle('nav-open');
        }

        var backdrop = event.target.closest('.sidebar-backdrop');
        if (backdrop) {
            document.body.classList.remove('nav-open');
        }
    });

    // Confirm destructive actions.
    document.addEventListener('submit', function (event) {
        var form = event.target;
        var message = form.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    // Filter breed options by the selected pet type.
    function filterBreeds() {
        var typeSelect = document.querySelector('[data-pet-type]');
        var breedSelect = document.querySelector('[data-pet-breed]');
        if (!typeSelect || !breedSelect) {
            return;
        }

        var typeId = typeSelect.value;
        var current = breedSelect.value;
        var hasMatch = false;

        Array.prototype.forEach.call(breedSelect.options, function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }
            var matches = option.getAttribute('data-type') === typeId;
            option.hidden = !matches;
            option.disabled = !matches;
            if (matches) { hasMatch = true; }
        });

        if (!hasMatch) {
            breedSelect.value = '';
        } else if (current && breedSelect.querySelector('option[value="' + current + '"]:not([disabled])')) {
            breedSelect.value = current;
        }
    }

    var petType = document.querySelector('[data-pet-type]');
    if (petType) {
        petType.addEventListener('change', filterBreeds);
        filterBreeds();
    }

    // Auto-submit filter forms when selects change.
    Array.prototype.forEach.call(document.querySelectorAll('form[data-auto-submit] select'), function (select) {
        select.addEventListener('change', function () {
            select.form.submit();
        });
    });

    // Auto-select the first available slot when booking filters change.
    var slotGroup = document.querySelector('[data-slot-group]');
    if (slotGroup && !slotGroup.querySelector('input:checked')) {
        var first = slotGroup.querySelector('input[type="radio"]');
        if (first) {
            first.checked = true;
        }
    }
})();
