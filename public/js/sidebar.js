document.addEventListener('DOMContentLoaded', function () {
    const dropdownBtns = document.querySelectorAll('.dropdown-btn');
    const dropdownContents = document.querySelectorAll('.dropdown-content');
    const applyFiltersBtn = document.getElementById('apply-all-filters');
    const resetFiltersBtn = document.getElementById('reset-all-filters');

    // Open dropdowns based on URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const openFilters = urlParams.getAll('open_filters[]');

    if (openFilters.length > 0) {
        openFilters.forEach(index => {
            if (dropdownBtns[index]) {
                dropdownBtns[index].classList.remove('hidden');
                dropdownContents[index].classList.remove('hidden');
            }
        });
    }

    // Toggle dropdown visibility
    dropdownBtns.forEach((btn, index) => {
        btn.addEventListener('click', function () {
            dropdownContents[index].classList.toggle('hidden');
        });
    });

    // Apply Filters Button Logic
    applyFiltersBtn.addEventListener('click', function () {
        const url = new URL(window.location.href);

        // Track open filters by their indices
        const openFilterIndices = Array.from(dropdownContents)
            .map((content, index) => (!content.classList.contains('hidden') ? index : null))
            .filter(index => index !== null);

        if (openFilterIndices.length > 0) {
            url.searchParams.delete('open_filters[]');
            openFilterIndices.forEach(index => {
                url.searchParams.append('open_filters[]', index);
            });
        } else {
            url.searchParams.delete('open_filters[]');
        }

        // Handle genres
        const selectedGenres = Array.from(document.querySelectorAll('.genre-checkbox'))
            .filter(cb => cb.checked)
            .map(cb => cb.value);
        if (selectedGenres.length > 0) {
            url.searchParams.set('genres', selectedGenres.join(','));
        } else {
            url.searchParams.delete('genres');
        }

        // Handle languages
        const selectedLanguages = Array.from(document.querySelectorAll('.language-checkbox'))
            .filter(cb => cb.checked)
            .map(cb => cb.value);
        if (selectedLanguages.length > 0) {
            url.searchParams.set('languages', selectedLanguages.join(','));
        } else {
            url.searchParams.delete('languages');
        }

        // Handle price filters
        const minPrice = document.getElementById('min-price').value;
        const maxPrice = document.getElementById('max-price').value;

        if (minPrice) url.searchParams.set('min_price', minPrice);
        else url.searchParams.delete('min_price');

        if (maxPrice) url.searchParams.set('max_price', maxPrice);
        else url.searchParams.delete('max_price');

        // Handle date filters
        const startDate = document.getElementById('start-date').value;
        const endDate = document.getElementById('end-date').value;

        if (startDate) url.searchParams.set('start_date', startDate);
        else url.searchParams.delete('start_date');

        if (endDate) url.searchParams.set('end_date', endDate);
        else url.searchParams.delete('end_date');

        // Reload page with updated filters
        window.location.href = url;
    });

    // Reset Filters Button Logic
    resetFiltersBtn.addEventListener('click', function () {
        const url = new URL(window.location.href);

        // Remove all filter parameters
        url.searchParams.delete('apply_filters');
        url.searchParams.delete('genres');
        url.searchParams.delete('languages');
        url.searchParams.delete('min_price');
        url.searchParams.delete('max_price');
        url.searchParams.delete('start_date');
        url.searchParams.delete('end_date');
        url.searchParams.delete('orderBy');  // Remove the orderBy parameter

        // Reset "Order By" to the default option
        const orderBySelect = document.getElementById('orderBy');
        orderBySelect.value = ''; // Set to "Order By" option

        // Reload page without any filters
        window.location.href = url;
    });

});